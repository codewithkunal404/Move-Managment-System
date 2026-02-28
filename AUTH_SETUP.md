# Authentication System Setup

This Laravel application now has a complete role-based authentication system with 5 user roles.

## User Roles

1. **Admin** - Full system access, can manage all move-outs and access admin panel
2. **Tenant** - Can submit move-out requests and view their own requests
3. **Admin Tenant** - Has both tenant and admin capabilities
4. **Caretaker** - Can manage move-out requests (schedule inspections, conduct inspections)
5. **Owner** - Full access like admin, can view and manage all operations

## Setup Instructions

### 1. Run the migration to add role column to users table:
```bash
php artisan migrate
```

### 2. Seed demo users (optional):
```bash
php artisan db:seed --class=UserRoleSeeder
```

This creates 5 demo users:
- admin@example.com (Admin) - Password: Admin@123
- tenant@example.com (Tenant) - Password: Tenant@123
- admin.tenant@example.com (Admin Tenant) - Password: AdminTenant@123
- caretaker@example.com (Caretaker) - Password: Caretaker@123
- owner@example.com (Owner) - Password: Owner@123

## Features Implemented

### Middleware
- `role:role1,role2` - Check if user has specific role(s)
- `admin` - Check if user can access admin panel
- `manage.moveout` - Check if user can manage move-out requests

### User Model Methods
- `hasRole(UserRole|string $role)` - Check if user has a specific role
- `hasAnyRole(array $roles)` - Check if user has any of the given roles
- `canAccessAdmin()` - Check if user can access admin panel
- `canManageMoveOuts()` - Check if user can manage move-outs
- `canSubmitMoveOut()` - Check if user can submit move-out requests

### Policy
- `MoveOutRequestPolicy` - Authorization logic for move-out requests
  - Admins, caretakers, and owners can view/manage all requests
  - Tenants can only view their own requests

### Routes
- `/login` - Login page
- `/logout` - Logout (POST)
- `/tenant/move-out/*` - Tenant routes (requires tenant or admin_tenant role)
- `/admin/move-out/*` - Admin routes (requires admin access)
- `/caretaker/move-out/*` - Caretaker routes (requires move-out management permission)

## Usage Examples

### In Controllers
```php
// Check role
if (auth()->user()->hasRole('admin')) {
    // Admin logic
}

// Check multiple roles
if (auth()->user()->hasAnyRole(['admin', 'owner'])) {
    // Admin or owner logic
}

// Check permissions
if (auth()->user()->canManageMoveOuts()) {
    // Management logic
}
```

### In Routes
```php
// Single role
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin only routes
});

// Multiple roles
Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    // Admin or owner routes
});

// Permission-based
Route::middleware(['auth', 'manage.moveout'])->group(function () {
    // Routes for users who can manage move-outs
});
```

### In Blade Views
```blade
@if(auth()->user()->hasRole('admin'))
    <a href="{{ route('admin.moveout.index') }}">Admin Panel</a>
@endif

@if(auth()->user()->canSubmitMoveOut())
    <a href="{{ route('tenant.moveout.create') }}">Submit Move-Out Request</a>
@endif
```

## Role Permissions Matrix

| Permission | Admin | Tenant | Admin Tenant | Caretaker | Owner |
|------------|-------|--------|--------------|-----------|-------|
| Access Admin Panel | ✓ | ✗ | ✓ | ✗ | ✓ |
| Submit Move-Out Request | ✗ | ✓ | ✓ | ✗ | ✗ |
| Manage Move-Outs | ✓ | ✗ | ✗ | ✓ | ✓ |
| Schedule Inspections | ✓ | ✗ | ✗ | ✓ | ✓ |
| Conduct Inspections | ✓ | ✗ | ✗ | ✓ | ✓ |
| Approve Move-Outs | ✓ | ✗ | ✗ | ✓ | ✓ |
| Delete Move-Outs | ✓ | ✗ | ✗ | ✗ | ✓ |

## Security Notes

- All routes are protected with authentication middleware
- Role-based access control is enforced at both route and policy levels
- Passwords are automatically hashed using Laravel's built-in hashing
- Session management includes CSRF protection
- Unauthorized access attempts return 403 Forbidden responses
