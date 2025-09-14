# PetCare User Registration System Guide

## Overview
The PetCare system supports multiple user types with different roles and permissions. This guide explains how to set up and differentiate between different user types.

## User Types Available

### 1. **Pet Owner** (Default)
- **Role**: `owner`
- **Registration URL**: `/signup`
- **Features**: 
  - Manage their pets
  - Book appointments
  - Shop for pet products
  - View pet medical records
  - Adopt pets

### 2. **Veterinarian**
- **Role**: `veterinarian`
- **Registration URL**: `/signup/veterinator`
- **Features**:
  - View and manage appointments
  - Access pet medical histories
  - Create medical records
  - Log treatments and prescriptions
  - Manage their profile and availability

### 3. **Shelter Manager**
- **Role**: `shelter`
- **Registration URL**: `/signup/shelter`
- **Features**:
  - Manage shelter pets
  - Handle adoption requests
  - Create pet logs
  - Manage adopters

### 4. **System Administrator**
- **Role**: `admin`
- **Registration URL**: Admin accounts are created manually
- **Features**:
  - Manage all users
  - View contact messages
  - System administration
  - Product management

## Registration Process

### For Pet Owners (Default Registration)
1. User visits `/signup`
2. Fills out basic information (name, email, password, contact)
3. System automatically assigns `owner` role
4. User can immediately start using the system

### For Veterinarians
1. User visits `/signup/veterinator`
2. Fills out veterinarian-specific form with:
   - Basic info (name, email, password, contact, address)
   - Professional details (specialization, experience)
   - Available time slots
3. System assigns `veterinarian` role
4. User gets access to vet dashboard and medical features

### For Shelter Managers
1. User visits `/signup/shelter`
2. Fills out shelter-specific form with:
   - Basic info (name, email, password, contact, address)
   - Shelter details
3. System assigns `shelter` role
4. User gets access to shelter management features

## Session Management

The system uses Laravel sessions to track user roles:

```php
// Pet Owner
session("ownername") = "John Doe"
session("ownerrole") = "owner"

// Veterinarian
session("veterinatorname") = "Dr. Smith"
session("veterinatorrole") = "veterinarian"

// Shelter Manager
session("sheltername") = "Jane Shelter"
session("shelterrole") = "shelter"

// Admin
session("adminname") = "Admin User"
session("adminrole") = "admin"
```

## Navbar Role Display

The navbar automatically detects the user's role and displays:
- **Role-specific avatar icons**
- **Role badges** (Admin, Vet, Shelter, Owner)
- **Role-specific dropdown menus** with appropriate links

## Database Structure

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Email address
- `password` - Hashed password
- `contact` - Phone number
- `address` - Physical address
- `role` - User role (owner, veterinarian, shelter, admin)

### Role-Specific Tables
- **Veterinarians**: Additional vet-specific data
- **Shelters**: Additional shelter-specific data
- **Medical Records**: Vet-only accessible
- **Treatment Logs**: Vet-only accessible

## How to Add New User Types

### 1. Create Registration Route
```php
// In routes/web.php
Route::view('/signup/newrole', 'NewRole.signup');
Route::post('/signup/newrole', [UserController::class, 'SignUpNewRole']);
```

### 2. Create Registration Form
```php
// In resources/views/NewRole/signup.blade.php
<form action="{{ url('/signup/newrole') }}" method="POST">
    @csrf
    <!-- Form fields specific to new role -->
</form>
```

### 3. Update UserController
```php
// In app/Http/Controllers/UserController.php
public function SignUpNewRole(Request $request) {
    // Validation
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        // Add role-specific validations
    ]);
    
    // Create user with new role
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'newrole', // Set the new role
        // Add role-specific fields
    ]);
    
    // Set session
    session("newrolename") = $user->name;
    session("newrolerole") = "newrole";
    
    return redirect()->back()->with('success', 'Registration successful!');
}
```

### 4. Update Navbar
```php
// In resources/views/Components/header.blade.php
@if(session("newrolename"))
    <!-- Add new role display logic -->
@endif
```

### 5. Create Role-Specific Dashboard
```php
// Create new controller
Route::get('/newrole/home', [NewRoleController::class, 'Dashboard']);

// Create dashboard view
// In resources/views/NewRole/home.blade.php
```

## Security Considerations

1. **Role-based Access Control**: Each role has specific permissions
2. **Session Security**: Sessions are properly managed and validated
3. **Route Protection**: Role-specific routes are protected
4. **Data Isolation**: Users can only access data relevant to their role

## Testing Different User Types

### Test Pet Owner Registration
1. Visit `http://localhost:8000/signup`
2. Fill out the form
3. Check navbar shows "Owner" role

### Test Veterinarian Registration
1. Visit `http://localhost:8000/signup/veterinator`
2. Fill out veterinarian form
3. Check navbar shows "Vet" role
4. Access vet dashboard at `/veterinator/home`

### Test Shelter Registration
1. Visit `http://localhost:8000/signup/shelter`
2. Fill out shelter form
3. Check navbar shows "Shelter" role
4. Access shelter dashboard at `/shelter/home`

## Troubleshooting

### Common Issues
1. **Session not persisting**: Check Laravel session configuration
2. **Role not displaying**: Verify session variables are set correctly
3. **Access denied**: Check route middleware and role permissions
4. **Database errors**: Ensure all required fields are filled

### Debug Session Variables
```php
// Add this to any view to debug sessions
@if(config('app.debug'))
    <div style="background: #f0f0f0; padding: 10px; margin: 10px;">
        <h4>Debug Session:</h4>
        <pre>{{ print_r(session()->all(), true) }}</pre>
    </div>
@endif
```

## Best Practices

1. **Always validate user input** before creating accounts
2. **Use proper session management** for role-based access
3. **Implement proper error handling** for registration failures
4. **Test all user flows** after adding new roles
5. **Keep role permissions minimal** (principle of least privilege)
6. **Regular security audits** of role-based access

## Support

For issues with user registration or role management:
1. Check Laravel logs in `storage/logs/`
2. Verify database connections
3. Test session configuration
4. Review route definitions and middleware
