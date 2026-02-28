# Move-Out Management System

A comprehensive Laravel-based tenant move-out management system with role-based authentication and workflow automation.

## Features

- **Role-Based Authentication** - 5 user roles with specific permissions
- **Move-Out Request Management** - Complete workflow from request to approval
- **Inspection System** - Schedule and conduct property inspections
- **Damage Tracking** - Document and calculate damage charges
- **Settlement Calculation** - Automated deposit settlement
- **Activity Logging** - Track all actions and status changes

## User Roles

| Role | Description | Permissions |
|------|-------------|-------------|
| **Admin** | System administrator | Full access to all features |
| **Tenant** | Property tenant | Submit and view own move-out requests |
| **Admin Tenant** | Tenant with admin privileges | Both tenant and admin capabilities |
| **Caretaker** | Property caretaker | Manage inspections and move-outs |
| **Owner** | Property owner | Full access like admin |

## Installation

### 1. Clone and Install Dependencies

```bash
git clone <repository-url>
cd moveout-module
composer install
```

### 2. Environment Setup

```bash
copy .env.example .env
php artisan key:generate
```

Configure your database in `.env`:
```
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 3. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

This will create:
- All necessary tables
- 5 demo users (one for each role)
- Sample move-out data

### 4. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | Admin@123 |
| Tenant | tenant@example.com | Tenant@123 |
| Admin Tenant | admin.tenant@example.com | AdminTenant@123 |
| Caretaker | caretaker@example.com | Caretaker@123 |
| Owner | owner@example.com | Owner@123 |

## Usage

### For Tenants

1. Login at `/login`
2. Navigate to move-out request form
3. Submit move-out request with desired date
4. Track request status and view updates

### For Admins/Caretakers

1. Login at `/login`
2. View all move-out requests at `/admin/move-out`
3. Schedule inspections
4. Conduct inspections and document damages
5. Calculate settlements
6. Approve move-outs

## Move-Out Workflow

```
1. Request Submitted (Tenant)
   ↓
2. Inspection Scheduled (Admin/Caretaker)
   ↓
3. Inspection Conducted (Admin/Caretaker)
   ↓
4. Settlement Calculated (System)
   ↓
5. Approved (Admin/Owner)
   ↓
6. Completed
```

## Project Structure

```
app/
├── Enums/
│   └── UserRole.php              # User role definitions
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   └── LoginController.php
│   │   ├── Admin/
│   │   │   └── MoveOutAdminController.php
│   │   └── TenantMoveOutController.php
│   └── Middleware/
│       ├── CheckAdminAccess.php
│       ├── CheckMoveOutManagement.php
│       └── CheckRole.php
├── Models/
│   ├── User.php
│   ├── Tenant.php
│   ├── MoveOutRequest.php
│   ├── DamageItem.php
│   └── MoveOutActivity.php
├── Policies/
│   └── MoveOutRequestPolicy.php
└── Services/
    └── MoveOutService.php

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2024_01_01_000001_create_move_out_requests_table.php
│   └── 2024_02_28_000001_add_role_to_users_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── UserRoleSeeder.php
    └── MoveOutDemoSeeder.php

resources/views/
├── auth/
│   └── login.blade.php
├── admin/
│   └── moveout/
│       ├── index.blade.php
│       ├── show.blade.php
│       ├── inspection.blade.php
│       └── settlement.blade.php
└── moveout/
    ├── create.blade.php
    └── show.blade.php
```

## API Routes

### Authentication
- `GET /login` - Login form
- `POST /login` - Process login
- `POST /logout` - Logout

### Tenant Routes (Auth + Tenant/Admin Tenant Role)
- `GET /tenant/move-out/request` - Move-out request form
- `POST /tenant/move-out/request` - Submit request
- `GET /tenant/move-out/{id}` - View request status

### Admin Routes (Auth + Admin Access)
- `GET /admin/move-out` - List all requests
- `GET /admin/move-out/{id}` - View request details
- `POST /admin/move-out/{id}/schedule-inspection` - Schedule inspection
- `GET /admin/move-out/{id}/inspection` - Inspection form
- `POST /admin/move-out/{id}/inspection` - Submit inspection
- `POST /admin/move-out/{id}/calculate-settlement` - Calculate settlement
- `GET /admin/move-out/{id}/settlement` - Settlement form
- `POST /admin/move-out/{id}/approve` - Approve move-out

### Caretaker Routes (Auth + Move-Out Management)
- `GET /caretaker/move-out` - List requests
- `GET /caretaker/move-out/{id}` - View details
- `POST /caretaker/move-out/{id}/schedule-inspection` - Schedule
- `POST /caretaker/move-out/{id}/inspection` - Submit inspection

## Middleware

- `auth` - Requires authentication
- `role:role1,role2` - Requires specific role(s)
- `admin` - Requires admin access (admin, admin_tenant, owner)
- `manage.moveout` - Requires move-out management permission

## Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- Role-based access control
- Policy-based authorization
- Session management
- SQL injection protection via Eloquent ORM

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## Troubleshooting

### Vite Manifest Not Found
If you see Vite errors, the login page uses CDN for Tailwind CSS by default. No build step required.

### Permission Denied
Make sure storage and bootstrap/cache are writable:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Issues
Reset the database:
```bash
php artisan migrate:fresh --seed
```

## Documentation

- [Authentication Setup](AUTH_SETUP.md) - Detailed authentication documentation
- [Laravel Documentation](https://laravel.com/docs)

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues and questions, please open an issue on the repository.
