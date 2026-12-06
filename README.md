# Automated Payment Reminder System

A web-based payment reminder application developed using **PHP, Laravel, MySQL, HTML, CSS and JavaScript**. The system helps administrators manage customers, invoices, payments and automated payment reminders.

## 1. Project Overview

The Automated Payment Reminder System helps businesses track outstanding invoices and remind customers about pending payments.

The application supports full and partial payments, automatically updates invoice payment statuses, and sends reminders according to configurable schedules.

## 2. Features

### Customer Management
- Add new customers.
- View customer details.
- Edit customer information.
- Delete customers.

### Invoice Management
- Create, view, update and delete invoices.
- Assign invoices to customers.
- Track invoice dates and due dates.
- Calculate outstanding amounts.
- Filter invoices by payment status.
- View upcoming due invoices.

### Payment Management
- Record full and partial payments.
- Maintain payment history.
- Automatically calculate paid and outstanding amounts.
- Update invoice payment status after each payment.
- Prevent payments exceeding the outstanding amount.

### Automated Payment Reminders
- Send reminders 3 days before the due date.
- Send reminders on the due date.
- Send reminders 3 days after the due date.
- Send reminders 7 days after the due date.
- Enable or disable individual reminder settings.
- Prevent duplicate reminders for the same invoice and reminder stage.
- Maintain reminder history, including failed attempts.

### Email Notifications
- Professional HTML email template.
- Includes customer and invoice information.
- Displays invoice amount, paid amount and outstanding amount.
- Provides payment instructions.
- Handles invalid email addresses and email delivery errors.
- SMTP integration using Mailtrap Sandbox for email testing.

### REST API
- Customer APIs.
- Invoice APIs.
- Payment APIs.
- JSON responses and validation errors.
- API testing using Postman.

## 3. Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel 13 | Web application framework |
| MySQL | Database |
| HTML | Page structure |
| CSS | Page styling |
| JavaScript | Frontend interactions |
| Laravel Eloquent ORM | Database operations |
| Laravel Mail | Email notifications |
| Laravel Scheduler | Automated reminders |
| Mailtrap Sandbox | SMTP email testing |
| Postman | REST API testing |
| VS Code | Development environment |
| MySQL Workbench | Database management |

## 4. Database Structure

The application uses the following main database tables:

1. **customers** – Stores customer information.
2. **invoices** – Stores invoice details and payment status.
3. **payments** – Stores full and partial payment records.
4. **reminder_settings** – Stores configurable reminder schedules.
5. **reminder_histories** – Stores reminder sending history and status.
6. **personal_access_tokens** – Stores Sanctum API tokens.

## 5. Invoice Payment Status

| Status | Description |
|---|---|
| Unpaid | No payment has been received |
| Partially Paid | A partial payment has been received |
| Paid | The invoice has been fully paid |
| Overdue | The due date has passed and an outstanding amount remains |

## 6. Installation and Setup

### Requirements

- PHP
- Composer
- MySQL Server
- Visual Studio Code or another code editor
- Postman (for API testing)

### Step 1: Clone or copy the project

Place the project in your preferred directory.

### Step 2: Install dependencies

Open a terminal in the project directory and run:

```bash
composer install
```

### Step 3: Configure environment

Copy `.env.example` to `.env`.

Update the database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payment_reminder
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

Change the username and password according to your MySQL configuration.

### Step 4: Create the database

Create a MySQL database named:

```sql
CREATE DATABASE payment_reminder;
```

### Step 5: Generate application key

```bash
php artisan key:generate
```

### Step 6: Run migrations

```bash
php artisan migrate

php artisan db:seed --class=ReminderSettingSeeder
```

This creates the required database tables.

### Step 7: Clear application cache

```bash
php artisan optimize:clear
```

### Step 8: Start the Laravel server

```bash
php artisan serve
```

Open the application in your browser:

`http://127.0.0.1:8000`

## 7. Email Configuration

The application uses Laravel Mail for sending payment reminder emails.

For development and testing, **Mailtrap Email Sandbox** is configured through SMTP.

