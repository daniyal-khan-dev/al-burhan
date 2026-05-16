# Al Burhan Healthcare

A complete healthcare website built with **Laravel 12**, featuring a polished
public-facing site for patients and a full admin dashboard for managing the
clinic's day-to-day operations.

The public site lets visitors browse doctors and services, read patient
testimonials, view FAQs, and book appointments online. The admin dashboard
gives staff full control over the content and data behind the site:
appointments, doctors, services, FAQs, testimonials, contact messages, and
visitor analytics.

---

## Features

### Public Site

- Modern landing page with hero, services, doctors, testimonials, FAQs and
  contact sections
- Online appointment booking form (patient picks a doctor and a slot)
- Doctors carousel and testimonials carousel (auto-play, pause-on-hover,
  responsive 1 / 2 / 3 columns, infinite loop)
- Scroll-spy navigation with smooth scroll between sections
- Floating WhatsApp & "back to top" buttons
- Toast notifications for form submissions
- Visitor tracking middleware logs every page visit for analytics

### Admin Dashboard

- Secure login with `admin` guard and role-based middleware
- Dashboard with summary cards and visitor analytics
- Manage **Doctors** (create / edit / delete / toggle status)
- Manage **Services** offered by the clinic
- Manage **Testimonials** shown on the homepage
- Manage **FAQs**
- Manage **Appointments** — view incoming bookings, assign doctors, set
  scheduled time, change status (pending / confirmed / completed /
  cancelled)
- Manage **Contact Messages** sent through the site
- **Audit log** (`log_histroys`) records every admin action
- **Visitor logs** with per-page tracking
- "Prevent back history" middleware so logged-out admins can't navigate back
  into protected pages via the browser cache

---

## Tech Stack

| Layer | Tech |
| --- | --- |
| Backend | PHP 8.2, Laravel 12 |
| Frontend | Blade templates, Bootstrap 5, custom CSS, vanilla JS, jQuery, Font Awesome (CDN) |
| Database | MySQL (production) |
| Auth | Laravel session auth with custom `admin` guard |
| Sessions / Cache / Queue | File driver (zero external dependencies) |

---

## Project Structure

```
al-burhan/
├── app/
│    ├── Http/
│    │   ├── Controllers/
│    │   │   ├── Admin/        # Dashboard, doctors, services, appointments...
│    │   │   ├── User/         # Public homepage, booking, contact
│    │   │   └── Auth/         # Login / logout
│    │   └── Middleware/       # IsAdmin, TrackVisitor, PreventBackHistory, ...
│    ├── Mail/                 # Mail sent on Apointment Confirmation ...
│    └── Models/               # Admin, Doctor, Service, Appointment, ...
│
├── database/
│    └── migrations/           # All table schemas
├── public/assets/
│          ├── user/{css,js,img}     # Public site assets
│          └── admin/{css,js,img}    # Admin dashboard assets
├── resources/views/
│             ├── user/       # Public site Blade templates
│             ├── admin/      # Admin dashboard Blade templates
│             ├── auth/       # Login screens
│             └── emails/     # Notification emails
└── routes/web.php            # Public + /admin/* routes
```

---

## Getting Started

### 1. Clone & install dependencies

```bash
git clone https://github.com/daniyal-khan-dev/al-burhan.git
cd al-burhan

composer install
```

### 2. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Then edit `.env` to point to your database. Two options:

**MySQL (recommended for production):**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=al_burhan_healthcare
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Run the dev server

```bash
php artisan serve 
```

Open http://localhost:8000 in your browser.

---

## 👨‍💻 Author

**M. Daniyal**
- GitHub: https://github.com/daniyal-khan-dev
- LinkedIn: www.linkedin.com/in/m-daniyal-khan
- Email: daniyalkhan0445@gmail.com

## 📞 Support

If you have any questions or need help, please:
- Open an issue on GitHub
- Contact via email
- Connect on LinkedIn

<div align="center">
  <h3>🌟 If you found this project helpful, please give it a star! 🌟</h3>
  
  [![Live Demo](https://img.shields.io/badge/View%20Live%20Al%20Burhan%20Healthcare-red)](https://www.alburhanhealthcare.com/)
  
  <img src="public/assets/user/img/website-ss/al-burhan.png" alt="Al-Burhan Healthcare Website Preview" width="400px" style="border-radius: 10px; margin-top: 20px;">
</div>