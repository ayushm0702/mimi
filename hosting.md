# Web hosting (free PHP + MySQL host, e.g. InfinityFree)

1. Create an account and a website on the host.
2. In the control panel, create a MySQL database. Note the host, database name, user and password.
3. Open `database.sql`, delete the `CREATE DATABASE` and `USE` lines, then import it through the host's phpMyAdmin.
4. Copy `config/config.local.example.php` to `config/config.local.php` and enter those four values.
5. Upload all project files to `htdocs/` with the file manager or FTP, including the `.htaccess` files.
6. Enable HTTPS (free SSL). Geolocation needs it.
7. Log in as admin, change the password (Dashboard), and delete the demo customer.
8. Check that `/database.sql` and `/uploads/` return "Forbidden".

Never commit `config.local.php`. Free hosts often block `mail()`, so password reset emails may not arrive.
Free hosts may also block outside programs from calling the API; test it in the browser.
