# Support App — Help Desk & Request Query System

A Laravel-based help desk application built to receive, track, assign, and resolve customer support queries and service requests.

---

## Features

* **Query Submission Portal:** Clean interface for users/guests to submit support tickets with categories, priority levels, and descriptions.
* **Ticket Tracking & Statuses:** Track requests through `Open`, `In Progress`, `Waiting on Customer`, `Resolved`, and `Closed` stages.
* **Threaded Conversations:** Real-time reply threads between requesters and support agents, including **internal notes** visible only to staff.
* **Agent Dashboard & Queue:** Filterable ticket queue allowing agents to claim tickets, update statuses, and prioritize urgent issues.
* **Role-Based Access Control (RBAC):** Separate permissions for Customers/Requesters, Support Agents, and Administrators.
* **Email Notifications:** Automated alerts when a ticket is created, updated, or replied to.

---

## Tech Stack

* **Backend:** PHP 8.2+ / Laravel 11+
* **Database:** MySQL / PostgreSQL / SQLite
* **Frontend:** Blade / Tailwind CSS *(update with Livewire, Inertia, or React/Vue if used)*
* **Queue & Mail:** Laravel Queues & Mailables

---

## Getting Started

### Prerequisites

* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL, PostgreSQL, or SQLite

### Installation

1. **Clone the repository**
   ```bash
   git clone  https://github.com/phiri-mw/help-desk.git
   cd support-app
   ```

2. **Install PHP and JavaScript dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Open `.env` and configure your database (`DB_*`) and mail (`MAIL_*`) credentials.


6. **Start the development servers**
   ```bash
   npm run dev
   php artisan serve
   ```
   Visit `http://127.0.0.1:8000` in your browser.

---

## Core Database Schema

* **`users`** — Stores customers, support agents, and admins (`role`).
* **`tickets`** — Stores incoming queries (`reference_code`, `subject`, `description`, `status`, `priority`, `user_id`, `assigned_to`).
* **`ticket_replies`** — Stores conversation messages and staff-only internal notes (`ticket_id`, `user_id`, `body`, `is_internal_note`).

---

## Running Tests

```bash
php artisan test
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org).
