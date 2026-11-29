# TSA1 Tasks for Today Management System

This Laravel system includes:

- `/` - Welcome page showing only today's tasks
- `/tasks` - Full task list ordered by task date
- `/profile` - Profile page showing the single seeded user
- `/about` - Static developer information page

## Run in VS Code on Windows

```powershell
composer install
copy .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000` in a browser.

The migrations create `tasks` and `users` tables. The seeder creates eight tasks across four dates, including today, and exactly one user.
