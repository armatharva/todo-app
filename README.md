# Daylight TODO

A small full-stack task planner for XAMPP using HTML, CSS, JavaScript, PHP, MySQL, and jQuery-compatible browser techniques (Fetch API).

## Run it with XAMPP

1. Copy the project folder into `C:\xampp\htdocs\todo`.
2. In XAMPP Control Panel, start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`, choose **Import**, select `database.sql`, and run it. The script can safely be imported again.
4. Open `http://localhost/todo/`.

The API connects to the standard local XAMPP MySQL account (`root` with no password). If you have changed that account, update the connection near the top of `api.php`.

## Features

- Add, list, complete, and delete tasks; the MySQL database keeps them after refresh.
- Optional due dates, with overdue reminders.
- All / To do / Completed filters and a completion progress ring.
- Prepared statements for every change, input checks, and helpful connection errors.

