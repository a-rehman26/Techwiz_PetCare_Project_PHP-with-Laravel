<aside class="modern-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-home"></i>
            <span>PetCare Shelter</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h4 class="nav-section-title">Dashboard</h4>
            <a href="{{ url('/shelter/home') }}" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Overview</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Pet Management</h4>
            <a href="{{ url('/shelter/registerpets') }}" class="nav-link">
                <i class="fas fa-paw"></i>
                <span>Register Pets</span>
            </a>
            <a href="{{ url('/shelter/pets') }}" class="nav-link">
                <i class="fas fa-list"></i>
                <span>All Pets</span>
            </a>
            <a href="{{ url('/shelter/addpets') }}" class="nav-link">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Pet</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Adoption</h4>
            <a href="{{ url('/shelter/adopter') }}" class="nav-link">
                <i class="fas fa-users"></i>
                <span>Track Adopters</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Care Logs</h4>
            <a href="{{ url('/shelter/logs') }}" class="nav-link">
                <i class="fas fa-clipboard-list"></i>
                <span>All Logs</span>
            </a>
            <a href="{{ url('/shelter/addlogs') }}" class="nav-link">
                <i class="fas fa-plus"></i>
                <span>Add Log</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Account</h4>
            <a href="{{ url('/shelter/profile') }}" class="nav-link">
                <i class="fas fa-user-cog"></i>
                <span>Profile</span>
            </a>
            <a href="{{ url('/logout') }}" class="nav-link logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>