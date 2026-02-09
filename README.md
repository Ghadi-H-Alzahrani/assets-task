# Asset Management System

A clean and simple Laravel-based asset management system for tracking and assigning company assets to employees.

## 📋 Project Overview

This application provides a straightforward solution for managing company assets (computers, headsets, peripherals, etc.) with role-based access control. Admins can manage inventory and assign assets to employees, while employees can view their assigned equipment.

## ✨ Features

### Admin Features
- **Asset Management**
  - Add new assets with quantity tracking
  - Edit existing asset details
  - Delete assets (with validation for active assignments)
  - View all assets with availability status
  
- **Assignment Management**
  - Assign assets to employees
  - Track assignment history
  - Mark assets as returned
  - Automatic quantity adjustment on assignment/return
  
- **Dashboard**
  - Overview of total assets
  - Available asset count
  - Active assignments tracking

### Employee Features
- View all assigned assets
- See assignment dates and status
- Track personal equipment inventory

## 🛠️ Technology Stack

- **Framework:** Laravel 11.x
- **Authentication:** Laravel Breeze (Blade)
- **Frontend:** Tailwind CSS
- **Database:** MySQL
- **PHP Version:** 8.2+

## 📦 Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js & NPM

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd asset-management
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install NPM dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Configure database**
   
   Edit `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=asset_management
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

7. **Create database**
   ```bash
   mysql -u root -p
   CREATE DATABASE asset_management;
   exit;
   ```

8. **Run migrations**
   ```bash
   php artisan migrate
   ```

9. **Seed sample users (optional)**
   ```bash
   php artisan db:seed --class=UserSeeder
   ```

10. **Build assets**
    ```bash
    npm run build
    ```

11. **Start development server**
    ```bash
    php artisan serve
    ```

12. **Access the application**
    
    Visit: `http://localhost:8000`

## 👥 Default Users

If you ran the seeder, you can login with:

**Admin Account:**
- Email: `admin@test.com`
- Password: `password`

**Employee Account:**
- Email: `employee@test.com`
- Password: `password`

## 📊 Database Schema

### Tables

**users**
- id
- name
- email
- password
- role (admin/employee)
- timestamps

**assets**
- id
- name
- type
- description
- total_quantity
- available_quantity
- serial_number
- timestamps

**assignments**
- id
- user_id (foreign key)
- asset_id (foreign key)
- quantity
- assigned_date
- return_date
- status (assigned/returned)
- notes
- timestamps

## 🔐 User Roles

### Admin
- Full access to asset management
- Can create, edit, and delete assets
- Can assign assets to employees
- Can mark assignments as returned
- Access to admin dashboard with statistics

### Employee
- Read-only access to personal assignments
- Can view all assets assigned to them
- Can see assignment history and status

## 🚀 Usage

### For Admins

1. **Adding Assets**
   - Navigate to "Assets" → "Add Asset"
   - Fill in asset details (name, type, quantity, etc.)
   - Submit to create

2. **Assigning Assets**
   - Go to "Assignments" → "Assign Asset"
   - Select employee and asset
   - Specify quantity and assignment date
   - Add optional notes
   - Submit to assign (quantity automatically decrements)

3. **Returning Assets**
   - Navigate to "Assignments"
   - Click "Return" on active assignment
   - Asset quantity automatically increments back

### For Employees

1. Login to view dashboard
2. See all assigned assets with details
3. Check assignment dates and status

## 🔄 Workflow

```
Admin creates asset → Sets initial quantity
       ↓
Admin assigns to employee → Available quantity decreases
       ↓
Employee views assignment → Read-only access
       ↓
Admin marks as returned → Available quantity increases
```

## 📝 Key Implementation Details

### Automatic Quantity Management
- When assets are assigned, `available_quantity` automatically decreases
- When assets are returned, `available_quantity` automatically increases
- System prevents assignment if insufficient quantity available

### Role-Based Routing
- Admins redirect to `/admin/dashboard` after login
- Employees redirect to `/employee/dashboard` after login
- Middleware protection on all admin routes

### Validation
- Prevents deletion of assets with active assignments
- Ensures sufficient quantity before assignment
- Validates user roles and permissions

## 🎨 UI/UX

- Clean, modern interface using Tailwind CSS
- Responsive design for mobile and desktop
- Intuitive navigation with role-based menus
- Success/error notifications for user actions
- Pagination for large datasets

## 🔧 Customization

### Adding New Asset Types
Simply enter the new type when creating an asset. The system uses a flexible text field for asset types.

### Extending Functionality
The codebase is structured for easy extension:
- Add new fields to migrations
- Update model fillable arrays
- Modify controllers for new features
- Create additional views as needed

## 📄 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AssetController.php
│   │   │   └── AssignmentController.php
│   │   └── Employee/
│   │       └── DashboardController.php
│   └── Middleware/
│       └── IsAdmin.php
├── Models/
│   ├── Asset.php
│   ├── Assignment.php
│   └── User.php
resources/
├── views/
│   ├── admin/
│   │   ├── assets/
│   │   ├── assignments/
│   │   └── dashboard.blade.php
│   ├── employee/
│   │   └── dashboard.blade.php
│   └── layouts/
│       └── admin.blade.php
routes/
└── web.php
```