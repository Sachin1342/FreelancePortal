Freelance Portal - XAMPP Setup

1. Copy 'FreelancePortal' folder into C:\xampp\htdocs\
2. Start Apache & MySQL from XAMPP Control Panel
3. Go to http://localhost/phpmyadmin/
4. Import freelance_portal.sql (it creates the database and tables)
5. Open http://localhost/FreelancePortal/

Test Accounts:
Client Login: client@example.com / 123456
Freelancer Login: freelancer@example.com / 123456

Notes:
- Demo passwords are stored as SHA256 in the SQL for quick testing. New registrations are stored using bcrypt (password_hash).
- Razorpay sandbox test keys are included in api/config.php.
- Minimal JWT implementation is in vendor/jwt.php (HS256). For production, use a robust JWT library.
