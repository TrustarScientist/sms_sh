maasweb25 - Starter PHP MVC for Mars Modern International Group of Schools

What this zip contains:
- app/ (controllers, models, views, config)
- public_html/ (index.php, .htaccess, assets)

Quick deploy instructions:
1. Upload the 'public_html' folder contents to your hosting public folder (often named 'public_html' or 'www').
2. Upload the 'app' folder to the folder above public_html (if your host allows). If you cannot place it above public_html,
   place it inside public_html and update the require paths in public_html/index.php (replace '/../app/' with '/app/').
3. Edit app/config/config.php with your DB credentials and set BASE_URL if needed.
4. Create the database and a 'students' table, or import your own schema. Example:
   CREATE TABLE students (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(255), class VARCHAR(50), parent_name VARCHAR(255));
5. Test: visit / (home) and /student/view/1 (after adding a record).
6. Secure the app: set proper file permissions, and if app remains inside public_html, block direct access to app/ via .htaccess.

Notes:
- This is a minimal starter to get you moving. Extend controllers, add auth, and harden security before production.
- If you want, I can extend this template to include an admin login and CRUD pages next.
