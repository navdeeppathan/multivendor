<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('vendor.dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15" style="color:black">
            <i class="fas fa-store"></i>
        </div>
        <div class="sidebar-brand-text mx-3" style="color:black">Vendor Panel</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="{{ route('vendor.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Vendor Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    {{-- Products --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#productCollapse" aria-expanded="true">
            <i class="fas fa-cubes"></i>
            <span>Products</span>
        </a>
        <div id="productCollapse" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manage Products:</h6>
                <a class="collapse-item" href="{{ route('vendor.products.index') }}">My Products</a>
                <a class="collapse-item" href="{{ route('vendor.products.create') }}">Add Product</a>
            </div>
        </div>
    </li>

    {{-- Orders --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('vendor.orders.index') }}">
            <i class="fas fa-shopping-cart"></i>
            <span>Orders</span></a>
    </li>

    <hr class="sidebar-divider">

    {{-- Profile --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('vendor.profile') }}">
            <i class="fas fa-user"></i>
            <span>My Profile</span></a>
    </li>

</ul>
