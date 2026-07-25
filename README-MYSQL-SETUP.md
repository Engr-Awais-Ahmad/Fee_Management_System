# MySQL Setup — Fee Management System

Your project is configured for MySQL (not SQLite). Verified working: migrations run cleanly, all 13 app tables create correctly, seeder runs fine.

## Local setup (XAMPP)
1. Start Apache + MySQL in XAMPP.
2. In phpMyAdmin, create a database named `fee_management_system`.
3. `.env` already points to it:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fee_management_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (blank password matches XAMPP's default root account — change it if yours has one)
4. Build the schema (choose one):
   - **Import the ready-made dump**: open phpMyAdmin → select `fee_management_system` → Import → choose `fee_management_system.sql`.
   - **Or let Laravel build it**: run `php artisan migrate` (add `--seed` to also create a test user: test@example.com).

## Deploying to InfinityFree
1. Create your MySQL database in the InfinityFree control panel (gives you `epiz_xxxxx_dbname`, a username, and a host like `sqlXXX.infinityfree.com`).
2. Import `fee_management_system.sql` via their phpMyAdmin.
3. Update `.env` on the server with InfinityFree's real DB_HOST / DB_DATABASE / DB_USERNAME / DB_PASSWORD, plus:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.infinityfreeapp.com
   ```
4. Upload everything as described in the folder-split method (public/ contents into htdocs, rest outside).

## Notes
- The old `database/database.sqlite` file has been removed — it was empty (0 real rows) and not needed since the project is MySQL-based.
- `fee_management_system.sql` is a full schema dump (all 13 tables: users, students, classes, sections, fee_structures, student_fees, payments, scholarships, etc.) — tested by running it through a real MySQL 8 server.
