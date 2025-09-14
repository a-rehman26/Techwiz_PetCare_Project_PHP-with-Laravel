<aside class="modern-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-crown"></i>
            <span>PetCare Admin</span>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <h4 class="nav-section-title">Dashboard</h4>
            <a href="{{ url('/admin') }}" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Overview</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Product Management</h4>
            <a href="{{ url('/admin/products') }}" class="nav-link">
                <i class="fas fa-box"></i>
                <span>All Products</span>
            </a>
            <a href="{{ url('/admin/addproduct') }}" class="nav-link">
                <i class="fas fa-plus-circle"></i>
                <span>Add Product</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">User Management</h4>
            <a href="{{ url('/admin/allusers') }}" class="nav-link">
                <i class="fas fa-users"></i>
                <span>All Users</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Orders</h4>
            <a href="{{ url('/admin/allorders') }}" class="nav-link">
                <i class="fas fa-shopping-cart"></i>
                <span>All Orders</span>
            </a>
        </div>
        
        <div class="nav-section">
            <h4 class="nav-section-title">Navigation</h4>
            <a href="{{ url('/') }}" class="nav-link">
                <i class="fas fa-home"></i>
                <span>Back to Site</span>
            </a>
            <a href="{{ url('/logout') }}" class="nav-link logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>