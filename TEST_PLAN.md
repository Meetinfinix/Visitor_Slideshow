# Manual Test Plan

Run these checks after setting up PHP and MySQL. Record the actual result and date in the final column.

| ID | Test | Expected result | Actual result |
|---|---|---|---|
| T01 | Open `index.php` | Visitor upload form loads | Not run |
| T02 | Submit empty form | Browser/server validation prevents submission | Not run |
| T03 | Upload one valid JPEG with consent | Photo file and metadata are saved | Not run |
| T04 | Upload valid PNG and WebP | Both accepted | Not run |
| T05 | Upload a text file renamed `.jpg` | Rejected by server-side validation | Not run |
| T06 | Upload a file larger than configured limit | Rejected | Not run |
| T07 | Upload more than configured file count | Request rejected | Not run |
| T08 | Upload without consent | Rejected | Not run |
| T09 | Upload again using same email | Existing visitor is reused; new photo is added | Not run |
| T10 | Upload using a different email but same name | A separate visitor record is created | Not run |
| T11 | Open `display.php` | Active, consented photos rotate | Not run |
| T12 | Hide a photo in admin | Photo no longer appears on display | Not run |
| T13 | Submit admin form with wrong password | Login is rejected | Not run |
| T14 | Submit a POST without valid CSRF token | Request is rejected | Not run |
| T15 | Upload two requests at nearly the same time | Distinct filenames and records are created | Not run |

## Test notes

- Check the PHP and MySQL error logs if a test fails.
- Check `uploads/` and the `photos` table after successful uploads.
- Check that hidden photos are absent from `display.php`.
- Update “Actual result” with Pass/Fail and brief evidence after running each test.
