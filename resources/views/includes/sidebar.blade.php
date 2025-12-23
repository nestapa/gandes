<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/img/logo.jpg') }}" width="50" height="50" alt="logo">
        </a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/img/logo.jpg') }}" width="50" height="50" alt="logo">
        </a>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">Main Menu</li>
        <li class="{{ Route::is('dashboard') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-fire"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- sidebar admin  --}}
        @can('admin')
        <li class="menu-header">Administrator</li>
        <li class="{{ Route::is('user*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('user.index') }}">
                <i class="fas fa-users"></i>
                <span>Kelola User</span>
            </a>
        </li>

        <li class="{{ Route::is('blog*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('blog.index') }}">
                <i class="fas fa-newspaper"></i>
                <span>Kelola Blog</span>
            </a>
        </li>
        <li class="{{ Route::is('project*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('project.index') }}">
                <i class="fas fa-project-diagram"></i>
                <span>Kelola Proyek</span>
            </a>
        </li>
        <li class="{{ Route::is('service*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('service.index') }}">
                <i class="fas fa-concierge-bell"></i>
                <span>Kelola Layanan</span>
            </a>
        </li>
        <li class="{{ Route::is('company-profile*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('company-profile.index') }}">
                <i class="fas fa-building"></i>
                <span>Kelola Tentang Kami</span>
            </a>
        </li>
        <li class="{{ Route::is('team*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('team.index') }}">
                <i class="fas fa-users"></i>
                <span>Kelola Tim</span>
            </a>
        </li>
        <li class="{{ Route::is('testimonial*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('testimonial.index') }}">
                <i class="fas fa-quote-left"></i>
                <span>Kelola Testimoni</span>
            </a>
        </li>
        <li class="{{ Request::is('dashboard/contact*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('contact.index') }}">
                <i class="fas fa-envelope"></i>
                <span>Pesan Masuk</span>
            </a>
        </li>
        @endcan
    </ul>
</aside>