@extends('layouts.app')

@section('title', 'User Types Demo - PetCare')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="modern-hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <i class="fas fa-users me-3"></i>
                        User Types & Registration System
                    </h1>
                    <p class="hero-subtitle">Learn how to register and differentiate between different user types in PetCare</p>
                </div>
                <div class="hero-decoration">
                    <div class="floating-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div class="floating-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="floating-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Types Overview -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="section-title text-center mb-4">
                <i class="fas fa-info-circle me-2"></i>
                Available User Types
            </h2>
        </div>
    </div>

    <div class="row mb-5">
        <!-- Pet Owner -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="user-type-card">
                <div class="card-icon owner">
                    <i class="fas fa-heart"></i>
                </div>
                <h4 class="card-title">Pet Owner</h4>
                <p class="card-description">Default user type for pet owners who want to manage their pets and book services.</p>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> Manage pets</li>
                        <li><i class="fas fa-check"></i> Book appointments</li>
                        <li><i class="fas fa-check"></i> Shop products</li>
                        <li><i class="fas fa-check"></i> Adopt pets</li>
                    </ul>
                </div>
                <a href="{{ url('/signup') }}" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>
                    Register as Owner
                </a>
            </div>
        </div>

        <!-- Veterinarian -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="user-type-card">
                <div class="card-icon vet">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <h4 class="card-title">Veterinarian</h4>
                <p class="card-description">Professional veterinarians who provide medical services and manage pet health records.</p>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> Manage appointments</li>
                        <li><i class="fas fa-check"></i> Access medical records</li>
                        <li><i class="fas fa-check"></i> Log treatments</li>
                        <li><i class="fas fa-check"></i> Create prescriptions</li>
                    </ul>
                </div>
                <a href="{{ url('/signup/veterinator') }}" class="btn btn-primary">
                    <i class="fas fa-user-md me-2"></i>
                    Register as Vet
                </a>
            </div>
        </div>

        <!-- Shelter Manager -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="user-type-card">
                <div class="card-icon shelter">
                    <i class="fas fa-home"></i>
                </div>
                <h4 class="card-title">Shelter Manager</h4>
                <p class="card-description">Animal shelter managers who handle pet adoptions and manage shelter operations.</p>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> Manage shelter pets</li>
                        <li><i class="fas fa-check"></i> Handle adoptions</li>
                        <li><i class="fas fa-check"></i> Create pet logs</li>
                        <li><i class="fas fa-check"></i> Manage adopters</li>
                    </ul>
                </div>
                <a href="{{ url('/signup/shelter') }}" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>
                    Register as Shelter
                </a>
            </div>
        </div>

        <!-- Administrator -->
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="user-type-card">
                <div class="card-icon admin">
                    <i class="fas fa-crown"></i>
                </div>
                <h4 class="card-title">Administrator</h4>
                <p class="card-description">System administrators with full access to manage users, products, and system settings.</p>
                <div class="card-features">
                    <ul>
                        <li><i class="fas fa-check"></i> Manage all users</li>
                        <li><i class="fas fa-check"></i> View contact messages</li>
                        <li><i class="fas fa-check"></i> System administration</li>
                        <li><i class="fas fa-check"></i> Product management</li>
                    </ul>
                </div>
                <div class="btn btn-secondary disabled">
                    <i class="fas fa-lock me-2"></i>
                    Manual Setup
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Process -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-list-ol me-2"></i>
                        Registration Process
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>For Pet Owners (Default)</h5>
                            <ol class="process-list">
                                <li>Visit <code>/signup</code></li>
                                <li>Fill basic information (name, email, password, contact, address)</li>
                                <li>System automatically assigns "Owner" role</li>
                                <li>User can immediately start using the system</li>
                            </ol>
                        </div>
                        <div class="col-md-6">
                            <h5>For Veterinarians</h5>
                            <ol class="process-list">
                                <li>Visit <code>/signup/veterinator</code></li>
                                <li>Fill veterinarian-specific form with professional details</li>
                                <li>System assigns "Veterinarian" role</li>
                                <li>User gets access to vet dashboard and medical features</li>
                            </ol>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>For Shelter Managers</h5>
                            <ol class="process-list">
                                <li>Visit <code>/signup/shelter</code></li>
                                <li>Fill shelter-specific form with organization details</li>
                                <li>System assigns "Shelter" role</li>
                                <li>User gets access to shelter management features</li>
                            </ol>
                        </div>
                        <div class="col-md-6">
                            <h5>For Administrators</h5>
                            <ol class="process-list">
                                <li>Admin accounts are created manually in the database</li>
                                <li>Set role to "Admin" in users table</li>
                                <li>Admin gets full system access</li>
                                <li>Can manage all users and system settings</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Session Management -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs me-2"></i>
                        Session Management
                    </h3>
                </div>
                <div class="card-body">
                    <p>The system uses Laravel sessions to track user roles and display appropriate content in the navbar.</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Pet Owner Session:</h6>
                            <pre class="code-block"><code>session("ownername") = "John Doe"
session("ownerrole") = "owner"</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h6>Veterinarian Session:</h6>
                            <pre class="code-block"><code>session("veterinatorname") = "Dr. Smith"
session("veterinatorrole") = "veterinarian"</code></pre>
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6>Shelter Session:</h6>
                            <pre class="code-block"><code>session("sheltername") = "Jane Shelter"
session("shelterrole") = "shelter"</code></pre>
                        </div>
                        <div class="col-md-6">
                            <h6>Admin Session:</h6>
                            <pre class="code-block"><code>session("adminname") = "Admin User"
