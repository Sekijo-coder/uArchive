# uArchive: CCSS Thesis Archiving System

Thesis archive for the College of Computer Studies and Systems (CCSS), University of the East. Only CCSS theses are archived.

## Stack
- Laravel 13, Livewire starter kit (Flux UI), Tailwind CSS, Alpine.js
- MySQL 8 (local service MySQL80), PHP 8.4
- Local dev: Windows, Laravel Herd (site: http://uarchive.test), `npm run dev` for Vite
- Repo: GitHub (private), CI via GitHub Actions on PHP 8.4

## Conventions
- Server-side rendering with Livewire components; avoid adding JS frameworks
- Eloquent ORM only, no raw SQL unless needed for FULLTEXT search
- Validate with Form Requests or Livewire validation rules
- Use PHP enums for fixed values (roles, thesis status)
- Thesis PDFs are stored on the private disk (storage/app/private) and only served through a controller that checks authorization. Never store them in public/.

## Business rules
- Roles: admin, faculty, student
- Students submit theses; status starts as `pending`
- Admins approve or reject (rejection requires remarks)
- Guests can see title, authors, adviser, program, year and abstract of approved theses only
- Logged-in CCSS users can view the full PDF of approved theses
- Pending and rejected theses are visible only to the submitter and admins

## Commands
- Run migrations: `php artisan migrate`
- Tests: `php artisan test`
- Do not run `migrate:fresh`, `db:wipe` or `git push` without asking first