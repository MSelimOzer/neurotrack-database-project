# NeuroTrack — Cognitive Performance Tracking System

NeuroTrack is a database applications project developed for **CS306 Database Systems**. The project starts from a database design and demonstrates a working web-integrated system using **PHP**, **XAMPP**, **MySQL**, and **MongoDB**.

The application tracks users' phone usage habits and cognitive performance through memory and attention scores. It also includes SQL triggers, stored procedures, and a MongoDB-backed support ticket system to demonstrate both relational and NoSQL database usage in one project.

## Features

- PHP web interface served through XAMPP
- MySQL relational database for user, daily record, distraction time, neuro score, memory, and attention data
- MongoDB support ticket system for user/admin ticket workflows
- SQL triggers demonstrated through web pages
- SQL stored procedures demonstrated through web forms
- Admin and user-facing pages
- Sample database dump included for local setup

## Technologies Used

- PHP
- XAMPP / Apache
- MySQL
- MongoDB
- MongoDB PHP Driver
- HTML, CSS, JavaScript
- phpMyAdmin

## Project Structure

```text
.
├── scripts/
│   ├── admin/              # Admin-facing MongoDB ticket pages
│   └── user/               # User-facing pages, triggers, procedures, tickets
├── database/
│   └── SQLDump.sql         # MySQL schema, mock data, triggers, and procedures
├── docs/
│   └── Group41_Phase4_Report.pdf
├── .gitignore
└── README.md
```

## Database Components

### MySQL

The MySQL database is named `cognitive_db` and includes:

- `User`
- `DailyRecord`
- `DistractionTime`
- `NeuroScore`
- `Memory`
- `Attention`

It also includes the following triggers and stored procedures:

- `trg_update_total_score_on_neuroscore_insert`
- `trg_prevent_negative_weekly_change`
- `sp_get_user_performance_summary`
- `sp_get_top_distraction_apps`

### MongoDB

MongoDB is used for the support ticket system.

- Database: `cognitive_db`
- Collection: `tickets`

## How to Run Locally

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/neurotrack-database-project.git
```

### 2. Move the project into XAMPP

Place the project folder under your XAMPP `htdocs` directory.

Example on Windows:

```text
C:\xampp\htdocs\neurotrack-database-project
```

### 3. Start services

Start the following services:

- Apache from XAMPP Control Panel
- MySQL from XAMPP Control Panel
- MongoDB service locally

### 4. Import the MySQL database

Open phpMyAdmin and import:

```text
database/SQLDump.sql
```

The dump creates and uses the database named:

```text
cognitive_db
```

### 5. Check MySQL connection settings

The MySQL connection is configured in:

```text
scripts/user/db.php
```

Default XAMPP settings are used:

```php
$host = 'localhost';
$dbname = 'cognitive_db';
$user = 'root';
$pass = '';
```

### 6. Check MongoDB connection settings

MongoDB connection helpers are located at:

```text
scripts/user/mongo.php
scripts/admin/mongo.php
```

Default local MongoDB URI:

```text
mongodb://localhost:27017
```

### 7. Open the application

User pages:

```text
http://localhost/neurotrack-database-project/scripts/user/
```

Admin pages:

```text
http://localhost/neurotrack-database-project/scripts/admin/
```

## Notes

This project was developed for educational purposes as a complete database systems term project. It demonstrates database design, SQL implementation, trigger/procedure logic, web integration, and NoSQL usage through MongoDB.

## Contributors

- Mustafa Selim Özer
- Zehra Nehir Durak
