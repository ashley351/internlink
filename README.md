<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## InternLink application

The home page and role dashboards are now tailored to an internship placement platform. Run the new database migration with `php artisan migrate` to add account roles, course and university fields. Run the automated checks with `php artisan test`.

### Roles and access

- **Student** — self-registers; views course-oriented internship recommendations, application and placement status, supervisor details and profile checklist.
- **University supervisor** — reviews assigned-student logbooks and coordinates supervision visits and communication.
- **Organisation representative** — manages its internship capacity and applicants and views recruitment statistics.
- **Administrator** — oversees accounts, partner verification, listings and platform-wide activity.

Students, lecturers and organisations can register through the public form. Lecturer and organisation accounts remain pending until an administrator reviews them; server-side middleware prevents pending or rejected accounts from using protected pages. Administrator accounts cannot be registered publicly. Create the first administrator from a trusted deployment or local terminal with `php artisan app:create-administrator`; the command prompts for a name, email and password, requires a 12-character minimum password, and can run only while no administrator exists.

The initial rollout is Kampala-only. Student registration accepts only the university names configured in `config/internlink.php`, and the landing page and sample internship dashboards are scoped to Kampala.

### Local demo setup

Run `php artisan migrate --seed` to create the workflow tables and sample Kampala data for local development only. The seeded student, lecturer and organisation accounts use development-only credentials documented in the seeder; do not run the demo seeder in production. Seeded lecturer and organisation accounts are Pending. No administrator is seeded. Create one with `php artisan app:create-administrator`, then approve the seeded accounts from the administrator workspace.

To test approvals locally, create the initial administrator, register an organisation or lecturer, approve or reject the request in the administrator workspace, then sign in again using the original registration credentials. Approved organisations can edit their organisation profile and manage their own internship opportunities; lecturers land on the university support page and can continue supporting assigned students.

### Current implementation boundary

The account approval and organisation profile fields are added by a forward-only data-preserving migration. Existing approved accounts retain access; existing unapproved lecturer and organisation accounts migrate to Pending and need administrator review. Set `INTERNLINK_COORDINATOR_EMAIL` in the deployment environment to show a configured university coordinator contact on the lecturer support page.

### Latest changes

- Light / dark theme toggle in the top navigation (remembers the choice in the browser).
- Admin dashboard: new **Platform report**, merged pending registrations table, and **Save / Reject / Delete** on listings (Approve / Reject / Delete on registrations).
- CRUD additions: admins create, edit and delete accounts, delete listings, remove supervisor assignments and delete unused institutions; organisations delete listings with no applications; students withdraw applications, delete unapproved logbook entries and cancel pending visit requests.
- Year of study is limited to 1–4 (form and server validation).
- Form posts are now relative URLs and proxy headers are trusted, which prevents the browser's "information you're about to submit is not secure – Send anyway" warning.
- Removed unused files (Campus Service Portal `.html` pages, stub dashboards, default welcome page, stale compiled views).
