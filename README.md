# Online Complaint and Grievance Redressal System

Professional Laravel 12 academic project for complaint submission, tracking, and administrative grievance resolution.

## Tech Stack

- Backend: Laravel 12
- Frontend: Blade, Bootstrap 5, JavaScript
- Database: MySQL

## Core Features

- Authentication (Login/Register)
- Role-based modules: Admin and User
- User complaint submission with optional attachment upload
- Complaint tracking with color-coded status badges (Pending, In Progress, Resolved)
- Admin complaint management with modal-based status/priority updates and remarks
- Status filtering, dashboard cards, complaint history, recent complaint tables
- Complaint details with timeline progress UI
- Reports page for status/category summaries

## Default Login Credentials

- Admin: admin@complaint.com / Admin@2026#Secure
- Admin (Kahan): shahkahan245@gmail.com / Admin@2026#Secure
- User: user@complaint.com / Admin@2026#Secure

## Run the Project

1. Install backend dependencies
	- composer install
2. Install frontend dependencies
	- npm install
3. Configure environment
	- copy .env.example .env
	- php artisan key:generate
	- set MySQL values in .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
4. Run migration and seed sample data
	- php artisan migrate --seed
5. Link storage for file attachments
	- php artisan storage:link
6. Build assets
	- npm run dev
7. Start server
	- php artisan serve

Open: http://127.0.0.1:8000

## Test Checklist

- Login as user and submit new complaint with/without attachment
- Verify complaint appears in My Complaints and detail timeline
- Login as admin and filter complaints by status
- Update complaint from modal (status, priority, remark)
- Confirm user can see updated status and remark
