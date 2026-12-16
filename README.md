# Library Management System

A library management system that helps libraries digitize book, reader, borrowing, return, and fine-handling operations. The project is built with PHP using the MVC pattern, MySQL, and no Composer dependencies.

## Table of Contents

- [Key Features](#key-features)
- [Role Permissions](#role-permissions)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Business Workflows](#business-workflows)
- [Function Map](#function-map)
- [Future Improvements](#future-improvements)
- [Contributing](#contributing)
- [License](#license)

## Key Features

### Authentication and Authorization

- Log in with an email address or username and password.
- Log out and securely end the active session.
- Assign permissions according to the Admin and User roles.

### Book Management

- Add, update, search, and delete books.
- Validate required fields, duplicate book IDs, and non-negative quantities.
- Display remaining quantity, book status, and shelf location.
- Search without case sensitivity and support Vietnamese keywords without diacritics.
- Prevent deleting or reducing stock below the number of books currently on loan.

### Reader Management

- Add and update reader information.
- Validate duplicate reader IDs, email addresses, and phone number formats.
- Search readers by ID, full name, phone number, or email.
- Display the reader account status.

### Borrowing Management

- Select a reader and check the account status before creating a borrow record.
- Search and select books while checking stock availability and borrowing limits.
- Automatically generate the borrow record ID, borrow date, and due date.
- Track records as borrowed, returned, or overdue.

### Return and Fine Management

- Search borrow records by record ID or reader ID.
- Record the actual return date of each book.
- Update return status and the quantity of books available for loan.
- Detect overdue books and calculate fines using the rate configured by the Admin.
- Record fine payments, outstanding balances, payment dates, and processing staff.
- View overdue books with the related reader and borrowing information.

## Role Permissions

| Role | Access |
|---|---|
| **Admin** | Manage accounts and permissions, books, readers, borrow and return records, and fine rates |
| **User** | Log in, search books, view their own borrowing records and statuses, and view overdue information |

## System Requirements

- PHP 8.0 or later
- MySQL or MariaDB
- A PHP-compatible web server:
  - PHP Built-in Server for development
  - Apache with `mod_rewrite` for deployment
- A modern web browser

## Installation

### 1. Download the source code

```bash
git clone https://github.com/hovanquan265/Library-management.git
cd Library-management
```

Alternatively, download the ZIP archive and extract it to your preferred directory.

### 2. Create the database

Create or import the database using `database/library.sql`. To use custom database credentials or URLs, copy `.env.example` to `.env` and update the environment values.

```bash
mysql -u root -p < database/library.sql
```

The database configuration is loaded by `config/database.php`.

### 3. Configure the environment

Copy `.env.example` to `.env` and update the values as needed.

| Variable | Description | Default |
|---|---|---|
| `DB_HOST` | Database host | `localhost` |
| `DB_DATABASE` | Database name | `library_management` |
| `DB_USERNAME` | Database username | `root` |
| `DB_PASSWORD` | Database password | Empty |
| `APP_URL` | Application base URL | Empty |
| `ASSET_URL` | Public assets base path | `/public` |

### 4. Start the application

For a development environment:

```bash
php -S localhost:8080 -t public
```

Then open `http://localhost:8080` in a browser.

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
├── public/
│   ├── index.php
│   └── assets/
├── routes/
│   └── web.php
├── database/
│   └── library.sql
├── docs/
│   ├── UseCase.png
│   ├── ERD.png
│   ├── Wireframes/
│   └── Report/
├── tests/
├── .env.example
├── .gitignore
└── README.md
```

## Business Workflows

### Borrowing Books

1. The Admin logs in and searches for a reader.
2. The system checks the reader's account status.
3. The Admin searches for and selects books.
4. The system checks available stock and the reader's borrowing limit.
5. The system creates a borrow record and automatically sets the record ID, borrow date, and due date.

### Returning Books

1. The Admin searches for a borrow record by record ID or reader ID.
2. The Admin records the actual return date for each book.
3. The system updates the borrow status and available stock.
4. If the return is late, the system calculates the fine using the configured fine rate.
5. The Admin records the fine payment and outstanding balance.

## Function Map

| ID | Module | Function | Actors | Priority |
|---|---|---|---|---|
| F-01 | Authentication | Login | Admin, User | MUST |
| F-02 | Authentication | Logout | Admin, User | MUST |
| F-03 | Authentication | Role and Permission Management | Admin | MUST |
| F-04 | Book Management | Add Book | Admin | MUST |
| F-05 | Book Management | Update Book | Admin | MUST |
| F-06 | Book Management | Search Book | Admin, User | MUST |
| F-07 | Reader Management | Add Reader | Admin | MUST |
| F-08 | Reader Management | Update Reader | Admin | MUST |
| F-09 | Reader Management | Search Reader | Admin | MUST |
| F-10 | Borrow Management | Select Reader for Borrowing | Admin | MUST |
| F-11 | Borrow Management | Select Books for Borrowing | Admin | MUST |
| F-12 | Borrow Management | Create Borrow Record | Admin | MUST |
| F-13 | Borrow Management | View Borrow Records | Admin, User | MUST |
| F-14 | Borrow Management | Track Borrow Status | Admin, User | MUST |
| F-15 | Return and Fine Management | Search Borrow Record for Return | Admin | MUST |
| F-16 | Return and Fine Management | Record Book Return | Admin | MUST |
| F-17 | Return and Fine Management | Calculate Fine | Admin | MUST |
| F-18 | Return and Fine Management | Record Fine Payment | Admin | MUST |
| F-19 | Book Management | Delete Book | Admin | SHOULD |
| F-20 | Borrow Management | Search and Filter Borrow Records | Admin, User | COULD |
| F-21 | Return and Fine Management | View Overdue Books | Admin, User | SHOULD |
| F-22 | Return and Fine Management | Set Fine Rate | Admin | COULD |

## Future Improvements

- Complete the interface and business forms for every module.
- Add consistent validation and error notifications.
- Add pagination for book, reader, and borrow-record results.
- Add Vietnamese diacritic-insensitive search and borrow-record status filters.
- Add automated tests for borrowing, returning, and fine calculation workflows.

## Contributing

For major changes, open an issue before creating a pull request to discuss the proposed change. Pull requests should describe the purpose of the change, testing steps, and any impact on data or the interface.

## License

This project is licensed under the [MIT License](LICENCE).
