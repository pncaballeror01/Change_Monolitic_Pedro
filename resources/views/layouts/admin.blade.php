<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Change.org</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        a { text-decoration: none; }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #ff3030 0%, #d92020 100%);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px;
            position: fixed;
            height: 100%;
            z-index: 100;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .logo-container { text-align: center; margin-bottom: 40px; font-weight: 800; font-size: 26px; letter-spacing: 1px; }
        .admin-profile { display: flex; flex-direction: column; align-items: center; gap: 10px; padding: 20px; background-color: rgba(255,255,255,0.1); border-radius: 10px; margin-bottom: 40px; border: 1px solid rgba(255,255,255,0.1); }
        .admin-avatar-icon { font-size: 50px; color: white; opacity: 0.9; }
        .admin-name { font-weight: 600; font-size: 16px; }
        .menu-header { font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 15px; opacity: 0.7; padding-left: 10px; }
        .nav-links { list-style: none; padding-left: 0; }
        .nav-links li { margin-bottom: 8px; }
        .nav-links a { color: white; display: flex; align-items: center; padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease; font-weight: 500; text-decoration: none; }
        .nav-links a:hover { background-color: rgba(255,255,255,0.15); transform: translateX(5px); color: white; }
        .nav-links a.active { background-color: white; color: #d92020; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .nav-links i { margin-right: 12px; width: 20px; text-align: center; }

        .main-content { margin-left: 260px; flex: 1; padding: 30px; width: calc(100% - 260px); }

        .top-bar { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 30px; }
        .search-container { position: relative; width: 350px; }
        .search-container i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; }
        .search-container input { width: 100%; padding: 12px 15px 12px 40px; border: 1px solid #eee; border-radius: 50px; background-color: #f8f9fa; font-size: 14px; transition: all 0.3s; outline: none; }
        .search-container input:focus { background-color: white; border-color: #ff3030; box-shadow: 0 0 0 3px rgba(255, 48, 48, 0.1); }
        .user-tools { display: flex; align-items: center; gap: 20px; }
        .user-badge { display: flex; align-items: center; gap: 12px; padding: 6px 15px; border-radius: 50px; background-color: #fff; border: 1px solid #f0f0f0; }
        .user-badge-icon { font-size: 24px; color: #555; }
        .user-badge-name { font-weight: 600; color: #333; font-size: 14px; }
        .btn-logout { background-color: #ffe5e5; color: #d92020; border: none; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; gap: 5px; }
        .btn-logout:hover { background-color: #ffcccc; }

        .btn-new { background-color: #007bff; color: white; padding: 10px 25px; border-radius: 6px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px rgba(0,123,255,0.2); transition: transform 0.2s; text-decoration: none; }
        .btn-new:hover { transform: translateY(-2px); box-shadow: 0 6px 10px rgba(0,123,255,0.3); color: white; }

        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 25px; overflow-x: auto; }
        .table-container table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 14px; }
        .table-container thead th { background-color: #f8f9fa; color: #666; font-weight: 700; padding: 15px; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; border-bottom: 2px solid #eee; text-align: left; }
        .table-container tbody td { padding: 15px; border-bottom: 1px solid #f1f1f1; vertical-align: middle; color: #444; }
        .table-container tbody tr:last-child td { border-bottom: none; }
        .table-container tbody tr:hover { background-color: #fcfcfc; }

        .action-btn { display: inline-flex; justify-content: center; align-items: center; width: 32px; height: 32px; border-radius: 8px; color: white; border: none; cursor: pointer; margin-right: 5px; transition: opacity 0.2s; text-decoration: none; }
        .action-btn:hover { opacity: 0.8; color: white; }

        .btn-edit { background-color: #00c09d; box-shadow: 0 2px 5px rgba(0,192,157,0.3); }
        .btn-delete { background-color: #ff6b6b; box-shadow: 0 2px 5px rgba(255,107,107,0.3); }
        .btn-approve { background-color: #28a745; box-shadow: 0 2px 5px rgba(40,167,69,0.3); }

        .col-img img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .pagination { margin-top: 20px; margin-bottom: 0; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo-container">change.org</div>
    <div class="admin-profile">
        <i class="fa-solid fa-circle-user admin-avatar-icon"></i>
        <span class="admin-name">{{ Auth::user()->name ?? 'Administrador' }}</span>
    </div>
    <div class="menu-header">Main Menu</div>
    <ul class="nav-links">
        <li><a href="{{ route('adminpetitions.index') }}" class="{{ request()->routeIs('adminpetitions.*') ? 'active' : '' }}"><i class="{{ request()->routeIs('adminpetitions.*') ? 'fa-solid' : 'fa-regular' }} fa-circle"></i> Petitions</a></li>
        <li><a href="{{ route('admincategories.index') }}" class="{{ request()->routeIs('admincategories.*') ? 'active' : '' }}"><i class="{{ request()->routeIs('admincategories.*') ? 'fa-solid' : 'fa-regular' }} fa-circle"></i> Categories</a></li>
        <li><a href="{{ route('adminusers.index') }}" class="{{ request()->routeIs('adminusers.*') ? 'active' : '' }}"><i class="{{ request()->routeIs('adminusers.*') ? 'fa-solid' : 'fa-regular' }} fa-circle"></i> Users</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="top-bar">
        <div class="search-container"><i class="fa-solid fa-magnifying-glass"></i><input type="text" placeholder="Search here..."></div>
        <div class="user-tools">
            <div class="user-badge"><i class="fa-solid fa-circle-user user-badge-icon"></i><span class="user-badge-name">{{ Auth::user()->name ?? 'Admin' }}</span></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Salir</button></form>
        </div>
    </div>

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
