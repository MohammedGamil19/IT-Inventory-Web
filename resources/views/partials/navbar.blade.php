<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- Left navbar links -->
<ul class="navbar-nav align-items-center">
    <!-- Menu Toggle -->
    <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#">
            <i class="fas fa-bars"></i>
        </a>
    </li>

    <!-- Company Logo -->
    <li class="nav-item ml-2">
        <a href="{{ route('dashboard') }}" class="nav-link p-0 d-flex align-items-center">
            <img
                src="{{ asset('images/pamin-logo-no-bg.png') }}"
                alt="Company Logo"
                style="height:32px; width:auto;"
            >
        </a>
    </li>
</ul>


    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user"></i>
                <span class="ml-1">{{ auth()->user()->name }}</span>
            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <!-- User Info -->
                <div class="dropdown-item text-center text-muted">
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small>{{ ucfirst(auth()->user()->role->name) }}</small>
                </div>

                <div class="dropdown-divider"></div>

                <!-- Profile -->
                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                    <i class="fas fa-user-cog mr-2"></i> My Profile
                </a>

                <!-- Logout -->
                <a href="#"
                   class="dropdown-item text-danger"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>

                <form id="logout-form"
                      action="{{ route('logout') }}"
                      method="POST"
                      class="d-none">
                    @csrf
                </form>
            </div>

<!-- Notifications Dropdown -->
<li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>

        @if($notifications->count())
            <span class="badge badge-danger navbar-badge">
                {{ $notifications->count() }}
            </span>
        @endif
    </a>

    <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg">

        <span class="dropdown-item dropdown-header">
            {{ $notifications->count() }} Notifications
        </span>

        <div class="dropdown-divider"></div>

        @forelse($notifications as $log)
            <a href="{{ route('assets.logs', $log->asset_id) }}" class="dropdown-item">
                <i class="fas fa-history mr-2 text-info"></i>
                {{ ucfirst($log->action) }}<br>
                <small class="text-muted">
                    {{ $log->created_at->diffForHumans() }}
                </small>
            </a>
            <div class="dropdown-divider"></div>
        @empty
            <span class="dropdown-item text-center text-muted">
                No notifications
            </span>
        @endforelse
    </div>
</li>
    </li>
     </ul>
</nav>
