<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Dashboard | JasaKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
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
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 40px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 8px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--muted);
            font-weight: 500;
            transition: all .2s ease;
        }

        .menu a.active,
        .menu a:hover {
            background: var(--primary);
            color: #fff;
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
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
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
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .content {
            padding: 32px;
        }

        /* CARD */
        .card {
            background: var(--card);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,.05);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 24px;
        }

        .stat h4 {
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 8px;
        }

        .stat h2 {
            margin: 0;
            font-size: 32px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 14px;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            background: #dcfce7;
            color: #166534;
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
    </style>
</head>
<body>

<div class="app">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="brand">JasaKita</div>

        <nav class="menu">
            <a href="{{ route('freelancer.dashboard') }}" class="active">
                <i class="fa-solid fa-grid"></i> Dashboard
            </a>
            <a href="#"><i class="fa-solid fa-briefcase"></i> Jasa Saya</a>
            <a href="#"><i class="fa-solid fa-plus"></i> Tambah Jasa</a>
            <a href="#"><i class="fa-solid fa-receipt"></i> Pesanan</a>
            <a href="#"><i class="fa-solid fa-user"></i> Profil</a>
        </nav>

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>Logout</button>
            </form>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="main">

        <div class="topbar">
            <strong>Dashboard Freelancer</strong>
            <div class="user">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                {{ auth()->user()->name }}
            </div>
        </div>

        <div class="content">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>
