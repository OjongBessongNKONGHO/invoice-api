# Invoice REST API

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green?style=flat)

> A financial data API built from scratch in PHP 8.2 — no frameworks, no shortcuts.

---

## What This Project Does

This API manages invoices and computes financial metrics on demand.
It was built to demonstrate backend engineering fundamentals:
custom HTTP routing, middleware authentication, database abstraction with PDO,
and business logic applied to financial data.

A recruiter or engineer reading this repository should be able to understand
the architecture, run the project locally, and trace every request
from the HTTP layer down to the database in under 10 minutes.

---

## How a Request Flows Through the System

```
HTTP Request
     ↓
.htaccess → rewrites all URLs to index.php
     ↓
Request.php → parses method, path, headers, body, query params
     ↓
AuthMiddleware.php → validates Bearer token against database
     ↓
Router.php → matches method + URI to a controller method
     ↓
InvoiceController.php → applies business logic
     ↓
Invoice.php (Model) → runs SQL via PDO
     ↓
Response.php → returns JSON with HTTP status code
```

---

## Architecture

This project follows a lightweight MVC-inspired structure.
Every layer has a single responsibility.

| File | Role |
|------|------|
| `index.php` | Entry point — loads dependencies and registers routes |
| `core/Request.php` | Parses the incoming HTTP request |
| `core/Response.php` | Standardises all JSON output |
| `core/Router.php` | Matches URI patterns to controller methods |
| `core/Model.php` | Base class with reusable CRUD operations |
| `core/MiddlewareBasic.php` | Abstract contract for middleware |
| `middleware/AuthMiddleware.php` | Bearer token authentication |
| `models/Invoice.php` | Invoice queries and financial calculations |
| `controllers/InvoiceController.php` | Handles all route logic |
| `config/database.php` | PDO connection — not committed to Git |

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Language | PHP 8.2 |
| Database | MySQL 8 |
| DB Interface | PDO with prepared statements |
| Server | Apache / WAMP |
| Authentication | Bearer Token |
| Data Format | JSON |

---

## Data Model

```sql
CREATE TABLE invoices (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100)   NOT NULL,
  amount        DECIMAL(10,2)  NOT NULL,
  tax_rate      DECIMAL(5,2)   DEFAULT 20.00,
  discount_rate DECIMAL(5,2)   DEFAULT 0.00,
  status        VARCHAR(50)    DEFAULT 'draft',
  token         VARCHAR(255)   NOT NULL,
  created_at    TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);
```

Allowed statuses: `draft` · `sent` · `paid` · `cancelled`

---

## Financial Computation

Totals are computed on demand via `GET /invoices/{id}/total`.
No pre-computed values are stored in the database.

```
tax_amount      = amount × tax_rate / 100
discount_amount = amount × discount_rate / 100
total           = amount + tax_amount − discount_amount
```

**Example** — amount: 100, tax: 20%, discount: 10%:

```json
{
  "amount": 100,
  "tax_rate": 20,
  "tax_amount": 20,
  "discount_rate": 10,
  "discount_amount": 10,
  "total": 110
}
```

---

## API Reference

### Public Routes — no authentication required

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/ping` | Health check — returns `pong` |
| POST | `/invoices` | Create a new invoice |

### Protected Routes — Bearer token required

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/invoices` | Get all invoices |
| GET | `/invoices?status=paid` | Filter invoices by status |
| GET | `/invoices/{id}` | Get one invoice by ID |
| PUT | `/invoices/{id}` | Update status, tax rate, or discount |
| DELETE | `/invoices/{id}` | Delete an invoice |
| GET | `/invoices/{id}/total` | Compute tax, discount and total |
| GET | `/stats` | Aggregate statistics across all invoices |

---

## Authentication

A Bearer token is assigned at invoice creation.
Every protected request must include it in the `Authorization` header:

```
Authorization: Bearer alice-token
```

The `AuthMiddleware` validates the token against the database on every request.
Missing or invalid tokens return `401 Unauthorized`.

---

## Aggregate Statistics

`GET /stats` loops through all invoices, applies `calculateTotal()` to each,
and returns the aggregated result:

```json
{
  "invoice_count": 5,
  "total_amount": 800,
  "total_tax": 160,
  "total_discount": 50,
  "grand_total": 910
}
```

---

## Local Setup

**1. Clone the repository**
```bash
git clone https://github.com/OjongBessongNKONGHO/invoice-api.git
cd invoice-api
```

**2. Create the database**

Run `database.sql` in phpMyAdmin or via CLI:
```bash
mysql -u root -p < database.sql
```

**3. Configure the database connection**

Copy the example config and update your credentials:
```bash
cp config/database.example.php config/database.php
```

**4. Start WAMP and visit:**
```
http://localhost/invoice-api/ping
```

Expected:
```json
{"message": "pong"}
```

---

## Example Requests

**Create an invoice:**
```json
POST /invoices

{
  "customer_name": "Alice",
  "amount": 100,
  "tax_rate": 20,
  "discount_rate": 10,
  "token": "alice-token"
}
```

**Update an invoice:**
```json
PUT /invoices/1
Authorization: Bearer alice-token

{
  "status": "paid",
  "discount_rate": 15
}
```

**Get total:**
```json
GET /invoices/1/total
Authorization: Bearer alice-token
```

**Filter by status:**
```json
GET /invoices?status=paid
Authorization: Bearer alice-token
```

---

## Project Structure

```
invoice-api/
├── index.php                   # Entry point and router registration
├── database.sql                # Database and table creation script
├── .htaccess                   # Apache URL rewriting rules
├── config/
│   ├── database.php            # PDO connection (not committed)
│   └── database.example.php   # Safe config template
├── core/
│   ├── Request.php             # HTTP request abstraction
│   ├── Response.php            # JSON response helper
│   ├── Router.php              # URI pattern matching engine
│   ├── Model.php               # Base model with generic CRUD
│   └── MiddlewareBasic.php     # Abstract middleware contract
├── middleware/
│   └── AuthMiddleware.php      # Bearer token validation
├── models/
│   └── Invoice.php             # Invoice model and business logic
└── controllers/
    └── InvoiceController.php   # Route handlers
```

---

## Author

**Ojong Bessong NKONGHO**
BSc Computer Science and Engineering
Data ScienceTech Institute — Paris Campus

[GitHub](https://github.com/OjongBessongNKONGHO) · [LinkedIn](https://www.linkedin.com/in/nkongho-ojong)