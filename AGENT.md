# AGENT.md - Lab Request System

## Build/Test Commands
- **Database Test**: `php test_connection.php` - Test database connection and system configuration
- **Add Sample Data**: `php add_sample_data.php` - Add test data for development
- **Cleanup**: `php cleanup.php` - Clean test data for production deployment  
- **No specific build commands** - PHP application runs directly on XAMPP/web server

## Architecture
- **Tech Stack**: PHP native (no framework), MySQL, Bootstrap 5, JavaScript ES6+
- **Database**: MySQL (`permintaan_lab` database)
- **Main Tables**: `permintaan_lab` (requests), `admin_user` (admin accounts)
- **File Structure**: Root files for pages, `config/` for DB, `css/js/` for assets, `uploads/` for KTP files
- **Entry Points**: `index.php` (user form), `login.php` (admin), `dashboard.php` (admin panel)

## Code Style Guidelines
- **PHP**: Use `<?php` tags, prepared statements for SQL, `sanitize_input()` for all user data
- **Functions**: Place utility functions in `config/conn.php` 
- **Variables**: Snake_case for PHP, camelCase for JavaScript
- **Error Handling**: Use try-catch blocks, validate all inputs, return meaningful error messages
- **Security**: Hash passwords with `password_hash()`, escape all output with `htmlspecialchars()`
- **File Uploads**: Validate type/size, use `generate_filename()` for unique names
- **CSS Classes**: Use Bootstrap 5 utility classes, custom styles in `css/style.css`
- **Database**: Use prepared statements, parameterized queries, proper indexes
