<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Artikel Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar shadow-sm">
        <div class="sidebar-brand">
            <div class="sidebar-logo">SISTEM</div>
            <div class="sidebar-title">ARTIKEL</div>
        </div>
        <div class="sidebar-user">
            <div class="sidebar-avatar">A</div>
            <div>
                <div class="sidebar-user-name">Admin</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a class="sidebar-link <?= ($page === 'home' ? 'active' : '') ?>" href="index.php?page=home">Dashboard</a>
            <a class="sidebar-link <?= ($page === 'tambah' ? 'active' : '') ?>" href="index.php?page=tambah">Tambah Artikel</a>
            <a class="sidebar-link <?= ($page === 'artikel' ? 'active' : '') ?>" href="index.php?page=artikel">Data Artikel</a>
            <a class="sidebar-link text-danger" href="index.php?page=logout">Logout</a>
        </nav>
    </aside>
    <main class="app-content">
        <header class="app-header shadow-sm">
            <div class="header-title">Sistem Manajemen Artikel Mahasiswa</div>
        </header>
        <div class="app-body container-fluid py-4">
