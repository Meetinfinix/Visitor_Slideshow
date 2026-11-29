<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit('Method not allowed');
}
// If PHP rejects the entire POST body because it exceeds post_max_size,
// both $_POST and $_FILES can be empty. Detect that before CSRF validation.
$contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
$postMax = trim((string)ini_get('post_max_size'));
$unit = strtolower(substr($postMax, -1));
$postMaxBytes = (int)$postMax;
if ($unit === 'g') $postMaxBytes *= 1024 * 1024 * 1024;
elseif ($unit === 'm') $postMaxBytes *= 1024 * 1024;
elseif ($unit === 'k') $postMaxBytes *= 1024;
if ($contentLength > 0 && $postMaxBytes > 0 && $contentLength > $postMaxBytes && empty($_POST)) {
    flash('error', 'Upload rejected: the total form is larger than PHP post_max_size (' . $postMax . '). Increase post_max_size in php.ini.');
    redirect('index.php');
}
verify_csrf();

$name = trim((string)($_POST['name'] ?? ''));
$email = strtolower(trim((string)($_POST['email'] ?? '')));
if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    flash('error', 'Enter a valid name and email address.');
    redirect('index.php');
}
if (($_POST['consent'] ?? '') !== 'yes') {
    flash('error', 'Consent is required before photos can be displayed.');
    redirect('index.php');
}
if (!isset($_FILES['photos']) || !is_array($_FILES['photos']['name'])) {
    flash('error', 'Choose at least one photo.');
    redirect('index.php');
}
$count = count($_FILES['photos']['name']);
if ($count < 1 || $count > MAX_FILES) {
    flash('error', 'Choose between 1 and ' . MAX_FILES . ' photos per upload.');
    redirect('index.php');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT id FROM visitors WHERE email = ?');
$stmt->execute([$email]);
$visitorId = $stmt->fetchColumn();
if (!$visitorId) {
    $stmt = $pdo->prepare('INSERT INTO visitors (name, email) VALUES (?, ?)');
    $stmt->execute([$name, $email]);
    $visitorId = (int)$pdo->lastInsertId();
} else {
    $stmt = $pdo->prepare('UPDATE visitors SET name = ? WHERE id = ?');
    $stmt->execute([$name, $visitorId]);
}

$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
    flash('error', 'Upload folder could not be created. Contact the administrator.');
    redirect('index.php');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$saved = 0;
$errors = [];
$pdo->beginTransaction();
try {
    for ($i = 0; $i < $count; $i++) {
        $error = $_FILES['photos']['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($error !== UPLOAD_ERR_OK) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE => 'PHP upload_max_filesize was exceeded.',
                UPLOAD_ERR_FORM_SIZE => 'The form upload size limit was exceeded.',
                UPLOAD_ERR_PARTIAL => 'The file was only partially uploaded. Try again.',
                UPLOAD_ERR_NO_FILE => 'No file was selected.',
                UPLOAD_ERR_NO_TMP_DIR => 'PHP temporary upload folder is missing. Check upload_tmp_dir in php.ini.',
                UPLOAD_ERR_CANT_WRITE => 'PHP could not write the uploaded file to disk. Check disk space and folder permissions.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            ];
            $errors[] = $uploadErrors[$error] ?? ('Unknown PHP upload error code: ' . $error . '.');
            continue;
        }
        $tmp = $_FILES['photos']['tmp_name'][$i];
        $size = (int)$_FILES['photos']['size'][$i];
        if (!is_uploaded_file($tmp) || $size < 1 || $size > MAX_FILE_MB * 1024 * 1024) {
            $errors[] = 'A photo exceeded the size limit or was invalid.'; continue;
        }
        $mime = $finfo->file($tmp);
        if (!isset($allowed[$mime]) || @getimagesize($tmp) === false) {
            $errors[] = 'Only valid JPEG, PNG and WebP images are accepted.'; continue;
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($tmp, $uploadDir . '/' . $filename)) {
            $errors[] = 'A photo could not be saved.'; continue;
        }
        $relative = 'uploads/' . $filename;
        $stmt = $pdo->prepare('INSERT INTO photos (visitor_id, file_path, mime_type, file_size, consented) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$visitorId, $relative, $mime, $size]);
        $saved++;
    }
    $pdo->commit();
} catch (Throwable $ex) {
    $pdo->rollBack();
    foreach (glob($uploadDir . '/*') ?: [] as $unused) { /* uploaded files are retained for admin review */ }
    error_log((string)$ex);
    flash('error', 'An unexpected database error occurred. Please contact the administrator.');
    redirect('index.php');
}
if ($saved > 0) {
    flash('success', $saved . ' photo(s) uploaded. Thank you for sharing!');
} else {
    flash('error', $errors[0] ?? 'No photos were uploaded.');
}
redirect('index.php');
