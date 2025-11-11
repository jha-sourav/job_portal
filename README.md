# Code Crew — Job Portal

A simple job-portal web application built with standard web technologies and PHP/MySQL backend.

## Overview
A lightweight job listing and application system intended to run on a local XAMPP stack. Frontend uses HTML, CSS, JavaScript with jQuery and Bootstrap. Backend is PHP and data is stored in MySQL.

## Features
- List and view job postings
- Employer/admin job management (create, edit, delete)
- Candidate application submission
- Responsive UI using Bootstrap

## Tech Stack
- Frontend: HTML, CSS, JavaScript
- Libraries: jQuery, Bootstrap
- Backend: PHP
- Database: MySQL
- Dev tools: VS Code (terminal)
- Local server: XAMPP (Apache + MySQL)

## Installation & Setup
1. Place the project folder in XAMPP's web root:
    - Windows: `C:\xampp\htdocs\job-portal`
2. Start Apache and MySQL via the XAMPP Control Panel.
3. Create the database and import schema:
    - Using phpMyAdmin: create a database (e.g., `hire_bridge`) and import the provided SQL file in db/hire_bridge.sql, or
    - Using MySQL CLI:
      ```
      mysql -u root -p
      CREATE DATABASE hire_bridge;
      USE hire_bridge;
      SOURCE path/to/database.sql;
      ```
4. Update database configuration in the project (example file: `constant.php`):
    ```php
    <?php
    define('DB_SERVER', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
    define('DB_NAME', 'hire_bridge');
    ?>
    ```
5. Open the app in your browser:
    - http://localhost/job-portal

## Project Structure (typical)
- /assets/        — CSS, JS, images
- /includes/      — shared PHP files (header, footer, config)
- /admin/         — admin interfaces
- /jobs/          — job listing and detail pages
- index.php       — home page
- README.md       — project readme

## Usage
- Admin: log in via the admin panel to add or manage jobs.
- Candidates: browse listings and submit applications through job detail pages.

## Troubleshooting
- Blank pages: enable PHP error reporting or check Apache error logs.
- DB connection errors: verify credentials and that MySQL is running.
- Port conflicts: ensure Apache uses available HTTP port (default 80) or adjust XAMPP settings.

## Contributing
- Fork the repo, create a feature branch, and submit a pull request with a description of changes.

## License
- Include an appropriate license file (e.g., MIT) if you plan to distribute the project.

## Contact
- For issues or questions, open an issue in the repository.
