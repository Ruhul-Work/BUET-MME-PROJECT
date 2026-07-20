# Deployment Guide (cPanel / Shared Hosting)

This document provides a step-by-step guide to deploying the Laravel project on a cPanel-based shared hosting environment.

## 1. Server Requirements
Ensure your cPanel server meets the following requirements:
- **PHP Version:** [ Version: 8.2 / 8.3]
- **Database:** [ MySQL/MariaDB Version: mysqlnd 8.2.32]
- **Required PHP Extensions:** pdo_mysql, mysqli, openssl, session, phar, pcre, odbc, posix, pcntl, random (Check from cPanel > Select PHP Version).

## 2. Local Preparation
Before uploading to the server, prepare the project locally:
1. **Export Database:** Export your local database as a `.sql` file using phpMyAdmin or terminal.
2. **Zip the Project:**
   - Compress the entire project folder into a `.zip` file.
   - *Note:* If your hosting has SSH/Composer access, you can exclude the `vendor` folder. Otherwise, include the `vendor` folder. (Usually, `node_modules` is never included).

## 3. Upload & Extract to cPanel
1. Log in to your cPanel and go to **File Manager**.
2. **Secure Setup (Recommended):**
   - Upload the project zip file outside `public_html` (e.g., in a folder named `mme_core`).
   - Extract the zip file there.
   - Move the contents of the `core/public` folder into your `public_html` (or addon domain root).
3. **Update index.php:**
   - Edit the `index.php` file inside `public_html`.
   - Update the paths to point to the `mme_core` folder so the app can boot correctly.
   - *(Exact path configuration will be updated here later)*. --- *now don't need any update if any update further you update it*

## 4. Environment Setup (.env)
1. Edit the `.env` file in the root of your project on the server.
2. Update the environment variables for production:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://[your-domain.com]
   ```
3. Update Database Credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=[cpanel_db_name]
   DB_USERNAME=[cpanel_db_user]
   DB_PASSWORD=[cpanel_db_password]
   ```
   - *Note:* you can see .env.example file for your reference and use it just rename this file to .env replace your actual environment variables value.

## 5. Database Import
1. In cPanel, go to **MySQL® Databases**.
2. Create a new Database and a new User. Add the user to the database with **All Privileges**. remember your db user name and password and save it somewhere safe. use it .env file for db connection
3. Open **phpMyAdmin**, select the newly created database, and import the `.sql` file you exported locally.

## 6. Directory Permissions
Ensure the following directories have the correct permissions (usually `755` or `775`), so Laravel can write to them:
- `core/storage`
- `core/bootstrap/cache`

## 7. Storage Link (Symlink) - *optional*
To make uploaded files (like faculty images) accessible from the web:
- **If you have SSH access:** Run `php artisan storage:link` from the project root.
- **If no SSH access:** Create a simple PHP script (e.g., `symlink.php`) in `public_html` with the symlink logic and run it once from the browser.
  *(Symlink script snippet will be added here later)*.

## 8. Clear Cache - *optional*
Clear old caches to ensure the live server uses the latest configs and views.
- **Via SSH:** `php artisan optimize:clear`


## 9. Finally go to `[your-domain.com]` in browser to check your website.

 - Need any update information contact Bintel Future Tech Support Team 
 
 ## ----------------->> Thank You <<------------------ 
