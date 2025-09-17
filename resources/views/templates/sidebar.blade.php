        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="#" class="brand-link">
                    <img src={{ asset('assets/images/cat.jpg') }} alt="AdminLTE Logo"
                        class="brand-image opacity-75 shadow" />
                    <span class="brand-text fw-light">Tiki</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false" id="navigation">
                        <li class="nav-item">
                            <a href={{ route('home') }}
                                class="nav-link  text-white {{ request()->routeIs('home') ? 'bg-primary' : '' }}">
                                <i class="nav-icon bi bi-palette"></i>
                                <p>Home</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href={{ route('customer.index') }}
                                class="nav-link  text-white {{ request()->routeIs('customer.index') ? 'bg-primary' : '' }}">
                                <i class="nav-icon bi bi-palette"></i>
                                <p>Customer</p>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('users.index') ? 'menu-open' : '' }}  ">
                            <a href="#" class="nav-link text-white ">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>
                                    Settings
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item  {{ request()->routeIs('users.index') ? 'bg-primary' : '' }}">
                                    <a href={{ route('users.index') }} class="nav-link text-white">
                                        <i class="nav-icon bi bi-circle"></i>
                                        <p>User</p>
                                    </a>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>
