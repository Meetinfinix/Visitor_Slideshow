# AI Log

> Update this log to reflect the prompts and decisions from your actual AI-assisted development sessions. The examples below document the project-generation interaction and likely review checks; do not claim you personally performed a test until you have done it.

## Key prompts / interactions

1. **Prompt:** “Use PHP with MySQL database named student.”
   - **Decision:** Used PHP with PDO and MySQL database `student`; did not switch to another backend.

2. **Prompt:** “Make me all file as zip.”
   - **Decision:** Generated a complete starter project with PHP pages, SQL schema, assets, configuration example and assignment documentation.

3. **Review check — returning visitor identification**
   - **Potential AI mistake:** Identifying visitors only by their name would merge different people with the same name.
   - **Correction:** Use a unique email address as the visitor key and enforce a UNIQUE constraint in MySQL.

4. **Review check — file upload validation**
   - **Potential AI mistake:** Trusting the extension or MIME type supplied by the browser would allow a renamed non-image file.
   - **Correction:** Detect MIME server-side with PHP Fileinfo and verify the image can be read.

5. **Review check — upload filenames**
   - **Potential AI mistake:** Saving a visitor-provided filename could create collisions or unsafe paths.
   - **Correction:** Generate a random filename on the server and keep the original name out of the filesystem path.

6. **Review check — consent**
   - **Potential AI mistake:** Displaying every uploaded photo immediately without recording permission ignores the assignment's privacy requirement.
   - **Correction:** Require a consent checkbox and store consent status with the photo.

7. **Review check — database access**
   - **Potential AI mistake:** Building SQL queries by concatenating visitor input risks SQL injection.
   - **Correction:** Use PDO prepared statements.

8. **Review check — public display**
   - **Potential AI mistake:** Showing hidden or non-consented images on the TV display would defeat moderation and consent.
   - **Correction:** The display query filters for `consented=1` and `is_active=1`.

## What to add after your own testing

Record the exact prompt, observed AI error, how you detected it, and the code change you made. Include screenshots or commit references if your instructor requests evidence. Do not leave hypothetical review checks described as completed personal work.
