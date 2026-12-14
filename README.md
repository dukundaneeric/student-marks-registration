# Student Marks Registration Practical

## Overview
This SWE 2304 Advanced Web Technology application lets a lecturer register, view, and edit student assessment marks. It uses plain PHP 8+, PDO, MySQL/MariaDB, HTML, and CSS; no framework or external dependency is required.

## Features
- Registration form with server-side validation and optional feedback.
- Prepared `INSERT`, `SELECT`, and `UPDATE` statements.
- Dynamic records table with a per-record edit link.
- CSRF protection, output escaping, PRG redirects, and professional error handling.
- Decimal marks from 0 to 100, including exactly 0 and 100.

## File structure
- `index.php`: registration form and saved records table.
- `db.php`: PDO connection, escaping, CSRF, and flash-message helpers.
- `insert.php`: validates and inserts a new record.
- `edit.php`: loads one record and displays its pre-filled edit form.
- `update.php`: validates and updates only the selected record's mark and feedback.
- `database.sql`: database/table definition and fictional sample data.
- `styles.css`: responsive application styling.
- `screenshots/`: place your own required screenshots here; none are fabricated by this project.

## Database configuration and import
The default `db.php` settings match XAMPP: host `localhost`, port `3306`, database `form_practice`, user `root`, and an empty password. If your local MySQL password differs, change only the local configuration values in `db.php`.

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin/`.
3. Select **Import**, choose `database.sql`, and click **Import**. The script uses `CREATE DATABASE IF NOT EXISTS` and `CREATE TABLE IF NOT EXISTS`; it does not delete existing databases or tables.

## Run the application
Keep this folder at `C:\xampp\htdocs\student_marks`, start Apache and MySQL, and visit [http://localhost/student_marks/](http://localhost/student_marks/).

## How the web/database operations work
- **POST** sends form data to `insert.php` or `update.php`; **GET** requests the page or passes the selected `mark_id` to `edit.php`.
- `INSERT` creates a new assessment row.
- `SELECT` retrieves all rows for the table or one row for editing.
- `UPDATE` changes only the selected row identified by `mark_id`.
- After a successful POST, the app redirects to `index.php` (Post/Redirect/Get), so refreshing does not resubmit the form.

## Testing
Run syntax checks from PowerShell:
```powershell
$php = 'C:\xampp\php\php.exe'
Get-ChildItem -Filter *.php | ForEach-Object { & $php -l $_.FullName }
```
With Apache and MySQL running, manually test two assessments for the same student, 72.50 → 78.50 with feedback, unchanged second assessment, marks 0 and 100, rejected -5 and 105, blank feedback, invalid assessment type, missing fields, invalid/nonexistent IDs, and refresh-after-save. Capture your own registration, records, and pre-filled edit screenshots in `screenshots/` for submission.

Browser/database tests require Apache and MySQL to be started manually. Do not claim those tests passed unless you execute them in that environment.

## Submission screenshots
Take and save: (1) registration form, (2) saved records table, and (3) pre-filled edit form. The empty `screenshots` folder is provided for these real screenshots.
