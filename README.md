# Car Pooling System (PHP + MySQL)
This project implements the features from the provided PDF:
- Admin, Passenger/Driver, Visitor roles
- Register/Login, Create Pool, Search, Join, Admin panel, Password recovery (stub), Contact

## Setup
1. Import `sql/schema.sql` into MySQL:
   - `mysql -u root -p < sql/schema.sql`
2. Create admin password hash using PHP and then update the admin user:
   ```php
   <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
   ```
   Then update the inserted admin record:
   ```sql
   UPDATE users SET password='(the hash)' WHERE email='admin@example.com';
   ```

3. Place folder in your web root (e.g., /var/www/html/car_pooling_php_project)
4. Edit `includes/db.php` for DB credentials.
5. Open `/public/index.php` in browser.

## Notes
- Password recovery is a stub for demo; implement token+email for production.
- Add CSRF protections and input validations before production use.
