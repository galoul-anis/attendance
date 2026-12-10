# Attendance Management System - Homework (Tutorial 3 Ex 7, Tutorial 4 Ex 4 and 5)

Group: Nazim Fridjat, Anis Galloul (L3 ISIL, Algiers University)

## Who did what

- Nazim Fridjat: Tutorial 4 Ex 4 (login, check_login, logout, role pages), the jQuery code of Tutorial 3 Ex 7 (js/attendance.js), db.php and the sign-up files.
- Anis Galloul: Tutorial 4 Ex 5 (access check and session page), css/style.css, the PHP part of Tutorial 3 Ex 7 (save_attendance.php and the attendance_record table) and init.php.

## How to run

1. Copy the `attendance/` folder into `htdocs/` (XAMPP) or `www/` (WAMP).
2. Start Apache and MySQL.
3. Open `http://localhost/attendance/init.php` to create the database and the tables.
4. Open `http://localhost/attendance/signup.html` and create two accounts: one with the role prof and one with the role student.
5. Log in with `http://localhost/attendance/login.php`.

## Tutorial 3 Exercise 7 - Our AJAX use case

Our use case is saving the attendance instantly. When the professor checks or unchecks "Present" or "Participated" for a student, jQuery sends the change to the server with an AJAX request and it is saved in the database right away. There is no "Save" button and the page is not reloaded. A small message under the table tells the professor that the change was saved for this student, or shows an error. This way no data is lost if the professor closes the page by mistake, and the professor gets immediate feedback after each click.
