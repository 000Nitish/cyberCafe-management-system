# Smart Cyber Café Management System (Enhanced)

This is an enhanced starter PHP project with:
- Admin: manage systems, users, sessions
- Export sessions as CSV
- Printable invoice (client-side print) and optional server-side PDF via dompdf
- Customer: start/stop sessions, view receipt

How to run:
1. Place this folder in your PHP server document root (e.g., XAMPP `htdocs`).
2. Import `schema.sql` into MySQL.
3. Adjust DB credentials in `config.php`.
4. To enable server-side PDF downloads, install dompdf via Composer in the project folder:
   ```
   composer require dompdf/dompdf
   ```
   Then `invoice_pdf.php` will use it. If not installed, invoice link falls back to printable HTML.
5. Open `http://localhost/cybercafe_enhanced/` and login:
   - Admin: admin@cafe.local / admin123

Notes:
- This is a starter app: add CSRF protection, input validation, HTTPS, stronger auth controls before production.
