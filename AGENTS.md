# EduFlow

## Shape

- Server-rendered Laravel 13 app (PHP 8.3+), Breeze auth, Blade views, Tailwind CSS 3 via PostCSS, Alpine.js and SortableJS. No API routes or JS framework.
- Main routes live in `routes/web.php`; auth routes are in `routes/auth.php`. Features are dashboard, courses, notes, and workspaces/Kanban.
- Domain language is Indonesian. Keep existing field names such as `nama_mk`, `tenggat`, `ketua_id`, `penanggung_jawab_id`, `akses`, `lampiran`, `penerima_id`, and `dicabut_at`.
- `Task`/`Reminder` (models, migrations, controllers) are not routed or rendered. `NoteFile` and the `note_files` table are unused; note uploads use `NoteAttachment`/`note_attachments`. Do not extend the dead paths unless asked.
- Kanban columns are fixed in `KanbanCard::KOLOM`: `To Do`, `Doing`, `Done`.

## Commands

- Fresh setup: `composer setup` (install, `.env`, key, migrate, npm install, build). Local data is SQLite at `database/database.sqlite`.
- Run everything: `composer dev`, which invokes `php artisan dev` to start `php artisan serve`, the queue listener, and Vite.
- Asset build: `npm run build`.
- Tests: `php artisan test` or `composer test` (clears config first). Single file/test: `php artisan test tests/Feature/Auth/AuthenticationTest.php` or `php artisan test --filter=ProfileTest`.
- Tests use in-memory SQLite and need no external services.
- Format only touched files with `vendor/bin/pint <path>`. The repo is not Pint-clean, so avoid a full `vendor/bin/pint`.

## Gotchas

- Baseline `php artisan test` currently fails only `tests/Feature/ExampleTest.php`: `/` redirects to `dashboard` (302), but the stock test expects 200. It is not a regression.
- `.env` sets `APP_TIMEZONE=Asia/Jakarta`, but `config/app.php` hardcodes `'timezone' => 'UTC'`, so `APP_TIMEZONE` is ignored. Deadlines and agenda calculations currently run in UTC.
- Tailwind is v3 (`@tailwind` directives + `postcss.config.js`). `@tailwindcss/vite` is present in `package.json` but is not used in `vite.config.js`.
- Note attachments are private: stored on the `local` disk at `storage/app/private/lampiran/{note_id}` and served through `attachments.show`, which checks `Note::canBeViewedBy()`. Do not expose them via `public/` or `storage:link`.
- Authorization is enforced inside controllers with `abort_if`/`abort_unless` (workspace member vs `ketua_id`, note owner vs active share). Preserve those checks when adding actions.
- `/tes-upload` (GET and POST) is an unauthenticated debug upload probe in `routes/web.php`. Do not build features on it or add new public debug routes.
- Kanban drag-and-drop in `resources/js/app.js` sends JSON `PATCH` requests with CSRF to `workspaces.cards.move` and reloads the page. Keep the controller's `expectsJson()` branch if you change it.
