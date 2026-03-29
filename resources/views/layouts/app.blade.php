<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'ERP') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Custom App Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    @stack('styles')
</head>
<body>
    <div class="layout-container">
        @auth
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-container">
            <!-- Logo -->
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i data-lucide="zap" class="sidebar-logo-icon"></i>
                    <span class="sidebar-logo-text">ERP v2</span>
                </div>
                <button id="sidebar-toggle" class="sidebar-toggle-btn">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="sidebar-nav">
                @php
                    $menuItems = \App\Helpers\MenuHelper::getMenuItems();
                @endphp

                @foreach($menuItems as $item)
                    @if(isset($item['submenu']) && count($item['submenu']) > 0)
                        <!-- Menu com submenu -->
                        <div class="sidebar-menu-group">
                            <button class="sidebar-menu-item sidebar-menu-toggle" data-submenu="{{ $item['id'] }}">
                                <div class="sidebar-menu-icon">
                                    <i data-lucide="{{ $item['icon'] ?? 'circle' }}" class="w-5 h-5"></i>
                                </div>
                                <span class="sidebar-menu-text">{{ $item['name'] }}</span>
                                <i data-lucide="chevron-down" class="sidebar-chevron"></i>
                            </button>
                            
                            <div class="sidebar-submenu" id="submenu-{{ $item['id'] }}">
                                @foreach($item['submenu'] as $subitem)
                                    <a href="{{ route($subitem['route']) }}" class="sidebar-submenu-item {{ request()->routeIs($subitem['route'] . '*') ? 'active' : '' }}">
                                        <i data-lucide="{{ $subitem['icon'] ?? 'circle' }}" class="w-4 h-4"></i>
                                        <span>{{ $subitem['name'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <!-- Menu simples -->
                        <a href="{{ route($item['route']) }}" class="sidebar-menu-item {{ request()->routeIs($item['route'] . '*') ? 'active' : '' }}">
                            <div class="sidebar-menu-icon">
                                <i data-lucide="{{ $item['icon'] ?? 'circle' }}" class="w-5 h-5"></i>
                            </div>
                            <span class="sidebar-menu-text">{{ $item['name'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <!-- User Profile -->
            <div class="sidebar-footer">
                <div class="sidebar-user-profile">
                    <div class="sidebar-user-avatar">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </div>
                    <div class="sidebar-user-info">
                        <span class="sidebar-user-name">{{ Auth::user()->name ?? 'Usuário' }}</span>
                        <span class="sidebar-user-role">Administrador</span>
                    </div>
                </div>
            </div>
        </aside>
        @endauth

        <!-- Main Content -->
        <main id="main-content" class="main-content {{ Auth::guest() ? 'full-width' : '' }}">
            @auth
            <!-- Top Navigation Bar -->
            <header class="top-navbar">
                <div class="navbar-left">
                    <button id="mobile-sidebar-toggle" class="mobile-sidebar-toggle">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="navbar-title">@yield('title', 'Dashboard')</h1>
                </div>
                
                <div class="navbar-right">
                    <!-- Notifications -->
                    <button class="navbar-icon-btn">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    
                    <!-- User Menu -->
                    <div class="user-menu-dropdown">
                        <button class="user-menu-trigger">
                            <div class="user-avatar">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <span class="user-name">{{ Auth::user()->name ?? 'Usuário' }}</span>
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        
                        <div class="user-menu-content">
                            <a href="#" class="user-menu-item">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span>Perfil</span>
                            </a>
                            <a href="{{ route('system.settings.index') }}" class="user-menu-item">
                                <i data-lucide="settings" class="w-4 h-4"></i>
                                <span>Configurações</span>
                            </a>
                            <div class="user-menu-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="user-menu-item logout-btn">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>Sair</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            @endauth

            <!-- Page Content -->
            <div class="page-content {{ Auth::guest() ? 'no-padding' : '' }}">
                <!-- Session Messages -->
                @if(session('success'))
                    <div class="alert alert-success">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        <span>{{ session('success') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                        <span>{{ session('error') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        <span>{{ session('warning') }}</span>
                        <button class="alert-close" onclick="this.parentElement.remove()">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif

                <!-- Main Content Area -->
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    
    <script>
        // Configure Axios
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        axios.defaults.baseURL = '{{ url('/') }}';

        // Initialize Lucide icons
        lucide.createIcons();

        // Sidebar functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const mobileSidebarToggle = document.getElementById('mobile-sidebar-toggle');
            const mainContent = document.getElementById('main-content');

            // Toggle sidebar
            function toggleSidebar() {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('sidebar-collapsed');
                
                // Save state
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }

            // Load saved state
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('sidebar-collapsed');
            }

            // Event listeners
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }
            
            if (mobileSidebarToggle) {
                mobileSidebarToggle.addEventListener('click', toggleSidebar);
            }

            // Submenu functionality
            const menuToggles = document.querySelectorAll('.sidebar-menu-toggle');
            menuToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const submenuId = this.getAttribute('data-submenu');
                    const submenu = document.getElementById('submenu-' + submenuId);
                    const chevron = this.querySelector('.sidebar-chevron');
                    
                    if (submenu) {
                        // Close other submenus
                        document.querySelectorAll('.sidebar-submenu.open').forEach(otherSubmenu => {
                            if (otherSubmenu !== submenu) {
                                otherSubmenu.classList.remove('open');
                                const otherToggle = document.querySelector(`[data-submenu="${otherSubmenu.id.replace('submenu-', '')}"]`);
                                if (otherToggle) {
                                    const otherChevron = otherToggle.querySelector('.sidebar-chevron');
                                    if (otherChevron) {
                                        otherChevron.style.transform = 'rotate(0deg)';
                                    }
                                }
                            }
                        });
                        
                        // Toggle current submenu
                        submenu.classList.toggle('open');
                        chevron.style.transform = submenu.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)';
                    }
                });
            });

            // Auto-open submenu with active item
            const activeSubmenuItem = document.querySelector('.sidebar-submenu-item.active');
            if (activeSubmenuItem) {
                const parentSubmenu = activeSubmenuItem.closest('.sidebar-submenu');
                if (parentSubmenu) {
                    parentSubmenu.classList.add('open');
                    const submenuId = parentSubmenu.id.replace('submenu-', '');
                    const toggle = document.querySelector(`[data-submenu="${submenuId}"]`);
                    if (toggle) {
                        const chevron = toggle.querySelector('.sidebar-chevron');
                        if (chevron) {
                            chevron.style.transform = 'rotate(180deg)';
                        }
                    }
                }
            }

            // User menu dropdown
            const userMenuTrigger = document.querySelector('.user-menu-trigger');
            const userMenuContent = document.querySelector('.user-menu-content');
            
            if (userMenuTrigger && userMenuContent) {
                userMenuTrigger.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenuContent.classList.toggle('show');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    userMenuContent.classList.remove('show');
                });
            }
        });

        // Utility functions
        function showAlert(message, type = 'success') {
            const alertContainer = document.createElement('div');
            alertContainer.className = `alert alert-${type}`;
            alertContainer.innerHTML = `
                <i data-lucide="${type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'alert-triangle'}" class="w-5 h-5"></i>
                <span>${message}</span>
                <button class="alert-close" onclick="this.parentElement.remove()">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            `;
            
            const pageContent = document.querySelector('.page-content');
            if (pageContent) {
                pageContent.insertBefore(alertContainer, pageContent.firstChild);
                lucide.createIcons();
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    if (alertContainer.parentNode) {
                        alertContainer.remove();
                    }
                }, 5000);
            }
        }

        function formatCurrency(value) {
            return new Intl.NumberFormat('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            }).format(value);
        }

        function formatDate(date) {
            return new Intl.DateTimeFormat('pt-BR').format(new Date(date));
        }

        function showLoading() {
            // Implementation for loading indicator
        }

        function hideLoading() {
            // Implementation for hiding loading indicator
        }
    </script>

    @stack('scripts')
</body>
</html>