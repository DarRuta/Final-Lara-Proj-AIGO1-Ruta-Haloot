# School Org Events Information System

Final Project: Laravel Information Management System (IT 110)

**Section:** <your section>
**System:** School Org Events (Members, Events, Attendance)

## Group Members and Modules

| Member | Name | Module | Branch |
|---|---|---|---|
| 1 (Group Leader) | <Full name> | Authentication, Roles, Dashboard, Integration | `dev-member1-Ruta` |
| 2 | <Full name> | Main Records: Org Members | `dev-member2-<haloot>` |
| 3 | <Full name> | Transactions: Event Attendance | `dev-member3-<Ruta2>` |

## Entity Relationship Diagram

![ERD](docs/erd.png)

One Member has many Attendance records. Each Attendance belongs to one Member.

## Setup Steps

Requirements: PHP, Composer, Node.js, and PostgreSQL with the `pdo_pgsql` extension enabled.

1. Create an empty PostgreSQL database named `final_lara_proj`.
2. Run:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

3. Open `.env` and set your PostgreSQL password in `DB_PASSWORD`.
4. Run:

```bash
php artisan migrate --seed
npm install
npm run dev
```

5. In a second terminal, run `php artisan serve` and open http://127.0.0.1:8000

## Default Login Accounts

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | password |
| Staff | staff@example.com | password |

Only the Admin can delete records.

## Screenshots

### Login and Dashboard (Member 1)
![Dashboard](docs/screenshots/dashboard.png)

### Members (Member 2)
![Members](docs/screenshots/members.png)

### Attendance (Member 3)
![Attendance](docs/screenshots/attendance.png)