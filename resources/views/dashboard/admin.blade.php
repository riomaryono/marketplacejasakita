<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - JasaKita</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --primary-color: #4F46E5;
    --primary-dark: #4338ca;
    --secondary-color: #10B981;
    --text-dark: #1F2937;
    --text-gray: #6B7280;
    --bg-light: #F9FAFB;
    --white: #FFFFFF;
    --border-color: #E5E7EB;
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
    --radius: 8px;
    --container-width: 1200px;
}
* {margin:0; padding:0; box-sizing:border-box;}
body {font-family:'Poppins',sans-serif; background: var(--bg-light); color: var(--text-dark);}
a {text-decoration:none; color: inherit; transition:0.3s;}
h1,h2,h3,h4,h5,h6 {color: var(--text-dark);}
.container {max-width: var(--container-width); margin:0 auto; padding:20px;}

/* --- SIDEBAR --- */
.sidebar {
    width: 250px;
    background: var(--primary-color);
    height: 100vh;
    position: fixed;
    top:0; left:0;
    color: #fff;
    display: flex;
    flex-direction: column;
}
.sidebar h2 {text-align:center; padding:1.5rem 0; font-size:1.5rem; border-bottom:1px solid rgba(255,255,255,0.2);}
.sidebar a {padding:1rem 1.5rem; display:block; color: rgba(255,255,255,0.8); margin: 4px 0; border-radius: var(--radius);}
.sidebar a:hover, .sidebar a.active {background: var(--primary-dark); color:#fff;}

/* --- MAIN CONTENT --- */
.main-content {margin-left:250px; padding:2rem;}
.topbar {display:flex; justify-content:space-between; align-items:center; margin-bottom:2rem;}
.topbar h1 {font-size:1.5rem;}
.topbar .user-info {font-weight:500; color:var(--primary-color);}

/* --- STAT CARDS --- */
.cards {display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; margin-bottom:2rem;}
.card {background: #fff; padding:1.5rem; border-radius: var(--radius); box-shadow: var(--shadow-md); transition: transform 0.3s, box-shadow 0.3s;}
.card:hover {transform: translateY(-5px); box-shadow:0 10px 15px rgba(0,0,0,0.1);}
.card h3 {font-size:1rem; color: var(--text-gray); margin-bottom:0.5rem;}
.card p {font-size:1.5rem; font-weight:600; color: var(--text-dark);}

/* --- TABLE --- */
table {width:100%; border-collapse: collapse; background:#fff; border-radius: var(--radius); overflow:hidden; box-shadow: var(--shadow-md);}
th, td {padding:0.75rem 1rem; text-align:left; border-bottom:1px solid var(--border-color);}
th {background: var(--bg-light); color: var(--text-gray); font-weight:600;}
tr:hover {background: #F3F4F6;}
.role-badge {padding:2px 8px; border-radius:4px; font-size:0.75rem; color:#fff; font-weight:600;}
.role-admin {background: var(--primary-color);}
.role-client {background: var(--secondary-color);}
.role-freelancer {background:#F59E0B;}

/* --- BUTTONS --- */
.btn {padding:6px 12px; border:none; border-radius:6px; cursor:pointer; transition:0.3s; font-weight:500;}
.btn-primary {background:var(--primary-color); color:#fff;}
.btn-primary:hover {background: var(--primary-dark);}
.btn-outline {background:transparent; border:2px solid var(--primary-color); color: var(--primary-color);}
.btn-outline:hover {background:var(--primary-color); color:#fff;}

/* --- FILTER BUTTONS --- */
.filter-btns {margin-bottom:1rem; display:flex; gap:1rem;}
.filter-btns button {padding:6px 12px; border-radius:6px; border:1px solid var(--border-color); background:#fff; cursor:pointer; transition:0.3s;}
.filter-btns button.active, .filter-btns button:hover {background:var(--primary-color); color:#fff; border-color:var(--primary-color);}

/* --- RESPONSIVE --- */
@media(max-width:768px){.sidebar{width:200px;} .main-content{margin-left:200px;}}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>JasaKita Admin</h2>
    <a href="{{ route('admin.dashboard') }}" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
    <a href="#"><i class="fa-solid fa-users"></i> Users</a>
    <a href="#"><i class="fa-solid fa-briefcase"></i> Services</a>
    <a href="#" id="btnLogout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h1>Dashboard</h1>
        <div class="user-info">Halo, {{ auth()->user()->name }}</div>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Total Users</h3>
            <p>{{ \App\Models\User::count() }}</p>
        </div>
        <div class="card">
            <h3>Freelancers</h3>
            <p>{{ \App\Models\User::where('role','freelancer')->count() }}</p>
        </div>
        <div class="card">
            <h3>Clients</h3>
            <p>{{ \App\Models\User::where('role','client')->count() }}</p>
        </div>
        <div class="card">
            <h3>Services</h3>
            <p>{{ \App\Models\Service::count() }}</p>
        </div>
    </div>

    <h2>Daftar User</h2>
    <div class="filter-btns">
        <button class="filter-btn active" data-role="all">Semua</button>
        <button class="filter-btn" data-role="admin">Admin</button>
        <button class="filter-btn" data-role="freelancer">Freelancer</button>
        <button class="filter-btn" data-role="client">Client</button>
    </div>

    <table id="userTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\User::all() as $index => $user)
            <tr data-role="{{ $user->role }}">
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td><span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <button class="btn btn-outline btn-view" data-id="{{ $user->id }}">View</button>
                    <button class="btn btn-primary btn-edit" data-id="{{ $user->id }}">Edit</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Logout Form (POST) -->
<form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

<script>
// Logout Button
document.getElementById('btnLogout').addEventListener('click', function(){
    if(confirm('Apakah Anda yakin ingin logout?')){
        document.getElementById('logoutForm').submit();
    }
});

// Filter Users by Role
const filterBtns = document.querySelectorAll('.filter-btn');
const userRows = document.querySelectorAll('#userTable tbody tr');

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const role = btn.dataset.role;
        userRows.forEach(row => {
            row.style.display = (role === 'all' || row.dataset.role === role) ? '' : 'none';
        });
    });
});

// Action Buttons (View/Edit)
document.querySelectorAll('.btn-view').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        alert('View user ID: ' + id); // Bisa diganti modal
    });
});
document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        window.location.href = '/admin/users/' + id + '/edit'; // Sesuaikan route
    });
});
</script>

</body>
</html>
