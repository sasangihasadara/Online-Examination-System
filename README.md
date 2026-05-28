# Online Examination System

A web-based online examination system built with PHP, HTML, CSS, JavaScript, and MySQL.

## Project Structure

- `Online_Examination_System/`
  - `01/` - Administrator dashboard and notice management pages.
  - `02/` - Student authentication and student dashboard pages.
  - `03/` - Exam dashboard, notice board, and related pages.
  - `04/` - Instructor inquiries and dashboard pages.
  - `05/` - Tutor authentication, profile, and dashboard pages.
  - `exam_system_crud.sql` - SQL script for creating required database tables.
  - `Help.txt` - Additional project guidance.

## Features

- User login and registration for students, tutors, and administrators.
- Dashboard pages for managing exams, notices, inquiries, and profiles.
- CRUD operations for exam-related data and user management.
- Responsive UI with separate styles and scripts for each section.

## Setup Instructions

1. Create a MySQL database for the application.
2. Import `Online_Examination_System/exam_system_crud.sql` into the database.
3. Update the database connection settings in each `Connect.php` file.
4. Place the project folder under your web server root (for example, `htdocs` for XAMPP).
5. Open the appropriate PHP pages in your browser and log in using the configured accounts.

## Notes

- Each numbered folder appears to represent a different module or user role.
- Review `Help.txt` for any additional instructions provided with the project.

## License

This project does not include a license by default. Add one if you plan to share it publicly.
