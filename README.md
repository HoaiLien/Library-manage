# Library Management System

A web-based library management system for managing books, member accounts, borrow requests, borrow slips, returns, and library statistics.

The project is built with **PHP 8 MVC**, **MySQL/MariaDB**, vanilla JavaScript, HTML, and CSS. It uses no Composer dependencies.

## Table of Contents

- [Actors and Roles](#actors-and-roles)
- [Functional Requirements](#functional-requirements)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Running the Application](#running-the-application)
- [Project Structure](#project-structure)
- [Database](#database)
- [Key Business Rules](#key-business-rules)
- [License](#license)

## Actors and Roles

| Role | Scope |
|---|---|
| **Staff (Admin)** | Manages books, members, borrow requests, borrow slips, returns, and the dashboard |
| **Member** | Registers and logs in, searches books, sends borrow requests, and views personal loans and history |

The system uses role-based access control:

- Staff-only pages cannot be opened by Members.
- Unauthenticated users are redirected to the login page.
- Members can access only their own account, requests, loans, and borrowing history.
- Staff accounts are provided in advance. Staff do not register accounts or change the shared staff password.

## Functional Requirements

### Sprint 1 - Authentication and Inventory

| ID | Module | Function | Actor | Priority | Requirements summary |
|---|---|---|---|---|---|
| FR-01 | User & Account Management | Register | Member | Must | Member registration form; required full name, email and password; email format and uniqueness checks; minimum 8-character password; password confirmation; automatic Member role and member code. |
| FR-02 | User & Account Management | Login | Staff, Member | Must | Login with email/username and password; role-based landing page; generic error for incorrect credentials; password show/hide; register link for members. |
| FR-03 | User & Account Management | Logout | Staff, Member | Must | Persistent logout button; redirect to login; prevent browser Back from reopening protected pages after logout. |
| FR-04 | User & Account Management | Role-Based Access | Staff | Must | Separate Staff and Member menus; permission checks on protected pages; only Staff may manage important library data. |
| FR-05 | User & Account Management | Change Password | Member | Should | Enter current password, new password and confirmation; verify password rules and ownership. |
| FR-06 | Book & Inventory Management | Add New Book | Staff | Must | Add title, author, book number, category, publisher, publication year and quantity; required-field and duplicate book-number validation; default `Available` status. |
| FR-07 | Book & Inventory Management | Edit Book Information | Staff | Must | Pre-fill current book data, validate changes, and prevent changing Borrowed status directly. |
| FR-08 | Book & Inventory Management | Delete Book | Staff | Should | Require confirmation and Lost/Damaged reason; refuse deletion of currently borrowed books; hide deleted books while retaining borrowing history. |
| FR-09 | Book & Inventory Management | View Book List (Admin) | Staff | Must | Paginated inventory table with code, title, author, category, status and available copies; title/book-number search; Edit, Delete and Add actions. |
| FR-10 | Member Management | View & Search Member List | Staff | Must | Paginated member list with code, full name, email and phone; search by name, code or email. |

### Sprint 2 - Requests and Catalog

| ID | Module | Function | Actor | Priority | Requirements summary |
|---|---|---|---|---|---|
| FR-11 | Borrowing & Return Management | Send Borrow Request | Member | Must | Available catalog items have a Borrow button; confirmation before request; reserve the book; limit waiting requests; allow waiting request cancellation and release the reservation. |
| FR-12 | Borrowing & Return Management | View & Handle Borrow Requests | Staff | Must | Red count of unhandled requests; paginated and filterable request table; newest first; Create Borrow Slip or Reject; rejected requests become available again. |
| FR-16 | Book Catalog & Search | View Book Catalog | Member | Must | Responsive catalog showing title, author, category and Available/Reserved/Borrowed status; pagination; exclude deleted books. |
| FR-17 | Book Catalog & Search | Search Books | Member | Must | Search title, author or book number; support partial, case-insensitive keywords and category/status filters; show a no-result message. |

### Sprint 3 - Borrowing, Returns and Personal Portal

| ID | Module | Function | Actor | Priority | Requirements summary |
|---|---|---|---|---|---|
| FR-13 | Borrowing & Return Management | Create Borrow Slip | Staff | Must | Pre-fill member and book information; default 14-day borrowing period; verify the exact reservation; enforce the member borrowing limit; mark slip and book as Borrowed; provide a printable slip. |
| FR-14 | Borrowing & Return Management | Record Book Return | Staff | Must | Save return date automatically, make the book Available immediately, and prevent duplicate returns. |
| FR-15 | Borrowing & Return Management | View Active Borrowings | Staff | Must | Paginated active-loan table with title, member, borrow date and due date; search and due-date sorting; Return Book action. |
| FR-18 | Member Portal & Borrowing History | View Current Loans & Due Dates | Member | Must | Display only the logged-in member's loans, due dates and remaining days; highlight overdue loans; show personal borrow-request statuses and cancellation action. |
| FR-19 | Member Portal & Borrowing History | View Personal Borrowing History | Member | Should | Paginated, newest-first history containing title, borrow date and return date; restricted to the logged-in member. |

### Sprint 4 - Statistics

| ID | Module | Function | Actor | Priority | Requirements summary |
|---|---|---|---|---|---|
| FR-20 | Dashboard & Statistics | Library Overview Dashboard | Staff | Must | Display real-time boxes for total books, borrowed books, available books and total members; Staff-only access. |

## System Requirements

- PHP 8.0 or later
- MySQL or MariaDB
- A PHP-compatible web server:
  - PHP built-in server for development
  - Apache or Nginx for deployment
- A modern web browser

No Composer installation or third-party PHP package is required.

## Installation

### 1. Clone the source

```bash
git clone https://github.com/hovanquan265/Library-management.git
cd Library-management
```

### 2. Create the database

```bash
mysql -u root -p < database/library.sql
```

The SQL script creates the `library_management` database and its tables.

### 3. Configure database access

Copy `.env.example` to `.env`, then update the database and application values.

| Variable | Description | Default |
|---|---|---|
| `APP_URL` | Application base URL | `http://localhost` |
| `APP_SUBDIRECTORY` | Deployment subdirectory, if used | Empty |
| `ASSET_URL` | Public assets URL | `http://localhost/public` |
| `DB_HOST` | Database host | `localhost` |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `library_management` |
| `DB_USERNAME` | Database username | `root` |
| `DB_PASSWORD` | Database password | Empty |

## Running the Application

From the project root:

```bash
php -S localhost:8080 -t public
```

Open `http://localhost:8080` in a browser.

For Apache deployment, document root should point to `public/` and the application routes should be accessible to `public/index.php`.

## Project Structure

```text
Library-management/
├── app/
│   ├── Core/
│   ├── Controllers/
│   ├── Models/
│   └── Views/
├── config/
│   └── database.php
├── database/
│   └── library.sql
├── public/
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── index.php
├── routes/
│   └── web.php
├── .env.example
├── LICENCE
└── README.md
```

## Database

The database schema includes:

- `users` - staff/member login accounts
- `readers` - member profiles and member codes
- `books` - inventory, categories and availability
- `borrow_records` - borrowing transactions
- `borrow_items` - individual borrowed books and return records
- `fines` - overdue fine and payment information

Foreign keys keep borrow records, borrow items, books, readers and fine records linked.

## Key Business Rules

- A public registration always creates a Member account. Staff accounts are provisioned beforehand.
- A Member cannot register, edit or delete books, view member management screens, handle requests, create borrow slips, record returns, or open the staff dashboard.
- A waiting borrow request reserves the exact book for the exact member.
- A borrow slip can be created only while that reservation is valid.
- A confirmed return immediately updates the book status to `Available`.
- A borrowed book cannot be deleted.
- Deleted books remain excluded from the member catalog, while historical borrowing records remain intact.
- Borrow limits and waiting-request limits should be enforced, with example limits of 5 records for each member.
- Returned borrow records cannot be returned again.
- Due dates default to 14 days after the borrow date.

## License

This project is licensed under the [MIT License](LICENCE).
