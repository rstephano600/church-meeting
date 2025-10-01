<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Church Meeting System')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        :root {
            --primary: #4a6da7;
            --primary-dark: #3a5785;
            --secondary: #e9ecef;
            --accent: #6c757d;
            --light: #f8f9fa;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --sidebar-width: 250px;
            --sidebar-collapsed: 70px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            overflow-x: hidden;
        }
        
        .app-layout {
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
        }
        
        .sidebar.collapsed ~ .main-content {
            margin-left: var(--sidebar-collapsed);
            width: calc(100% - var(--sidebar-collapsed));
        }
        
        /* Content Area */
        .content-area {
            flex: 1;
            padding: 1.5rem;
            background-color: #f5f7fa;
        }
        
        .content-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        /* Role Badges */
        .role-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .role-admin {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
        }
        
        .role-chairperson {
            background: rgba(40, 167, 69, 0.1);
            color: var(--success);
        }
        
        .role-secretary {
            background: rgba(23, 162, 184, 0.1);
            color: var(--info);
        }
        
        .role-member {
            background: rgba(108, 117, 125, 0.1);
            color: var(--accent);
        }
        
        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }
        
        .welcome-card h2 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }
        
        .welcome-card p {
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        /* Mobile Overlay */
        .mobile-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .mobile-overlay.active {
            display: block;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar:not(.mobile-open) {
                width: var(--sidebar-collapsed);
                transform: translateX(0);
            }
            
            .sidebar:not(.mobile-open) .logo-text,
            .sidebar:not(.mobile-open) .menu-text {
                display: none;
            }
            
            .main-content {
                margin-left: var(--sidebar-collapsed);
                width: calc(100% - var(--sidebar-collapsed));
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .sidebar:not(.mobile-open) .logo-text,
            .sidebar:not(.mobile-open) .menu-text {
                display: block;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="app-layout" x-data="appLayout()">
        <!-- Mobile Overlay -->
        <div class="mobile-overlay" 
             x-show="mobileSidebar" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileSidebar = false">
        </div>
        
        <!-- Sidebar Partial -->
        @include('partials.sidebar')
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Header Partial -->
            @include('partials.header')
            
            <!-- Content Area -->
            <main class="content-area">
                @yield('content')
            </main>
            
            <!-- Footer Partial -->
            @include('partials.footer')
        </div>
    </div>

    <script>
        function appLayout() {
            return {
                sidebarOpen: window.innerWidth >= 768,
                mobileSidebar: false,
                
                init() {
                    // Handle window resize
                    window.addEventListener('resize', this.handleResize.bind(this));
                },
                
                handleResize() {
                    if (window.innerWidth >= 768) {
                        this.mobileSidebar = false;
                    } else {
                        this.sidebarOpen = false;
                    }
                },
                
                closeMobileSidebar() {
                    if (window.innerWidth < 768) {
                        this.mobileSidebar = false;
                    }
                }
            }
        }

        // Close mobile sidebar when clicking on a menu item
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        Alpine.store('appLayout').mobileSidebar = false;
                    }
                });
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>