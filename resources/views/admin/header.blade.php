<header class="ad-topbar">

    <button class="icon-btn d-lg-none" id="adBurger">
        <i class="fa-solid fa-bars"></i>
    </button>

    <div class="search">
        <i class="fa-solid fa-search"></i>

        <input type="text" placeholder="Search products, orders, patients...">
    </div>

    <div class="ms-auto d-flex align-items-center gap-2">

        <div class="dropdown">

            <button class="icon-btn position-relative" data-bs-toggle="dropdown">

                <i class="fa-regular fa-bell"></i>

                @if($unreadNotifications > 0)

                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                    {{ $unreadNotifications }}

                </span>

                @endif

            </button>

          <ul class="dropdown-menu dropdown-menu-end shadow" style="width:350px;">

    <li class="dropdown-header fw-bold">
        Notifications
    </li>

    @forelse($notifications as $notification)

        <li>
            <a href="{{ route('admin.notifications.read', $notification) }}"
               class="dropdown-item">

                <div class="fw-bold">
                    <i class="{{ $notification->icon }}"></i>
                    {{ $notification->title }}
                </div>

                <small class="text-muted d-block">
                    {{ $notification->message }}
                </small>

                <small class="text-secondary">
                    {{ $notification->created_at->diffForHumans() }}
                </small>

            </a>
        </li>

    @empty

        <li>
            <span class="dropdown-item">
                No Notifications
            </span>
        </li>

    @endforelse

    <li><hr class="dropdown-divider"></li>

    <li>
        <a href="{{ route('admin.notifications.index') }}"
           class="dropdown-item text-center fw-bold">
            View All Notifications
        </a>
    </li>

</ul>

        </div>


        <div class="user">

            <div class="avatar">
                GN
            </div>

            <div class="d-none d-md-block">

                <strong>
                    Dr. Ghouse Nazneen
                </strong>

                <small>
                    Administrator
                </small>

            </div>

        </div>

    </div>

</header>