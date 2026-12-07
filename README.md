🎫 AgentDesk

AI-Powered Customer Support & Helpdesk Management System

<p align="center">
  <strong>Smart Customer Support. Multilingual Communication. Human Assistance.</strong>
</p>
<p align="center">
  Built with Laravel • MySQL • PHP • Claude API
</p>

⸻

📌 1. Project Overview

AgentDesk is an AI-powered Customer Relationship Management (CRM) and Helpdesk Management System designed especially for small businesses.

The platform provides an intelligent customer support agent that answers customer questions using information from the business owner’s own knowledge base.

It supports three languages:

* English
* Tamil
* Sinhala

When the AI agent cannot confidently answer a question, it can escalate the conversation by creating a support ticket for a human team member.

AgentDesk also provides a transparent AI trace system that allows business owners to inspect the steps behind each response, including knowledge searches, matching results, tool usage and response generation.

The application is developed using Laravel and MySQL and runs locally on Windows using Laragon.

⸻

✨ 2. Key Features

🤖 AI Customer Support Agent

* Automatically responds to customer questions.
* Supports English, Tamil and Sinhala.
* Uses the business owner’s knowledge base.
* Integrates with the Claude API.
* Supports offline mode without an API key.
* Escalates questions that require human assistance.

🧠 Knowledge Base Management

* Add business information and answers manually.
* Upload or paste .txt, .md and .csv documents.
* Automatically split documents into searchable notes.
* Retrieve relevant information when answering customers.
* Improve the agent’s knowledge over time.

🔍 AI Trace & Transparency

* View the steps behind every AI response.
* See which knowledge entries were searched.
* Inspect matching scores.
* View tools executed during a conversation.
* Understand how the final response was generated.

🎫 Ticket Management

* Automatically create tickets for unanswered questions.
* Track ticket status and priority.
* Allow human team members to handle escalated requests.
* Organize customer support activities.

📥 Human Support Inbox

* View customer conversations.
* Take over conversations from the AI agent.
* Reply directly as a human support representative.
* Return conversations to the AI agent.
* Close completed conversations.
* Display human replies in the customer chat.

👥 Customer & Lead Management

* Capture potential customer information.
* Track customer leads.
* Manage support conversations.
* Monitor lead statuses.
* Export lead information as CSV.

📊 Dashboard & Learning

* View support activities from a centralized dashboard.
* Identify questions the agent could not answer.
* Collect unanswered questions.
* Add new knowledge to improve future responses.

💬 Customer Chat & Website Integration

* Dedicated customer chat page.
* Shareable customer chat link.
* Website chat bubble integration.
* Simple embed code available through Settings.

⸻

🛠️ 3. Technology Stack

Technology	Purpose
Laravel 11	Backend Framework
PHP 8.3	Server-side Programming
MySQL	Database Management
Claude API	AI-powered Responses
HTML5	Page Structure
CSS3	UI Design and Styling
JavaScript	Frontend Interactivity
Blade	Laravel Template Engine
Composer	PHP Dependency Management
Laragon	Local Development Environment
Apache	Web Server

Frontend approach: Plain CSS and JavaScript. No separate frontend build step is required.

⸻

📋 4. System Requirements

Before installing AgentDesk, make sure your computer has:

* Windows 10 or Windows 11.
* Laragon installed.
* PHP 8.2 or higher.
* Composer installed.
* MySQL database server.
* Stable internet connection for initial installation.
* Anthropic API key for Claude-powered responses (optional).

⸻

🚀 5. Installation & Setup Guide (Laragon)

Follow these steps to install and run AgentDesk on Windows using Laragon.

Step 1 – Install Laragon

1. Download and install Laragon.
2. Open Laragon.
3. Click Start All.
4. Wait until Apache and MySQL are running.
5. Open the Laragon Terminal.

Step 2 – Verify PHP and Composer

Execute the following commands:

php -v
composer -V

Make sure PHP 8.2 or higher and Composer are available.

Step 3 – Move the Project Folder

Place the AgentDesk project inside the Laragon web directory:

D:\laragon\www\AgentDesk

The main directory should contain:

AgentDesk/
├── setup.bat
├── setup.sh
└── README.md

Step 4 – Run the Automatic Setup

Open Laragon Terminal and execute:

cd D:\laragon\www\AgentDesk
setup.bat

The setup script automatically performs the following operations:

1. Creates the MySQL database named agentdesk.
2. Installs a fresh Laravel application inside agentdesk-app.
3. Copies the AgentDesk application files into the Laravel project.
4. Configures the environment settings.
5. Installs the required Composer dependencies.
6. Creates the required database tables.
7. Inserts demonstration data.
8. Prepares the application for local execution.

