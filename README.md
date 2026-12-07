🎫 AgentDesk – CRM & Helpdesk Management System

<p align="center">
  <strong>A Modern Customer Relationship Management & Helpdesk Platform</strong>
</p>
<p align="center">
  Built with Laravel 11, PHP 8.3, MySQL, and Tailwind CSS
</p>

⸻

📌 Project Overview

AgentDesk is a modern CRM (Customer Relationship Management) and Helpdesk Management System designed to simplify customer support operations and business communication.

The system provides a centralized platform for managing customer support tickets, agents, customer information, leads, and follow-ups.

It helps organizations organize customer requests, monitor support activities, assign responsibilities, and improve overall workflow efficiency.

The project was developed using Laravel 11 and MySQL and configured to run locally on a Windows environment using Laragon.

⸻

✨ Key Features

Feature	Description
📊 Dashboard	Displays total tickets, open tickets, closed tickets, and agents.
🎫 Ticket Management	Create, assign, update priorities, and close support tickets.
👨‍💻 Agent Management	Add, edit, view, and delete support agents.
👥 Customer Management	Manage customer information and view customer history.
🎯 Lead Management	Track potential customers and monitor lead statuses.
🔍 Search & Filtering	Filter tickets by status, priority, and assigned agent.
🔐 Authentication	Secure login, registration, and logout functionality.
📱 Responsive Design	User-friendly interface for desktop and mobile devices.

⸻

🛠️ Technology Stack

Technology	Version / Usage
Laravel	11
PHP	8.3.37
MySQL	8
HTML5	Frontend Structure
Tailwind CSS	UI Styling
Alpine.js	Frontend Interactivity
Composer	2.10.3
Laragon	Local Development Environment
Apache	Web Server
Windows	10 / 11

⸻

📋 System Requirements

Before installing AgentDesk, ensure that the following requirements are available:

* Windows 10 or Windows 11
* Laragon Full Version
* PHP 8.3 or higher (compatible version)
* Composer 2.x
* MySQL 8 or compatible version
* Stable internet connection for dependency installation
* Sufficient disk space for Laravel packages

⸻

🚀 Installation & Setup Guide

Follow these steps to install and run AgentDesk on your local machine.

Step 1 – Install Laragon

1. Download Laragon Full from the official website.
2. Install Laragon on your Windows computer.
3. Open Laragon.
4. Click Start All.
5. Make sure Apache and MySQL are running.
6. Open the Laragon Terminal.

Step 2 – Verify PHP and Composer

Run the following commands:

php -v
composer -V

Expected environment versions:

PHP 8.3.37
Composer version 2.10.3

Step 3 – Place the Project Folder

Move the downloaded AgentDesk project folder into:

D:\laragon\www\AgentDesk

The project directory should contain:

AgentDesk/
├── setup.bat
└── README.md

Step 4 – Run the Automatic Setup Script

Open Laragon Terminal and execute:

cd D:\laragon\www\AgentDesk
setup.bat

The setup script automatically performs the following operations:

1. Creates a MySQL database named agentdesk.
2. Creates a new Laravel application inside agentdesk-app.
3. Generates and configures the .env file.
4. Installs Laravel dependencies using Composer.
5. Runs database migrations.
6. Inserts sample data using database seeders.
7. Generates the Laravel application key.

Note: The installation time depends on your internet connection and system performance.

Wait until the setup process finishes successfully.

Step 5 – Start the Application

Navigate to the Laravel application directory:

cd agentdesk-app

Start the Laravel development server:

php artisan serve

Open your browser and visit:

Local Development URL:

http://localhost:8000

Laragon Pretty URL:

http://agentdesk-app.test

The Pretty URL requires the appropriate Laragon virtual host configuration.

Step 6 – Login to the System

Use the following default credentials if they are configured in the database seeder:

Field	Default Value
Email	admin@agentdesk.com
Password	password

Important: Change the default password before using the system in a shared or production environment.

⸻

🗄️ Database Configuration

AgentDesk uses MySQL as its primary database.

The database configuration is stored in the Laravel .env file.

Example configuration:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agentdesk
DB_USERNAME=root
DB_PASSWORD=

Laragon commonly uses the root account with an empty password by default.

If your MySQL configuration is different, update the .env file accordingly.

Accessing the Database

1. Open Laragon.
2. Click Database.
3. Open HeidiSQL.
4. Connect to the MySQL server.
5. Select the agentdesk database.

⸻

📁 Project Directory Structure

AgentDesk/
│
├── setup.bat
│
├── README.md
│
└── agentdesk-app/
    │
    ├── app/
    │   ├── Models/
    │   └── Http/
    │       └── Controllers/
    │
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    │
    ├── public/
    │   ├── css/
    │   ├── js/
    │   └── images/
    │
    ├── resources/
    │   └── views/
    │
    ├── routes/
    │   └── web.php
    │
    ├── storage/
    │
    ├── vendor/
    │
    ├── .env
    │
    └── artisan

Note: The structure above represents the main Laravel application directories. Additional files and folders may exist depending on the installed packages and project configuration.

⸻

▶️ Running the Project

There are two ways to run AgentDesk.

