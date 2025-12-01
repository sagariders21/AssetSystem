# Database Seeders - Admin/Developer Access

This document explains how to access Admin and Developer modes in the Asset Monitoring System.

## Available User Accounts

### System Administrator (Admin Mode)
- **Email**: `admin@asset-system.com`
- **Password**: `admin123`
- **Role**: System Admin
- **Permissions**: Asset CRUD, History Logs (No User Management)

### Developer (Developer Mode)
- **Email**: `developer@asset-system.com`
- **Password**: `dev12345`
- **Role**: Developer
- **Permissions**: Full access to all system features including exclusive User Management

### Standard User (Limited Mode)
- **Email**: `user@asset-system.com`
- **Password**: `user1234`
- **Role**: Standard User
- **Permissions**: Read-only access to view assets (no create/edit/delete permissions)

## How to Run Seeders

### Run All Seeders (Recommended)
```bash
php artisan db:seed
```

### Run Individual Seeders
```bash
# Create Admin user
php artisan db:seed --class=AdminSeeder

# Create Developer user
php artisan db:seed --class=DeveloperSeeder
```

## Accessing Admin/Developer Mode

1. **Start the Laravel server**:
   ```bash
   php artisan serve
   ```

2. **Navigate to the login page** and use one of the accounts above:
   - **Admin Mode**: `admin@asset-system.com` / `admin123`
   - **Developer Mode**: `developer@asset-system.com` / `dev123`

3. **Features Available in Admin/Developer Mode**:
   - ✅ Full Asset CRUD operations
   - ✅ User Management (create, edit, delete users)
   - ✅ History Logs access
   - ✅ Profile editing with role changes
   - ✅ All navigation menu items visible

## Role-Based Features

### Admin/Developer Users Can:
- View all assets in the system
- Create, edit, and delete any asset
- Manage all users (create, edit, delete)
- Access complete history logs
- Change their own role in profile settings
- See "User Management" in navigation

### Standard Users Can:
- View only assets assigned to them
- Edit assets assigned to them (if permissions allow)
- Access their own profile
- Limited navigation options

## File Structure

```
database/seeders/
├── DatabaseSeeder.php      # Main seeder (calls all others)
├── AdminSeeder.php         # Creates admin user
└── DeveloperSeeder.php     # Creates developer user
```

## Security Notes

- All passwords are hashed using Laravel's `bcrypt()`
- Users are created using `firstOrCreate()` to prevent duplicates
- Role-based access control is enforced throughout the application
- All sensitive operations require proper authorization

## Troubleshooting

If you encounter issues:
1. Ensure migrations are run: `php artisan migrate`
2. Clear cache: `php artisan config:clear`
3. Check database connection in `.env` file

For any issues, check the Laravel logs in `storage/logs/laravel.log`.