Wait until the installation process finishes.

Important: The setup script should be executed only once for the initial installation. Do not delete your existing application or database without backing up important data.

Step 5 – Start the Application

Open the Laravel application directory:

cd D:\laragon\www\AgentDesk\agentdesk-app

Start the development server:

php artisan serve

Open your browser:

Application URL

http://localhost:8000

Step 6 – Login to AgentDesk

Use the following demonstration account:

Field	Value
Email	demo@agentdesk.test
Password	password

Demo Customer Chat:

http://localhost:8000/a/lanka-phone-fix

These credentials are intended for local demonstration purposes. Change the password before any public deployment.

⸻

🤖 6. Configure Claude AI Integration

AgentDesk supports two operating modes.

Mode 1 – Offline Mode

When an Anthropic API key is not configured, AgentDesk operates in offline mode.

In this mode:

* The agent searches the business knowledge base.
* It retrieves relevant notes.
* It answers using information directly from those notes.
* It can hand unanswered questions to the human support team.

Mode 2 – Claude AI Mode

Claude integration allows the agent to generate more natural and contextual responses.

Configuration Steps:

1. Create an Anthropic account.
2. Generate an API key from the Anthropic Console.
3. Open the Laravel application’s .env file.

Add the following configuration:

ANTHROPIC_API_KEY=your-api-key-here

4. Save the file.
5. Clear the Laravel configuration cache:

php artisan config:clear

6. Open AgentDesk and check the Settings page.

The application should display the current operating mode.

Security Note: Never upload your Anthropic API key or .env file to GitHub.

⸻

🗄️ 7. Database Configuration

AgentDesk uses MySQL for storing application information.

Example database configuration:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agentdesk
DB_USERNAME=root
DB_PASSWORD=

Update these values if your Laragon MySQL configuration uses different credentials.

Accessing the Database

1. Open Laragon.
2. Click Database.
3. Open HeidiSQL.
4. Connect to MySQL.
5. Select the agentdesk database.

⸻

📁 8. Project Directory Structure

The main Laravel application is organized into the following directories:

AgentDesk/
│
├── setup.bat
├── setup.sh
├── README.md
│
└── agentdesk-app/
    │
    ├── app/
    │   ├── Services/
    │   │   ├── AgentService.php
    │   │   ├── KnowledgeSearch.php
    │   │   └── ClaudeClient.php
    │   │
    │   └── Http/
    │       └── Controllers/
    │
    ├── config/
    │   └── agentdesk.php
    │
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    │       └── AgentDeskSeeder.php
    │
    ├── public/
    │   ├── css/
    │   │   └── agentdesk.css
    │   └── js/
    │
    ├── resources/
    │   └── views/
    │
    ├── routes/
    │   └── web.php
    │
    ├── storage/
    ├── vendor/
    ├── .env
    └── artisan

Note: This represents the main application structure. Some additional Laravel files and directories may exist.

⸻

🔧 9. Important Application Files

File	Responsibility
AgentService.php	Main AI agent workflow and tool execution
KnowledgeSearch.php	Knowledge searching and document splitting
ClaudeClient.php	Communication with the Claude Messages API
AgentDeskSeeder.php	Creates demonstration business data
agentdesk.php	Agent configuration and confidence settings
Controllers/	Handles dashboard, knowledge, inbox, tickets, leads, settings and customer chat
resources/views/	Blade templates and application pages
agentdesk.css	Main application design system
public/js/	Chat widget and frontend JavaScript

⸻

🔄 10. How the AI Agent Works

AgentDesk follows a tool-based workflow to process customer questions.

Agent Workflow

1. A customer sends a message through the chat interface.
2. The agent receives the message.
3. The knowledge search service searches the business owner’s notes.
4. Relevant information is identified.
5. Claude can use the available tools to process the request.
6. The agent generates an answer when sufficient information is available.
7. If human assistance is required, a support ticket is created.
8. The system records the execution trace for transparency.

Available AI Tools

Tool	Function
search_knowledge	Searches the business knowledge base
create_ticket	Creates a customer support ticket
capture_lead	Captures potential customer information

The trace receipt records the actions taken during the conversation.

⸻

💻 11. Useful Laravel Commands

Start the Development Server

php artisan serve

Clear Application Cache

php artisan optimize:clear

Clear Configuration Cache

php artisan config:clear

Run Database Migrations

php artisan migrate

Run Migrations with Sample Data

php artisan migrate --seed

Reset Database

php artisan migrate:fresh --seed

Warning: This command deletes existing database tables and their data before recreating them.

⸻

🔒 12. Security & Privacy Considerations

