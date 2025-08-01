<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background: #f4f4f4;
        }

        .sidebar {
            position: fixed;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #2f3e46;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 15px 20px;
            border-bottom: 1px solid #3c4b53;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar ul li a i {
            margin-right: 10px;
        }

        .sidebar ul li:hover {
            background: #3c4b53;
        }

        .main {
            margin-left: 250px;
            padding: 20px;
        }

        .topbar {
            background: #1c2b33;
            color: white;
            padding: 15px 20px;
            font-size: 20px;
        }

        .content {
            margin-top: 20px;
        }

        a.logout {
            color: red;
            font-weight: bold;
            margin-left: 20px;
        }

    </style>
</head>
<body>

    <div class="sidebar">
        <h2><i class="fas fa-user-circle"></i> Admin</h2>
        <ul>
            <li><a href="/dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="/tambah-data"><i class="fas fa-user-plus"></i> Tambah Data</a></li>
            <li><a href="/absensi"><i class="fas fa-clipboard-check"></i> Absensi</a></li>
            <li><a href="/rekap-absensi"><i class="fas fa-file-alt"></i> Rekap Absensi</a></li>
            <li><a href="/profil-admin"><i class="fas fa-user-cog"></i> Profil Admin</a></li>
            <li><a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            Selamat Datang di Dashboard Admin
        </div>

        <div class="content">
            <p>Silakan pilih menu di sebelah kiri.</p>
        </div>
    </div>

</body>
</html>
