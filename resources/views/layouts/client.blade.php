<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Client Dashboard | JasaKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --bg: #f9fafb;
            --text: #111827;
            --muted: #6b7280;
            --border: #e5e7eb;
            --card: #ffffff;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--card);
            border-right: 1px solid var(--border);
            padding: 24px;
            transition: all .3s ease;
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 40px;
        }

        .sidebar.collapsed .brand span {
            display: none;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            margin-bottom: 8px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--muted);
            font-weight: 500;
            transition: .2s;
        }

        .menu a i {
            min-width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .menu a.active,
        .menu a:hover {
            background: var(--primary);
            color: white;
        }

        .sidebar.collapsed .menu span {
            display: none;
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 70px;
            background: var(--card);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 24px;
        }

        .toggle-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .content {
            padding: 32px;
        }

        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,.05);
        }

        .logout {
            margin-top: 40px;
        }

        .logout button {
            width: 100%;
            background: #ef4444;
            border: none;
            padding: 12px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .sidebar.collapsed .logout span {
            display: none;
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR CLIENT -->
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fa-solid fa-briefcase"></i>
            <span>JasaKita</span>
        </div>

        <nav class="menu">
            <a href="{{ route('client.dashboard') }}" class="active">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
            <a href="#">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span>Cari Jasa</span>
            </a>
            <a href="#">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Pesanan Saya</span>
            </a>
            <a href="#">
                <i class="fa-solid fa-credit-card"></i>
                <span>Transaksi</span>
            </a>
            <a href="#">
                <i class="fa-solid fa-user"></i>
                <span>Profil</span>
            </a>
        </nav>

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <button class="toggle-btn" id="toggleSidebar">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="user">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>
                {{ auth()->user()->name }}
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>

    </div>
</div>

<script>
    document.getElementById('toggleSidebar')
        .addEventListener('click', () => {
            document.getElementById('sidebar')
                .classList.toggle('collapsed');
        });
</script>

</body>
</html>
