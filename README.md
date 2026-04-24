<div align="center">

# Project CRM

**A role-based CRM and Task Management System built on Yii2**

[![PHP](https://img.shields.io/badge/PHP-%3E%3D8.0-blue?logo=php)](https://www.php.net/)
[![Yii2](https://img.shields.io/badge/Yii2-Advanced-orange)](https://www.yiiframework.com/)
[![MySQL](https://img.shields.io/badge/Database-MySQL%2FMariaDB-blue?logo=mysql)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-BSD--3--Clause-green)](LICENSE.md)

Project CRM streamlines employee task assignment, tracking, and accountability with automated deadline enforcement, a strike system, multi-role dashboards, and rich email notifications.

</div>

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [User Roles & Permissions](#user-roles--permissions)
- [Task Workflow](#task-workflow)
- [Automated Processes (Cron)](#automated-processes-cron)
- [Directory Structure](#directory-structure)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Screenshots](#screenshots)
- [License](#license)

---

## Overview

Project CRM is built for organizations that need structured task delegation across multiple hierarchy levels — from **Admins** and **HR** to **Managers** and **Employees**. It enforces accountability through an automated strike system for missed deadlines while providing rich dashboards, email notifications, and full task audit trails.

---

## Features

<details>
<summary><strong>Task Management</strong></summary>

- Create, assign, reassign, start, complete, decline, and verify tasks
- Full task timeline / audit log — every action is timestamped
- Issue reporting — employees can raise blockers that are emailed to their manager
- Decline with categorized reasons
- Employee history view showing completed tasks and missed deadlines

</details>

<details>
<summary><strong>Automated Accountability</strong></summary>

- **Strike System** — cron job detects overdue tasks and increments employee strikes
- **Escalation Emails** — warning on strike 1 & 2; auto-deactivation on strike 3
- **Auto-Verification** — completed tasks are verified automatically if a manager misses the review deadline
- **Missed Deadline Records** — persistent log accessible by HR and Admin

</details>

<details>
<summary><strong>User Management</strong></summary>

- Role-Based Access Control (RBAC) via custom `AccessRule` component
- Account activation / deactivation by Admin or HR
- Self-service password reset via secure email tokens
- Configurable session timeout (system settings)

</details>

<details>
<summary><strong>Reporting & Export</strong></summary>

- PDF generation (mPDF) for quotes and receipts
- KPI dashboard cards: total tasks, overdue, active strikes, declined tasks
- Date range and per-employee filters on all grids

</details>

<details>
<summary><strong>Notifications</strong></summary>

- Assignment, completion, decline, and issue emails
- Strike warnings and deactivation notices
- All notifications sent via Symfony Mailer

</details>

<details>
<summary><strong>Security</strong></summary>

- Google reCAPTCHA support on login
- 2FA / OTP scaffolding
- Yii2 CSRF and request validation on all forms

</details>

---

## Tech Stack

| Layer              | Technology                                       |
| ------------------ | ------------------------------------------------ |
| Backend Framework  | Yii 2 Advanced App Template                      |
| PHP Version        | >= 8.0                                           |
| Frontend           | Bootstrap 4, Kartik Widgets, jQuery              |
| Database           | MySQL / MariaDB (PDO)                            |
| PDF Export         | mPDF (`kartik-v/yii2-mpdf`)                      |
| Spreadsheet Export | CSV + `mk-j/php_xlsxwriter`                      |
| Email              | Symfony Mailer + Yii2 Mailer                     |
| Cron / CLI         | Yii2 Console Commands                            |
| reCAPTCHA          | `himiklab/yii2-recaptcha-widget`                 |
| QR Codes           | `2amigos/qrcode-library` + `bacon/bacon-qr-code` |
| Maps               | `2amigos/yii2-google-maps-library`               |
| Signature Capture  | Wacom Signature SDK, Signature Pad               |

---

## User Roles & Permissions

| Role         | Value | Description                                                            |
| ------------ | ----- | ---------------------------------------------------------------------- |
| **Admin**    | `10`  | Full system access — manage all users, tasks, settings, and dashboards |
| **Manager**  | `20`  | Create and assign tasks; review, verify, or reject completed work      |
| **HR**       | `30`  | Org-wide dashboards; manage blocked users; reset strikes               |
| **Employee** | `40`  | Personal dashboard; start, complete, or decline tasks; report issues   |

---

## Task Workflow

```
[Admin / Manager / HR] Creates Task
            │
            ▼
       ┌─────────┐
       │ Pending │ ◄─── Employee can Decline (with reason)
       └────┬────┘
            │ Employee starts work
            ▼
      ┌────────────┐
      │ In Progress │ ◄─── Employee can Report Issues
      └──────┬─────┘
             │ Employee marks done
             ▼
      ┌────────────┐
      │  Completed  │ ──► Manager reviews
      └────────────┘      ├─ Approve ──► Verified ✓
                          └─ Reject  ──► In Progress (with feedback)
```

### Task Statuses

| Status        | Description                                         |
| ------------- | --------------------------------------------------- |
| `Pending`     | Newly created, awaiting employee action             |
| `In Progress` | Employee has started work                           |
| `Completed`   | Submitted for manager review                        |
| `Verified`    | Manager approved and closed                         |
| `Declined`    | Employee declined with a categorized reason         |
| `Overdue`     | Deadline passed without completion — strike applied |

---

## Automated Processes (Cron)

The `StrikeController` console command is designed to run daily via cron.

```bash
# Run every day at 18:05
5 18 * * * /usr/bin/php /path/to/ProjectCrm/yii strike/check-overdue >> /var/log/Project-cron.log 2>&1
```

### What the job does

1. **Overdue Detection** — finds tasks past `due_date` that are not `Completed`, `Verified`, or `Declined`
2. **Strike Assignment** — records the missed deadline and increments the employee's strike count
3. **Escalation**
   - Strike 1 → warning email
   - Strike 2 → final warning email
   - Strike 3+ → account deactivated (`status = 20`) + deactivation email
4. **Auto-Verification** — moves stale `Completed` tasks to `Verified` if the manager hasn't reviewed by the deadline
5. **Timeline Logging** — all automated actions are recorded in `task_timeline`

---

## Directory Structure

```
├── common/
│   ├── components/       # Shared components (AccessRule, etc.)
│   ├── config/           # Shared configuration
│   ├── mail/             # Email view templates
│   └── models/           # Shared models (User, LoginForm)
│
├── frontend/
│   ├── controllers/      # Admin, Manager, HR, User, Task, Export, Site, etc.
│   ├── models/           # Task, UserInfo, Mails, DeclineReason, etc.
│   ├── views/            # Role-based view folders
│   ├── widgets/          # Custom widgets
│   └── web/              # Entry script (index.php)
│
├── backend/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── web/              # Entry script (index.php)
│
├── console/
│   ├── controllers/      # StrikeController (cron jobs)
│   ├── migrations/       # Database migrations
│   └── models/
│
└── environments/         # Dev / prod environment configs
```

---

## Requirements

- PHP >= 8.0 with PDO (PDO_MySQL)
- MySQL or MariaDB
- Composer
- Apache or Nginx with `mod_rewrite` / equivalent
- Cron access (for automated strike checks)
- SMTP credentials or a mail server

---

## Installation

### 1. Clone the repository

```bash
git clone git@github.com:MuziB-hub/ProjectCrm.git
cd ProjectCrm
```

### 2. Install dependencies

```bash
composer install
```

### 3. Initialise the application

```bash
php init          # Linux / macOS
init.bat          # Windows
```

Select `Development` or `Production` as appropriate.

### 4. Configure the database

Create a new database, then add your connection details to `common/config/main-local.php`:

```php
'db' => [
    'class'    => 'yii\db\Connection',
    'dsn'      => 'mysql:host=localhost;dbname=Project_crm',
    'username' => 'root',
    'password' => 'your_password',
    'charset'  => 'utf8mb4',
],
```

### 5. Run migrations

```bash
php yii migrate
```

Creates all required tables: `user`, `user_info`, `task`, `task_timeline`, `missed_deadlines`, `decline_reason`, `sys_settings`, and more.

### 6. Configure web server document roots

| App      | Document Root   | Example URL              |
| -------- | --------------- | ------------------------ |
| Frontend | `frontend/web/` | `http://frontend.local/` |
| Backend  | `backend/web/`  | `http://backend.local/`  |

### 7. Set directory permissions

```bash
chmod -R 775 frontend/runtime frontend/web/assets
chmod -R 775 backend/runtime  backend/web/assets
chmod -R 775 console/runtime
```

> **Note:** Avoid `777` in production. Use `775` and ensure the web server user owns the directories.

---

## Configuration

### System Settings

Configurable by an Admin via the System Settings page:

| Setting         | Description                      | Default |
| --------------- | -------------------------------- | ------- |
| `system_name`   | Application display name         | —       |
| `system_email`  | Default sender email address     | —       |
| `inactive_time` | Session timeout (minutes)        | `60`    |
| `max_strikes`   | Strikes before auto-deactivation | `3`     |

### Email (Mailer)

Update your environment config to enable notifications:

```php
'mailer' => [
    'class'    => 'yii\symfonymailer\Mailer',
    'viewPath' => '@common/mail',
    'transport' => [
        'scheme'   => 'smtps',
        'host'     => 'smtp.example.com',
        'username' => 'user@example.com',
        'password' => 'your_password',
        'port'     => 465,
    ],
],
```

### Cron Job

```bash
# /etc/cron.d/Project-crm
5 18 * * * www-data /usr/bin/php /path/to/ProjectCrm/yii strike/check-overdue >> /var/log/Project-cron.log 2>&1
```

---

## Usage

### First login

1. Navigate to the frontend URL.
2. Create the initial admin user via console or seed data.
3. Use the **Admin Dashboard** to create Managers, HR staff, and Employees.
4. Managers or HR can begin creating and assigning tasks.

### Typical daily flow

```
Manager creates task → Employee is notified by email
                     → Employee starts and completes task
                     → Manager reviews: Verify or send back for revision
                     → Missed deadline? Cron records a strike automatically
```

---

## Screenshots

> Coming soon — will include:
>
> - Admin dashboard with KPI cards
> - Task creation and assignment form
> - Employee task list and workflow actions
> - Task detail view with timeline
> - HR blocked-users management
> - Manager review panel

---

## License

Built on the [Yii 2 Framework](https://www.yiiframework.com/), released under the [BSD-3-Clause License](LICENSE.md).

---

## Support

- [Yii Framework Forum](https://www.yiiframework.com/forum/)
- [Yii GitHub Issues](https://github.com/yiisoft/yii2/issues)
- Project-specific issues: contact the repository maintainer via GitHub
