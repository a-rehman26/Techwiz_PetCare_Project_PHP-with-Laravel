<aside class="modern-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-stethoscope"></i>
            <span>PetCare Vet</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h4 class="nav-section-title">Dashboard</h4>
            <a href="{{ url('/veterinator/home') }}" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Overview</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Appointments</h4>
            <a href="{{ url('/veterinator/appointments') }}" class="nav-link">
                <i class="fas fa-calendar-check"></i>
                <span>All Appointments</span>
            </a>
            <a href="{{ url('/veterinator/pending') }}" class="nav-link">
                <i class="fas fa-clock"></i>
                <span>Pending</span>
            </a>
            <a href="{{ url('/veterinator/confirmed') }}" class="nav-link">
                <i class="fas fa-check-circle"></i>
                <span>Confirmed</span>
            </a>
            <a href="{{ url('/veterinator/completed') }}" class="nav-link">
                <i class="fas fa-check-double"></i>
                <span>Completed</span>
            </a>
            <a href="{{ url('/veterinator/cancelled') }}" class="nav-link">
                <i class="fas fa-times-circle"></i>
                <span>Cancelled</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Medical Records</h4>
            <a href="{{ url('/veterinator/medical-history') }}" class="nav-link">
                <i class="fas fa-file-medical"></i>
                <span>Pet Records</span>
            </a>
            <a href="{{ url('/veterinator/report') }}" class="nav-link">
                <i class="fas fa-chart-line"></i>
                <span>Reports</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Account</h4>
            <a href="{{ url('/veterinator/profile') }}" class="nav-link">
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