Option 1 – Using Laragon

1. Open Laragon.
2. Click Start All.
3. Make sure Apache and MySQL are running.
4. Open your browser.
5. Visit:

http://agentdesk-app.test

Option 2 – Using Laravel Artisan

Open Laragon Terminal and execute:

cd D:\laragon\www\AgentDesk\agentdesk-app
php artisan serve

Then visit:

http://localhost:8000

To stop the development server, press:

Ctrl + C

⸻

🔧 Problems Encountered & Solutions

During the initial setup and configuration of AgentDesk, several technical issues were encountered. The following sections document the problems and the solutions applied.

Problem 01 – SSL Certificate Error (cURL Error 60)

Error Message:

curl error 60: SSL certificate problem:
unable to get local issuer certificate
Failed to download repo.packagist.org/packages.json

Cause:

Composer could not establish a trusted SSL connection while downloading Laravel dependencies. Antivirus network filtering and certificate configuration were investigated as possible causes.

Solution Applied:

1. Checked the antivirus SSL and network protection settings.
2. Reviewed the PHP and Composer certificate configuration.
3. Removed the incomplete agentdesk-app installation.
4. Retried the setup process after correcting the connection issue.
5. Verified that Composer could download the required packages.

Problem 02 – Connection Timeout (cURL Error 28)

Error Message:

curl error 28: Connection timed out
Failed to download repo.packagist.org

Cause:

The connection to Packagist was timing out during dependency installation. Unstable internet connectivity and network filtering were investigated.

Solution Applied:

1. Checked the internet connection.
2. Tested network connectivity using:

ping repo.packagist.org

3. Reviewed antivirus firewall settings.
4. Retried the Composer installation.
5. Used a mobile hotspot when the Wi-Fi connection was unstable.
6. Waited for the dependency installation to finish.

Problem 03 – setup.bat Not Running

Problem:

The setup.bat script did not execute when the command was entered from the www directory.

Cause:

The terminal was not pointing to the directory containing the setup script.

Solution Applied:

Navigated to the correct project directory:

cd D:\laragon\www\AgentDesk

Then executed:

setup.bat

Lesson Learned:

Always verify the current working directory before executing project setup scripts.

⸻

💻 Useful Laravel Commands

The following commands are useful for maintaining and managing the AgentDesk application.

Server Management

php artisan serve

Clear Application Cache

php artisan optimize:clear

Clear Configuration Cache

php artisan config:clear

Run Database Migrations

php artisan migrate

Run Migrations with Sample Data

php artisan migrate --seed

Reset Database and Run Seeders

php artisan migrate:fresh --seed

Warning: This command deletes existing database tables and their data before recreating them.

Create a Controller

php artisan make:controller TicketController

Create a Model with Migration

php artisan make:model Ticket -m

⸻

🔒 Security Considerations

Security is an important aspect of any CRM and Helpdesk Management System.

* Never upload the .env file to a public GitHub repository.
* Never expose your Laravel APP_KEY.
* Avoid using default administrator credentials in production.
* Use strong database passwords.
* Keep Laravel and Composer dependencies updated.
* Configure proper user authentication and authorization.
* Do not disable antivirus or firewall protection permanently.
* Use HTTPS when deploying the application to a live server.

⸻

🧪 Testing & Verification

After installation, verify that the following functions are working correctly:

* [ ]	Application opens successfully.
* [ ]	Administrator can log in.
* [ ]	Dashboard statistics are displayed.
* [ ]	Tickets can be created and updated.
* [ ]	Agents can be managed.
* [ ]	Customer records can be managed.
* [ ]	Leads can be created and tracked.
* [ ]	Search and filtering work correctly.
* [ ]	Logout functionality works.
* [ ]	Database records are stored correctly.

⸻

👨‍💻 Project Information

Detail	Information
Project Name	AgentDesk
Project Type	CRM & Helpdesk Management System
Backend Framework	Laravel 11
Programming Language	PHP 8.3
Database	MySQL
Frontend	Blade, Tailwind CSS, Alpine.js
Development Environment	Laragon
Operating System	Windows
Development Date	December 2026

⸻

📞 Troubleshooting Checklist

If AgentDesk does not start correctly, check the following:

1. Is Laragon running?
2. Are Apache and MySQL services started?
3. Is the correct PHP version selected?
4. Is Composer installed and working?
5. Is the database named agentdesk available?
6. Are the database credentials correct in .env?
7. Are you executing commands from the correct directory?
8. Is your internet connection stable during installation?
9. Have all Composer dependencies been installed?
10. Have the database migrations completed successfully?

⸻

🎯 Project Goal

The main goal of AgentDesk is to provide a centralized and user-friendly platform for managing customer support activities and business relationships.

By combining customer management, ticket tracking, agent management, and lead monitoring, AgentDesk aims to improve operational organization and simplify helpdesk workflows.

⸻
👨‍💻 Author
Chandrakumar Vishanan (SLIATE)

<p align="center">
  <strong>🎫 AgentDesk – Simplifying Customer Support & Management</strong>
</p>
<p align="center">
  Developed with Laravel ❤️
</p>
