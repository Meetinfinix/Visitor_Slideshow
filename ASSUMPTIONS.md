# Assumptions

The assignment leaves some implementation details open. This project uses the following assumptions.

1. **Returning visitor identification:** Email address is the unique visitor identifier. It is more reliable than name alone, because two visitors may share a name. Visitors must enter the same email address on later visits.
2. **Visitor input:** A visitor supplies a display name, email address and one or more photos.
3. **Consent:** A required checkbox records consent for public display. The uploader confirms they have permission from people shown in the photo. This is a basic prototype consent flow, not legal verification.
4. **Display behavior:** All active photos with recorded consent appear in one shared slideshow. Each photo is shown for approximately five seconds.
5. **Previous photos:** Photos from earlier visits remain associated with the same email and are included in the slideshow unless hidden by an administrator.
6. **Upload formats:** Only JPEG, PNG and WebP are supported. SVG is excluded because it can contain active content.
7. **Upload limits:** Each photo is limited to 5 MB and each request to five photos by default. PHP server limits must be configured consistently.
8. **Moderation:** An administrator can hide a photo from the slideshow. Hidden files remain on disk for review; this prototype does not implement permanent deletion.
9. **Concurrent uploads:** Each upload is stored with a unique random filename and inserted as an independent database row. MySQL transactions protect the batch of metadata inserts. The web server handles simultaneous requests.
10. **Local development:** XAMPP on Windows is the assumed teaching environment. Other PHP/MySQL environments can be used with equivalent configuration.
11. **Network/display:** The TV or computer can open the display URL on the same network or browser. This prototype does not provide a native smart-TV application.
12. **Authentication:** The admin page uses one password from `.env`. It is suitable for a classroom prototype, not a complete multi-user production access-control system.
13. **Retention:** Uploaded photos are retained until the administrator removes them from the server. The prototype's hide action only removes them from public display.
