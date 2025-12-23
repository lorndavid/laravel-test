<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Wedding Guestbook</title>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; background: #f4f6f9; }
        .sidebar {
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 15px 20px; font-size: 1.1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #d4af37; color: white; }
        .main-content { margin-left: 250px; padding: 20px; transition: all 0.3s; }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
        .glass-header {
            background: white; box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            padding: 15px; border-radius: 10px; margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="sidebar d-flex flex-column p-3" id="sidebar">
        <h3 class="text-center mb-4 mt-2 fw-bold text-warning"><i class="fa-solid fa-rings-wedding"></i> មង្គលការ</h3>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                    <i class="fa-solid fa-home me-2"></i> ផ្ទាំងដើម
                </a>
            </li>
            <li>
                <a href="{{ url('/settings') }}" class="nav-link {{ request()->is('settings') ? 'active' : '' }}">
                    <i class="fa-solid fa-cog me-2"></i> ការកំណត់
                </a>
            </li>
        </ul>
        <div class="mt-auto p-2 text-center text-muted small">
            Version 1.0
        </div>
    </div>

    <div class="main-content" id="mainContent">
        <div class="d-md-none d-flex justify-content-between align-items-center mb-3">
            <button class="btn btn-dark" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
            <span class="fw-bold">Wedding App</span>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile Sidebar Toggle
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
    @stack('scripts')
</body>
</html>