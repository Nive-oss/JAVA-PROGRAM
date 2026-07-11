## TMJ Management System (Tailoring • Makeup • Jewellery)

This is a PHP + MySQL (XAMPP) web application with **User**, **Admin**, and **Staff** panels.

### Modules
- **User module**
  - Register/Login
  - Browse services (Tailoring/Makeup/Jewellery)
  - Add to cart
  - Book services
  - View booking history + invoice/print
  - Feedback
- **Admin module**
  - Dashboard
  - Manage users
  - Manage bookings (status + staff assignment)
  - Manage feedback
  - Manage services (including image paths/URLs)
  - Manage staff (create/disable/reset password)
- **Staff module (NEW)**
  - Staff login
  - View **assigned bookings**
  - Update status (Pending/Confirmed/Completed/Cancelled)
  - Request leave (Pending/Approved/Rejected)

### Database connection
- File: `config.php`
- Database: `tmj_management`
- Connection uses `mysqli` and runs **auto-migrations** on load (creates missing columns/tables).

### Staff database tables/columns (auto-created)
- Table: `staff`
  - `id, full_name, email, phone, department, password_hash, is_active, created_at`
- Table: `staff_leave_requests`
  - `id, staff_id, leave_type, start_date, end_date, reason, status, admin_note, created_at`
- Column: `bookings.staff_id` (nullable)
  - Used to assign a booking to a staff member

### Pages
- **User**
  - `login.php`, `register.php`, `dashboard.php`, `services.php`, `cart.php`, `booking.php`, `invoice.php`
- **Admin**
  - `admin_login.php`, `admin_dashboard.php`, `admin_users.php`, `admin_bookings.php`,
    `admin_feedback.php`, `admin_services.php`, `admin_staff.php`, `admin_staff_leaves.php`
- **Staff**
  - `staff_login.php`, `staff_dashboard.php`, `staff_logout.php`

### Image domain setup (Tailoring/Makeup/Jewellery)
You can load images either from:
- **Local**: `assets/images/...`
- **A domain/CDN** (recommended for production)

In `config.php` set:
- `$imageBaseUrl`

Example:
```php
$imageBaseUrl = "https://yourdomain.com/tmj-images";
```

Then you can store service image values as:
- **Absolute URL**: `https://.../photo.jpg`
- **Relative path**: `services/tailoring-01.svg`

Your UI will build the final URL using `tmj_image_url()`.

### UI libraries added
- jQuery (`code.jquery.com`)
- DataTables (`cdn.datatables.net`) for interactive tables (search/sort/pagination)
- AngularJS 1.x (loaded, optional for future enhancements)

Custom UI script:
- `assets/ui.js`
  - Activates DataTables on `.table`
  - Adds confirm prompts via `data-confirm`
  - Adds card search for `dashboard.php`

### Run locally (XAMPP)
- Put folder inside: `xampp/htdocs/...`
- Start **Apache** + **MySQL**
- Create database: `tmj_management`
- Open:
  - User: `index.php` (redirects to splash/login)
  - Admin: `admin_login.php`
  - Staff: `staff_login.php`

