# Deploy Laravel on Vercel

The current app is a Laravel Blade application. Its browser pages and server routes are part of the same Laravel project, so deploy this repository as one Vercel app. The PostgreSQL database is a separate managed service. A separately deployed browser frontend would require extracting/rebuilding the Blade UI as a standalone SPA and exposing an API; this repo does not currently contain that frontend.

## Vercel project

1. Import `RezzaHarya/tugas-tpdb` from GitHub and select branch `main`.
2. Set the project root directory to `.`. Keep the Framework Preset as auto-detected; the root `vercel.json` routes all requests to the Laravel container.
3. Add a PostgreSQL integration from Vercel Marketplace (Neon, Prisma Postgres, or Supabase). Laravel reads `DB_URL` (or the individual `DB_HOST`/`DB_PORT`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` fields), so copy the provider's pooled runtime connection URL into the Vercel `DB_URL` variable if it only injects `DATABASE_URL`.
4. Set these production variables in Vercel (never commit them):

   - `APP_NAME=PrintCraft`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=` a newly generated Laravel key
   - `APP_URL=` the production Vercel URL
   - `LOG_CHANNEL=stderr`
   - `DB_CONNECTION=pgsql`
   - `DB_HOST`, `DB_PORT=5432`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` from the provider
   - `PRINTCRAFT_SEED_PASSWORD=` a unique password of at least 12 characters; it will become the initial password for the seeded accounts
   - `SESSION_DRIVER=database`
   - `CACHE_STORE=database`
   - `QUEUE_CONNECTION=database`
   - `FILESYSTEM_DISK=local` only if the app does not need durable uploads; otherwise configure object storage before launch.

5. Deploy. Vercel container filesystems are ephemeral. The database and uploaded files must live outside the container. Run database migrations once, after the database variables are set, using a release/one-off CLI step: `php artisan migrate --force`. On a new empty database, run `php artisan db:seed --force` once to create the initial accounts and master data. Do not run the seeder again against a database with real records.

Generate the key locally with `php artisan key:generate --show`, then paste it directly into the Vercel `APP_KEY` secret field. Do not put it in Git or chat. Configure environment variables for Production (and Preview separately if needed).

The initial accounts use username `owner`, `adminpusat`, and `adminsleman`. Their password is the `PRINTCRAFT_SEED_PASSWORD` secret. Change it after the first login.

## Database migration

Use the PostgreSQL provider's connection details. The Laravel migrations create the app tables, cache tables, and queue tables. The deployment includes the PostgreSQL PDO extension. Run migrations once per database, not every container startup.

## Independent frontend and backend releases

The project cannot be split by setting two Vercel root directories today: both the Blade frontend and backend controllers live in the Laravel root. Keep one Laravel deployment for this revision. To get independent deploy/rollback of frontend and API, first move the UI to a standalone SPA under a directory such as `frontend/`, add API routes/controllers under the Laravel project, and then create two Vercel projects from the same repo with their own root directories. Configure CORS on the API for the frontend origin.
