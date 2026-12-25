## Project Overview
This project focuses on the development and implementation of a TAGS information system designed to record and monitor student attendance and grades in laboratory courses. The application aims to facilitate and automate educational processes while providing a secure environment for managing sensitive data.
The administrator can upload student records and total absences for specific laboratory courses and semesters through Excel files. Professors can search for students using specific criteria, including Registration Number (AM), surname, academic year, and course, accessing only data related to the courses they teach. Administrators have access to records across all professors' courses.
Additionally, the system generates real-time statistical charts based on user-defined filters to visualize overall student performance. Professors can also select a checkbox to display a table containing the original Excel records, according to the selected filters.

## Technologies Used

### Backend
- PHP 8.4.1
### Frontend
- HTML5
- CSS3
- JavaScript
- Bootstrap
- Chart.js
### Database
- MySQL
- MySQL Workbench 8.0 CE
- phpMyAdmin
### Libraries & Dependencies
- PhpSpreadsheet 5.2
- Composer 2.8.12
### Development Environment
- Visual Studio Code
- WAMP Server (Apache, PHP, MySQL)
### Testing
- Google Chrome
- Mozilla Firefox
  
## Application Architecture

### 1. Page Communication
The application follows a multi-page architecture. Navigation is handled through PHP `include` and the `GET['page']` parameter, while `GET` and `POST` methods enable data exchange. PHP sessions maintain user authentication and access permissions across pages.

### 2. Database Architecture
The application uses a MySQL database named `tags0404`, consisting of five tables: `users`, `roles`, `class`, `presence`, and `grades`. The tables are connected through primary and foreign keys, ensuring data integrity and relationships between users, courses, attendance records, and grades. InnoDB is used as the storage engine.

### 3. Database–Application Communication
PHP acts as the intermediary between the frontend and the MySQL database. Database connectivity is implemented using PDO, while prepared statements are used for secure SQL queries. The application mainly uses `SELECT` and `INSERT` operations to retrieve and store data.

### 4. Excel Integration
Excel files containing student attendance and grades are imported using PhpSpreadsheet. Uploaded files are processed through PHP and their data is stored in the corresponding MySQL tables.

## Application Functionality

### 1. User Registration & Authentication
<img width="218" height="228" alt="image" src="https://github.com/user-attachments/assets/e5e52587-4d9b-4ce6-ba7e-234a98053986" />
<img width="298" height="182" alt="image" src="https://github.com/user-attachments/assets/03846a86-e8e2-4aa3-92ef-8889691dbea3" />

Users can register and log in using their credentials. The application uses PHP sessions to maintain authentication and distinguish between two roles:

- **Administrator:** Full access to all courses, student records, and management functions.
- **Professor:** Restricted access to student records belonging to their assigned courses.

### 2. Main Dashboard & Navigation
<img width="473" height="204" alt="image" src="https://github.com/user-attachments/assets/e710e533-08b2-4825-888c-fb81ffcef2f7" />
<img width="798" height="358" alt="image" src="https://github.com/user-attachments/assets/c827c500-d952-415e-9cee-fcba788f3f8c" />
<img width="874" height="75" alt="image" src="https://github.com/user-attachments/assets/22bd6481-2eb8-4ad2-9235-bd21bb7c0179" />
Administrator Application Interface

<img width="687" height="311" alt="image" src="https://github.com/user-attachments/assets/0a94bfad-3ba3-4793-9f60-e275a1222c88" />
<img width="874" height="63" alt="image" src="https://github.com/user-attachments/assets/22ac8cbf-3aca-4298-9b4e-05fcf31cb606" />

User Interface


After successful login, users are redirected to the main application interface. The navigation menu is dynamically configured according to their role, providing access only to the permitted functionalities.

### 3. Excel Data Import
<img width="273" height="169" alt="image" src="https://github.com/user-attachments/assets/79e2fc07-25a6-4653-b7e0-9117455c1d71" />
<img width="273" height="150" alt="image" src="https://github.com/user-attachments/assets/c6a4698a-53c4-45a8-b980-5d6d7ef7d852" />
<img width="703" height="144" alt="image" src="https://github.com/user-attachments/assets/f7ef5809-ac6e-4687-87ce-b99143092a69" />


Administrators can import Excel files containing student grades and attendance records. Separate import forms are provided for each type of data.

Using PhpSpreadsheet, the application validates uploaded files and stores their contents in the corresponding MySQL tables. Invalid or duplicate imports are rejected, with appropriate warning messages.

### 4. Student Search & Filtering
<img width="828" height="372" alt="image" src="https://github.com/user-attachments/assets/3d28910e-fc36-4060-a009-76d67a2f26b9" />
<img width="733" height="196" alt="image" src="https://github.com/user-attachments/assets/62fb6d20-878d-4e17-90ea-d9ea6079c7b2" />

The application provides separate search interfaces for grades and attendance records. Users can filter student information based on:

- Registration Number (AM).
- First and last name.
- Academic year.
- Course.

Professors can access only records related to their assigned courses, whereas administrators can search across all courses and professors.

Search results are dynamically retrieved from the database according to the selected criteria.

### 5. Statistical Charts & Data Visualization
<img width="696" height="310" alt="image" src="https://github.com/user-attachments/assets/d6d3109a-8237-40e9-bcaa-7de64bf98f2f" />
<img width="671" height="279" alt="image" src="https://github.com/user-attachments/assets/913661ae-8376-44de-93dd-eae6eac61b8a" />
<img width="739" height="160" alt="image" src="https://github.com/user-attachments/assets/93c9fccd-3985-459b-9191-d705edee6b1b" />

The application provides a statistical analysis interface for visualizing student performance.

Users can apply filters based on academic year, course, and, for administrators, professor. The system retrieves the corresponding records and calculates:

- Average grades from the three assessments.
- Student pass rates.

Results are presented through dynamic **Bar Charts and Pie Charts**, implemented using Chart.js. Users can select which charts to display.

Additionally, a checkbox allows users to display a table containing the original Excel records corresponding to the selected filters.

### 6. Logout
<img width="559" height="251" alt="image" src="https://github.com/user-attachments/assets/4f3528a1-9886-4d54-ae61-66f649bd1c87" />
<img width="548" height="264" alt="image" src="https://github.com/user-attachments/assets/274bb33c-7907-4f96-960d-83ada7e97c19" />

Users can securely disconnect from the application through the logout option. A confirmation message is displayed before the session is destroyed and the user is redirected to the login page.
