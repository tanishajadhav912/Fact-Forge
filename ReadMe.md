# FactForge – Online Quiz Portal

FactForge is a web-based quiz portal that allows users to attempt subject-wise assessments, answer multiple-choice questions, and view their performance.

## Features

- User registration and login
- Four assessment categories:
  - Java Programming
  - Data Structures and Algorithms (DSA)
  - Web Development
  - Artificial Intelligence and Machine Learning (AI & ML)
- 20 multiple-choice questions per assessment
- 15-minute assessment timer
- Automatic submission when the timer ends
- Automatic evaluation and result display
- Performance summary

## Technologies Used

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL
- Local Server: XAMPP

## How to Run the Project

1. Install XAMPP.
2. Copy the project folder into `C:\xampp\htdocs`.
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Create a database named `quiz_portal`.
6. Import the `quiz_portal.sql` file into the database.
7. Check the database connection settings in `db.php`.
8. Open `http://localhost/quiz_portal2/` in your browser.

## Project Structure

- `index.php` – Login and registration page
- `auth.php` – Authentication handling
- `dashboard.php` – Assessment dashboard
- `test.php` – Quiz interface and timer
- `submit_test.php` – Assessment submission and evaluation
- `logout.php` – Logout functionality
- `db.php` – Database connection
- `style.css` – Styling
- `quiz_portal.sql` – Database export

## Purpose

This project was developed to practise PHP, MySQL, frontend development, database connectivity, and basic web application development.