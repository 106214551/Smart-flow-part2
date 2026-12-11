# Smart-flow – Project 2

## About the Project

Smart-flow is a web-based recruitment platform developed as part of **COS10026 – Web Technology project** at BUC x Swinburne University of Technology.

The website allows applicants to explore available job opportunities and submit Expressions of Interest (EOIs). It also provides a management interface for administrators to review and manage submitted applications.

## Features

### Public Website
- Home page introducing Smart-flow.
- About page displaying team member information and contributions.
- Dynamic job listings retrieved from a MySQL database.
- Job search functionality.
- Online application form with client-side and server-side validation.
- Application processing with automatically generated EOI numbers.

### Manager Features
- Secure manager login and logout.
- Session-based authentication.
- View submitted EOIs.
- Search, filter and sort applications.
- Update EOI application statuses.
- Delete applications by job reference.

## Technologies Used

- HTML5
- CSS3
- PHP
- MySQL / MariaDB
- JavaScript
- XAMPP
- Git and GitHub

## Installation and Setup

### Requirements
- XAMPP (Apache and MySQL)
- A web browser
- Git (optional, for cloning the repository)

### 1. Clone the Repository

Clone the repository into your XAMPP `htdocs` directory:

```bash
git clone https://github.com/106214551/Smart-flow-part2.git
```

Alternatively, download the repository as a ZIP file and extract it into `htdocs`.

### 2. Start XAMPP

Open the XAMPP Control Panel and start:
- Apache
- MySQL

### 3. Create the Database

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create a database named `smartflow`.
3. Select the newly created database.
4. Open the **Import** tab.
5. Import the `sql/smartflow.sql` file.

The SQL export creates the required tables and includes sample data for testing.

### 4. Check Database Configuration

Open `settings.php` and ensure the database connection settings match your local XAMPP configuration.

### 5. Open the Website

Visit:

http://localhost/Smart-flow-part2/

If your project folder has a different name, replace `Smart-flow-part2` in the URL with that folder name.

## Manager Login

Use the following credentials to access the manager interface:

- **Username:** `admin`
- **Password:** `admin`

## Database Structure

The `smartflow` database contains four main tables:

| Table | Description |
|---|---|
| `users` | Stores manager login credentials. |
| `jobs` | Stores available job listings. |
| `eoi` | Stores applicant Expressions of Interest and their statuses. |
| `about` | Stores team member information and contributions. |

The `sql` directory contains individual SQL scripts for each table, as well as the complete database export (`smartflow.sql`).

## Project Team

| Team Member | Student ID |
|---|---|
| Mohammed Sami Aljattal | 106218087 |
| Malik Al Badri | 106195601 |
| Rabie Abdullah | 106242400 |
| Khadija Boussaha | 106237257 |
| Sara Kneina | 106214551 |

## Repository Structure

```text
Smart-flow-part2/
├── css/ or styles/
├── images/
├── sql/
│   ├── about.sql
│   ├── eoi.sql
│   ├── jobs.sql
│   ├── users.sql
│   └── smartflow.sql
├── index.php
├── jobs.php
├── apply.php
├── about.php
├── manage.php
├── login.php
├── logout.php
├── process_eoi.php
├── settings.php
├── header.inc
├── nav.inc
└── footer.inc
```

*Note: The directory structure is a general overview. Refer to the repository for the complete list of files.*

## Academic Project

Developed for COS10026 at Barzan University College in partnership with Swinburne University of Technology.
