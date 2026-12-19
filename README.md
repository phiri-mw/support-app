# Support App — Department-Based Help Desk & Ticket System

A Laravel help desk and query tracking application built with **PostgreSQL** and **Bootstrap 5**. Users submit support tickets routed directly to specific departments via department-managed query categories, while department owners and system administrators manage queues, categories, and dynamic roles.

---

## Features

- **Role-Based Access Control (RBAC):** Dynamic `roles` table (`user`, `department_owner`, `admin`, plus custom admin-created roles) with automatic core-role initialization and first-user admin promotion.
- **Department & Category Management:** Administrators create departments and assign department owners; department owners create, edit, and toggle active query categories scoped strictly to their department.
- **Department-Routed Ticket Submission:** Users submit tickets with contact email, phone number, department-grouped query category, priority (`low`, `medium`, `high`), description, and optional file attachments (`JPG`, `PNG`, `PDF`, `DOC`, `DOCX`).
- **Ticket Lifecycle & Threaded Replies:** Track tickets across `open`, `in_progress`, `resolved`, and `closed` statuses with two-way threaded conversations, attachments, automatic status progression on staff reply, and automatic reopening on user follow-up.
- **Role-Specific Navigation:** Tailored Bootstrap 5 workspace action pills for regular users, department owners, and administrators, paired with a user initials profile menu.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend** | PHP 8.2+ / Laravel 11+ |
| **Database** | PostgreSQL |
| **Frontend** | Laravel Blade, Bootstrap 5, Bootstrap Icons, Vite |

---

## Getting Started

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js & NPM
- PostgreSQL

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/phiri-mw/support-app.git
   cd support-app

2. **Install PHP and JavaScript dependencies**
   ```bash
   composer install
   npm install

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
    **Open .env and configure your Database connection e.g.**
   ```bash
            DB_CONNECTION=pgsql
            DB_HOST=127.0.0.1
            DB_PORT=5432
            DB_DATABASE=your_database_name
            DB_USERNAME=your_username
            DB_PASSWORD=your_password
     ```

5. **Run database migrations and link storage**
    ```
   php artisan migrate
   php artisan storage:link


6. **Build frontend assets and start the server**
    ```
   npm run build
   php artisan serve
*Visit http://127.0.0.1:8000 in your browser.*

6. **Create your Admin account**

Register the first user account through the browser registration page. The application automatically initializes core roles on boot and assigns the admin role to the very first registered user.

## Core Database Schema
## Core Database Schema

| Table | Description & Key Columns |
| :--- | :--- |
| **`roles`** | Adjustable system roles (`id`, `name`, `description`). |
| **`users`** | Registered accounts linked to a role (`id`, `role_id`, `name`, `email`, `password`). |
| **`departments`** | Organizational units managed by an assigned owner (`id`, `name`, `description`, `user_id`). |
| **`categories`** | Department-owned query categories (`id`, `department_id`, `title`, `is_active`). |
| **`tickets`** | Support requests (`id`, `ticket_number`, `user_id`, `category_id`, `email`, `phone_number`, `subject`, `description`, `attachment`, `priority`, `status`). |
| **`ticket_replies`** | Threaded conversation messages and attachments (`id`, `ticket_id`, `user_id`, `message`, `attachment`). |

## Running Tests
   ```bash
   php artisan test