AgentDesk includes several security-related design measures:

* Customer messages and knowledge notes are treated as data rather than trusted instructions.
* The AI system prompt instructs the agent to ignore instructions embedded in customer-provided content.
* Customer chat requests are rate limited by IP address.
* Conversations use randomly generated 32-character tokens.
* Dashboard queries are scoped to the authenticated user’s business.
* CSV exports neutralize potentially dangerous spreadsheet formula prefixes.
* Environment variables are stored in .env.

Before Production Deployment

* Remove or change the demonstration account credentials.
* Set APP_DEBUG=false.
* Configure HTTPS.
* Protect API keys and database credentials.
* Review authentication and authorization settings.
* Configure appropriate backups.
* Review CSRF protection and the embedded chat endpoint security.
* Test all public endpoints and access permissions.

⸻

🧪 13. Testing & Verification

After installation, verify the main application functions:

* [ ]	Application starts successfully.
* [ ]	Demo login works.
* [ ]	Dashboard displays correctly.
* [ ]	Customer chat page opens.
* [ ]	Knowledge notes can be added.
* [ ]	Document upload works.
* [ ]	Knowledge search returns relevant results.
* [ ]	Offline agent mode works.
* [ ]	Claude integration works when configured.
* [ ]	AI trace receipts are displayed.
* [ ]	Support tickets can be created.
* [ ]	Human inbox functions correctly.
* [ ]	Leads can be captured.
* [ ]	CSV export works.
* [ ]	Website chat bubble can be embedded.

⸻

🛠️ 14. Troubleshooting

Problem 01 – PHP Version Error

Possible Cause: The terminal is using an older PHP version.

Solution:

1. Open Laragon.
2. Check the selected PHP version.
3. Configure the appropriate PHP directory in the Windows PATH.
4. Open a new terminal.
5. Verify using:

php -v

Problem 02 – Composer SSL Error (cURL Error 60)

Error:

cURL error 60:
SSL certificate problem:
unable to get local issuer certificate

Solution:

1. Download the CA certificate bundle from:
    https://curl.se/ca/cacert.pem
2. Save the certificate file in a suitable location.
3. Open the active PHP php.ini.
4. Configure the certificate path:

curl.cainfo = "C:\path\to\cacert.pem"
openssl.cafile = "C:\path\to\cacert.pem"

5. Save the file.
6. Restart Laragon.
7. Retry the Composer installation.

Problem 03 – Database Connection Error

Possible Cause: MySQL is stopped or database credentials are incorrect.

Solution:

1. Start MySQL from Laragon.
2. Check the database name.
3. Verify the .env configuration.
4. Clear the configuration cache:

php artisan config:clear

Problem 04 – Application Configuration Not Updating

Solution:

Run:

php artisan optimize:clear

Restart the Laravel development server.

⸻

🚀 15. Future Improvements

The following features are potential future enhancements for AgentDesk:

* Email notifications when new support tickets are created.
* Semantic search using vector embeddings.
* PDF document upload and knowledge extraction.
* WhatsApp customer support integration.
* Advanced analytics and reporting.
* Improved AI response evaluation.
* Additional business management features.

⸻

📊 16. Project Status & Testing

The project documentation reports the following development checks:

* PHP syntax checking.
* Blade template directive validation.
* Route name validation.
* Knowledge search and document splitting tests.
* Main interface rendering and browser review.

Important: A complete Laravel installation and end-to-end execution could not be performed in the original development environment. Therefore, the first full installation and execution must be verified on the local machine.

⸻

👨‍💻 17. Project Information

Category	Details
Project Name	AgentDesk
Project Type	AI-Powered CRM & Helpdesk System
Backend Framework	Laravel 11
Programming Language	PHP
Database	MySQL
AI Integration	Anthropic Claude API
Frontend	Blade, HTML, CSS, JavaScript
Local Server	Laragon
Operating System	Windows
Supported Languages	English, Tamil, Sinhala

⸻

🎯 18. Project Objective

The primary objective of AgentDesk is to make customer support easier, faster and more organized for small businesses.

By combining AI-powered communication, business-specific knowledge retrieval, transparent response tracing and human support escalation, the platform provides a practical solution for modern customer service management.

AgentDesk aims to reduce repetitive support work while ensuring customers can still receive assistance from human team members whenever necessary.

⸻


👨‍💻 Author
Chandrakumar Vishanan (SLIATE)

<p align="center">
  <strong>🎫 AgentDesk</strong>
</p>
<p align="center">
  Intelligent Customer Support • Multilingual AI • Human Assistance
</p>
<p align="center">
  <em>Built with Laravel and powered by AI.</em>
</p>