session("adminrole") = "admin"</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current User Status -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-check me-2"></i>
                        Current User Status
                    </h3>
                </div>
                <div class="card-body">
                    @if(session("ownername") || session("veterinatorname") || session("sheltername") || session("adminname"))
                        <div class="alert alert-success">
                            <h5><i class="fas fa-check-circle me-2"></i>You are currently logged in!</h5>
                            <p><strong>Name:</strong> {{ session("ownername") ?? session("veterinatorname") ?? session("sheltername") ?? session("adminname") }}</p>
                            <p><strong>Role:</strong> 
                                @if(session("adminrole"))
                                    <span class="badge bg-warning">System Administrator</span>
                                @elseif(session("veterinatorrole"))
                                    <span class="badge bg-primary">Veterinarian</span>
                                @elseif(session("shelterrole"))
                                    <span class="badge bg-success">Shelter Manager</span>
                                @else
                                    <span class="badge bg-info">Pet Owner</span>
                                @endif
                            </p>
                            <p><strong>Dashboard:</strong> 
                                @if(session("adminrole"))
                                    <a href="{{ url('/admin/') }}" class="btn btn-sm btn-warning">Admin Dashboard</a>
                                @elseif(session("veterinatorrole"))
                                    <a href="{{ url('/veterinator/home') }}" class="btn btn-sm btn-primary">Vet Dashboard</a>
                                @elseif(session("shelterrole"))
                                    <a href="{{ url('/shelter/home') }}" class="btn btn-sm btn-success">Shelter Dashboard</a>
                                @else
                                    <a href="{{ url('/mypets') }}" class="btn btn-sm btn-info">My Pets</a>
                                @endif
                            </p>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle me-2"></i>You are not logged in</h5>
                            <p>Please register or login to access user-specific features.</p>
                            <div class="mt-3">
                                <a href="{{ url('/login') }}" class="btn btn-primary me-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </a>
                                <a href="{{ url('/signup') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-user-plus me-2"></i>Register
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row">
        <div class="col-12">
            <div class="modern-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-link me-2"></i>
                        Quick Links
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ url('/signup') }}" class="quick-link-card">
                                <i class="fas fa-heart"></i>
                                <span>Pet Owner Registration</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ url('/signup/veterinator') }}" class="quick-link-card">
                                <i class="fas fa-stethoscope"></i>
                                <span>Veterinarian Registration</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ url('/signup/shelter') }}" class="quick-link-card">
                                <i class="fas fa-home"></i>
                                <span>Shelter Registration</span>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ url('/login') }}" class="quick-link-card">
                                <i class="fas fa-sign-in-alt"></i>
                                <span>Login</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.modern-hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 3rem 2rem;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
    color: white;
    margin-bottom: 2rem;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.hero-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
}

.hero-decoration {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
}

.floating-icon {
    position: absolute;
    font-size: 2rem;
    opacity: 0.1;
    animation: float 6s ease-in-out infinite;
}

.floating-icon:nth-child(1) {
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.floating-icon:nth-child(2) {
    top: 60%;
    right: 15%;
    animation-delay: 2s;
}

.floating-icon:nth-child(3) {
    bottom: 20%;
    left: 20%;
    animation-delay: 4s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.section-title {
    font-size: 2rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 2rem;
}

.user-type-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: center;
    height: 100%;
    transition: transform 0.3s ease;
}

.user-type-card:hover {
    transform: translateY(-5px);
}

.card-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    font-size: 2rem;
    color: white;
}

.card-icon.owner {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.card-icon.vet {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card-icon.shelter {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.card-icon.admin {
    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
}

.card-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
}

.card-description {
    color: #6c757d;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.card-features ul {
    list-style: none;
    padding: 0;
    margin-bottom: 2rem;
}

.card-features li {
    padding: 0.5rem 0;
    color: #495057;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.card-features i {
    color: #28a745;
    font-size: 0.9rem;
}

.modern-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: none;
    margin-bottom: 2rem;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 1px solid #dee2e6;
    padding: 1.5rem;
}

.card-title {
    margin: 0;
    color: #495057;
    font-weight: 600;
}

.card-body {
    padding: 2rem;
}

.process-list {
    padding-left: 1.5rem;
}

.process-list li {
    margin-bottom: 0.5rem;
    color: #495057;
}

.code-block {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
    color: #495057;
    overflow-x: auto;
}

.quick-link-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 1.5rem;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 15px;
    text-decoration: none;
    color: #495057;
    transition: all 0.3s ease;
    height: 100%;
}

.quick-link-card:hover {
    border-color: #667eea;
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    text-decoration: none;
    color: #495057;
}

.quick-link-card i {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #667eea;
}

.quick-link-card span {
    font-weight: 600;
    text-align: center;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
    text-decoration: none;
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-outline-primary {
    border: 2px solid #667eea;
    color: #667eea;
    background: transparent;
}

.btn-outline-primary:hover {
    background: #667eea;
    color: white;
    text-decoration: none;
}

.alert {
    padding: 1.5rem;
    border-radius: 10px;
    border: none;
    margin-bottom: 1rem;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-info {
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

.badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.bg-warning { background: linear-gradient(135deg, #ffc107 0%, #ffed4e 100%); color: #856404; }
.bg-primary { background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); color: white; }
.bg-success { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); color: white; }
.bg-info { background: linear-gradient(135deg, #17a2b8 0%, #117a8b 100%); color: white; }

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }
    
    .user-type-card {
        margin-bottom: 2rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
}
</style>
@endsection