Update the mail settings in your `.env` file using the SMTP credentials provided by your Mailtrap Sandbox account:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_SCHEME=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Replace the username and password with your own Mailtrap SMTP credentials. Do not share these credentials publicly.

After changing mail settings, run:

```bash
php artisan config:clear
```

### Email Testing

The SMTP integration was tested successfully using Laravel Mail and Mailtrap Sandbox.

A test email was sent from the Laravel application and successfully captured in the Mailtrap Sandbox inbox.

Mailtrap Sandbox allows developers to inspect test emails without delivering them to real recipients.

**Note:** Mailtrap Sandbox is intended for email testing. Actual delivery to customers requires a production email service such as Mailtrap Email Sending or another SMTP provider.

## 8. Automated Reminder Scheduler

The reminder process is available through the following Artisan command:

```bash
php artisan reminders:send
```

The scheduler is configured to execute the reminder process daily at 9:00 AM.

To view scheduled tasks:

```bash
php artisan schedule:list
```

For local continuous scheduler testing:

```bash
php artisan schedule:work
```

For production, configure the server scheduler to execute Laravel's `schedule:run` command every minute.

## 9. REST API Endpoints

Base URL:

```text
http://127.0.0.1:8000/api
```

### Customer APIs

| Method | Endpoint | Description |
|---|---|---|
| GET | /customers | Get all customers |
| POST | /customers | Create a customer |
| GET | /customers/{id} | Get a customer |
| PUT | /customers/{id} | Update a customer |
| DELETE | /customers/{id} | Delete a customer |

### Invoice APIs

| Method | Endpoint | Description |
|---|---|---|
| GET | /invoices | Get all invoices |
| POST | /invoices | Create an invoice |
| GET | /invoices/{id} | Get invoice details |
| PUT | /invoices/{id} | Update an invoice |
| DELETE | /invoices/{id} | Delete an invoice |

Invoice filtering is supported using the status query parameter.

Example:

```text
GET /api/invoices?status=Unpaid
GET /api/invoices?status=Paid
GET /api/invoices?status=Overdue
GET /api/invoices?status=Partially%20Paid
```

Pagination is also supported:

```text
GET /api/invoices?page=1
```

### Payment APIs

| Method | Endpoint | Description |
|---|---|---|
| GET | /payments | Get all payments |
| GET | /payments/{id} | Get payment details |
| POST | /invoices/{invoiceId}/payments | Record a payment |

Use Postman to test these endpoints.

## 10. Testing Scenarios

The following scenarios were tested during development:

- Upcoming due date reminder.
- Reminder on the invoice due date.
- Overdue invoice reminders.
- Partial payment calculation.
- Full payment calculation.
- Prevention of payments after an invoice is fully paid.
- Prevention of duplicate reminders.
- Exclusion of fully paid invoices from reminders.
- Invalid customer email handling.
- Email delivery failure handling.
- Customer and invoice CRUD operations.
- API validation and error responses.
- Laravel SMTP connection and test email capture using Mailtrap Sandbox.

**Note:** Mailtrap Sandbox confirms that test emails can be captured for inspection. It does not confirm delivery to real customer inboxes.

## 11. Screenshots

Project screenshots are available in the `screenshots` directory.

| Screenshot | Description |
|---|---|
| customer-management.png | Customer management page |
| invoice-management.png | Invoice management page |
| payment-details.png | Invoice payment details |
| reminder-management.png | Reminder settings and history |
| mailtrap-smtp-test.png | Successful SMTP test email captured in Mailtrap Sandbox |

## 12. Project Limitations

- Customers and invoices can be created through the application interface.
- Mailtrap Sandbox is used for testing rather than actual customer email delivery.
- Actual email delivery requires production SMTP configuration.
- No external payment gateway integration is included.
- No SMS or WhatsApp notifications are included.

## 13. Future Enhancements

- SMS and WhatsApp reminders.
- Payment gateway integration.
- Customer login portal.
- Downloadable invoice PDFs.
- Advanced reporting and analytics.

## 14. Author

**Project:** Automated Payment Reminder System  
**Framework:** Laravel 13  
**Database:** MySQL

---

**End of Project Documentation**