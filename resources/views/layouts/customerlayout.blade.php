<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Customer Panel</title>

        <!-- Fonts -->

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.css" rel="stylesheet">
        

        <!-- DataTables Bootstrap 5 CSS -->
        <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

        
        <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

        <style>
            body { display: flex; margin: 0; }
            .sidebar {
            width: 250px; transition: all 0.3s;
            background-color: #3970c4; height: 100vh; color: white;
            overflow: hidden; position: fixed; top:0; left:0; z-index:1050;
            }
            .sidebar.collapsed { width: 70px; }
            @media (max-width:768px){
            .sidebar { left:-250px; }
            .sidebar.active { left:0; }
            .main-content { margin-left:0!important; }
            }
            .sidebar .brand { text-align: center; padding:15px 0; }
            .sidebar ul { list-style:none; padding:0; margin:0; }
            .sidebar ul a li { padding:12px 20px; display:flex; align-items:center; gap:10px; white-space:nowrap; }
            .sidebar ul a li i { min-width:25px; text-align:center; }
            .sidebar.collapsed ul a li span { display:none; }
            .main-content { margin-left:250px; transition:margin-left 0.3s; width:100%; }
            .collapsed ~ .main-content { margin-left:70px; }
            .topbar { background:#446494; padding:10px; display:flex; justify-content:space-between; align-items:center; color:white; position:sticky; top:0; z-index:1100; }
            .modal {
                z-index: 1101 !important;
            }
        </style>

        @yield('style')
    </head>
    <body class="font-sans antialiased dark:bg-black dark:text-white/50">
        <div class="sidebar" id="sidebar">
            <div class="brand"><img src="{{ asset('images/logo.jpg') }}" height="36" width="36"></div>
            <ul>
                <a href="{{ route('products.index') }}" class="text-white text-decoration-none">
                    <li><i class="bi bi-speedometer2"></i><span>Products</span></li>
                </a>
                <a href="{{ route('orders.index') }}" class="text-white text-decoration-none">
                    <li><i class="bi bi-speedometer2"></i><span>Orders</span></li>
                </a>
            </ul>
        </div>

        <div class="main-content">
            <div class="topbar">
                <button class="btn btn-light" id="toggleBtn"><i class="bi bi-list"></i></button>
                
                <div class="dropdown">
                <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('images/profileimage.jpeg') }}" alt="profile" width="35" height="35" class="rounded-circle me-2">
                    <span class="d-none d-sm-inline">
                        @if (Auth::guard('customer')->check() && Auth::guard('customer')->user())
                            {{ Auth::guard('customer')->user()->name }} (Customer)
                        @else
                            Guest User (Admin)
                        @endif
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
                </div>
            </div>
            <div class="container mt-4">

                {{-- ✅ Error / Success Messages --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

        <!-- DataTables core JS -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

        <!-- DataTables Bootstrap 5 JS -->
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
        
        @yield('script')

        <script>
            const toggleBtn=document.getElementById("toggleBtn");
            const sidebar=document.getElementById("sidebar");
            toggleBtn.addEventListener("click",()=>{
                if(window.innerWidth<=768){ sidebar.classList.toggle("active"); }
                else{ sidebar.classList.toggle("collapsed"); }
            });

            async function registerPush() {
                if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;

                // Register the service worker
                const reg = await navigator.serviceWorker.register('/sw.js');

                // Request permission for notifications
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') return;

                // Subscribe to push notifications
                const sub = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array("{{ config('webpush.vapid.public') }}")
                });

                // Send subscription to server
                await fetch('/api/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(sub)
                });
            }

            // Helper function to convert VAPID key
            function urlBase64ToUint8Array(base64String) {
                const padding = '='.repeat((4 - base64String.length % 4) % 4);
                const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
                const rawData = window.atob(base64);
                return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
            }

            // Call registerPush when page loads
            registerPush();
        </script>

    </body>
</html>
