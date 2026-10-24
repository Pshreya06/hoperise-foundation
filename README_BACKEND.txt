HOPERISE FOUNDATION — PHP/MYSQL STARTER BACKEND

Privacy: Form data is sent to the PHP server/database configured by YOU. This package contains no third-party analytics or code that sends form submissions to ChatGPT/OpenAI. I cannot access your local files, database, hosting account, or form submissions from this package. Your hosting provider may process ordinary server logs as described in its own privacy policy.

WHAT'S INCLUDED
- Existing redesigned frontend (kept in place)
- Volunteer form saves to MySQL
- Contact form saves to MySQL
- Password-hashed admin login and protected dashboard
- SQL schema

LOCAL SETUP (XAMPP)
1. Put this folder at C:\xampp\htdocs\hoperise\ so index.html and db.php are directly inside it.
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin/ and create database hoperise_db.
4. Select hoperise_db, click Import, choose database.sql from this folder, then click Import/Go.
5. Check db.php. Defaults (localhost, root, blank password) are for a typical local XAMPP setup only. Change them if your local MySQL uses another password.
6. Open http://localhost/hoperise/ and test the volunteer and contact forms with fictional test data.
7. Create your admin by opening http://localhost/hoperise/admin/create_admin.php and choosing a unique username and a password of at least 12 characters.
8. IMMEDIATELY DELETE admin/create_admin.php after the first admin is created. Do not upload/leave this installer accessible on the live website.
9. Admin login: http://localhost/hoperise/admin/login.php

LIVE HOSTING
- Create the database and database user in your host's control panel.
- Import database.sql into that database.
- Update db.php with the exact host, database name, username and password from the provider. Do not use local XAMPP credentials online.
- Upload the folder contents so index.html is at the website document root.
- Use HTTPS; create the admin on the live site, then immediately remove admin/create_admin.php.
- Test submissions with fictional data, then remove test records.

IMPORTANT LIMITATIONS / SECURITY
- Donation page remains a demo; no payment processing is implemented.
- Events and gallery remain static.
- This is a student-project starter, not a fully audited production application. Before public real-world use, add rate limiting/spam protection, CSRF protection, a privacy notice, data retention rules and backups. Avoid collecting sensitive information.
- Do not commit db.php credentials to a public repository. Use unique credentials and a strong unique admin password.
- If you see a PHP error, check the PHP/Apache error log. Do not publish phpMyAdmin or expose database credentials.
