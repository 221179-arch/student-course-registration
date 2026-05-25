Student Course Registration System

Project Description
This project is a web-based Student Course Registration System. The system allows students to log in, view available courses, register for courses, view their registered courses, and drop courses. It also allows the administrator to manage courses and prerequisite rules.

Technologies Used
- HTML
- CSS
- Bootstrap
- JavaScript
- jQuery
- AJAX
- PHP
- MySQL
- phpMyAdmin
- XAMPP

Main User Roles
1. Student
   The student can log in, view available courses, search for courses, register for courses, view registered courses, and drop registered courses.

2. Administrator
   The administrator can log in, add new courses, edit course information, delete courses, add prerequisite rules, and delete prerequisite rules.

Login Accounts

Student Account:
Email: student1@gmail.com
Password: 123456

Administrator Account:
Email: admin@gmail.com
Password: admin123

Main Features
- Login system for students and administrators
- Session-based user access
- Display courses from the database
- Search courses by course code or course title
- Register for available courses
- Prevent duplicate course registration
- Check course capacity before registration
- Check prerequisite completion before registration
- Display registered courses for each student
- Drop registered courses
- Add, edit, and delete courses by administrator
- Add and delete prerequisite rules by administrator
- Logout system

Database Tables
The database name is:
course_registration_system

The main tables are:
1. students
   Stores student account information.

2. admins
   Stores administrator account information.

3. courses
   Stores course information such as course code, title, description, credit hours, capacity, and number of registered students.

4. registrations
   Stores the courses registered by students.

5. course_prerequisites
   Stores prerequisite rules between courses.

6. completed_courses
   Stores courses already completed by students. This table is used to check whether the student completed the required prerequisite before registration.

How to Run the Project
1. Open XAMPP Control Panel.
2. Start Apache.
3. Start MySQL.
4. Put the project folder inside:
   C:\xampp\htdocs\

5. The project folder should be:
   C:\xampp\htdocs\student-course-registration\

6. Open the browser and go to:
   http://localhost:8080/student-course-registration/index.html

7. Open phpMyAdmin using:
   http://localhost:8080/phpmyadmin

8. Make sure the database course_registration_system exists and contains the required tables.

Important PHP Files
- config/db.php
  Connects the project to the MySQL database.

- php/login.php
  Checks the user login information and starts the session.

- php/logout.php
  Ends the session and returns the user to the login page.

- php/get_courses.php
  Gets available courses from the database.

- php/register_course.php
  Registers a student in a course after checking duplicate registration, capacity, and prerequisites.

- php/get_my_courses.php
  Gets the courses registered by the logged-in student.

- php/drop_course.php
  Drops a registered course from the database.

- php/admin_get_courses.php
  Gets all courses for the administrator page.

- php/admin_add_course.php
  Adds a new course to the database.

- php/admin_update_course.php
  Updates course information.

- php/admin_delete_course.php
  Deletes a course and related records from the database.

- php/admin_get_prerequisites.php
  Gets prerequisite rules from the database.

- php/admin_add_prerequisite.php
  Adds a prerequisite rule.

- php/admin_delete_prerequisite.php
  Deletes a prerequisite rule.

