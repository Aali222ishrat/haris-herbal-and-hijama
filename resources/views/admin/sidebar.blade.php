<aside class="ad-sidebar" id="adSidebar">

    <div class="brand">
        <div class="mark">
            <i class="fa-solid fa-leaf"></i>
        </div>

        <div>
            <strong>Haris Herbal</strong>
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="d-flex flex-column py-2">

        {{-- ================= MAIN ================= --}}

        <div class="nav-label">
            MAIN
        </div>

        <a class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-gauge"></i>
            <span>Dashboard</span>
        </a>


        {{-- ================= PRODUCTS ================= --}}

        <div class="nav-label mt-3">
            PRODUCTS
        </div>

        <a class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            href="{{ route('admin.categories.index') }}">
            <i class="fa-solid fa-tags"></i>
            <span>Categories</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}"
            href="{{ route('admin.subcategories.index') }}">
            <i class="fa-solid fa-layer-group"></i>
            <span>Sub Categories</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
            href="{{ route('admin.products.index') }}">
            <i class="fa-solid fa-bag-shopping"></i>
            <span>Products</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.product-faqs*') ? 'active' : '' }}" href="{{ route('admin.product-faqs.index') }}">
            <i class="fa-solid fa-circle-question"></i>
            <span>Product FAQs</span>
        </a>

        
    <a class="nav-item {{ request()->routeIs('admin.product-faqs*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}"
       class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">

        <i class="fa-solid fa-star"></i>

        <span>Reviews</span>

    </a>


        <a class="nav-item {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}"
            href="{{ route('admin.inventory.index') }}">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Inventory</span>
        </a>


        {{-- ================= CLINIC ================= --}}

        <div class="nav-label mt-3">
            CLINIC
        </div>

        <li class="sidebar-item">
    <a  href="{{ route('admin.orders.index') }}"  class="nav-item {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"">
        <i class="fa-solid fa-cart-shopping"></i>
        <span>Orders</span>
    </a>
</li>

        <a class="nav-item {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"
            href="{{ route('admin.appointments.index') }}">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Appointments</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.hijama.*') ? 'active' : '' }}"
            href="{{ route('admin.hijama.index') }}">
            <i class="fa-solid fa-droplet"></i>
            <span>Hijama Bookings</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}"
            href="{{ route('admin.patients.index') }}">
            <i class="fa-solid fa-user-injured"></i>
            <span>Patients</span>
        </a>

        <li>
    <a class="nav-item {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}" href="{{ route('admin.clinic-payments.index') }}">
        <i class="fa-solid fa-money-bill-wave"></i>
        <span>Clinic Payments</span>
    </a>
</li>


        {{-- ================= SYSTEM ================= --}}

        <div class="nav-label mt-3">
            SYSTEM
        </div>

        <a class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
            href="{{ route('admin.reports.index') }}">
            <i class="fa-solid fa-chart-line"></i>
            <span>Reports</span>
        </a>

        <a class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
            href="{{ route('admin.settings.index') }}">
            <i class="fa-solid fa-gear"></i>
            <span>Settings</span>
        </a>

    </nav>

    <div class="sidebar-footer">

        v1.0 &middot;

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf

            <button type="submit" class="btn btn-link p-0 text-decoration-none" style="color:#a8d5b5;">
                Logout
            </button>

        </form>

    </div>

</aside>