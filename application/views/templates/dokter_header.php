<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> | Dokter Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen bg-gray-100">
    <aside id="sidebar" class="w-64 bg-gray-800 text-white p-6 fixed lg:relative -translate-x-full lg:translate-x-0 transition-transform duration-300 z-20">
        <h2 class="text-2xl font-bold mb-8">Dokter Panel</h2>
        <nav class="space-y-2">
            <a href="<?= base_url('dokter'); ?>" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition-colors <?= ($this->uri->segment(2) == '') ? 'bg-indigo-600' : '' ?>">
                Dashboard
            </a>
            <a href="<?= base_url('dokter/jadwal'); ?>" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition-colors <?= ($this->uri->segment(2) == 'jadwal') ? 'bg-indigo-600' : '' ?>">
                Kelola Jadwal
            </a>
            <a href="<?= base_url('dokter/janji_temu'); ?>" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition-colors <?= ($this->uri->segment(2) == 'janji_temu') ? 'bg-indigo-600' : '' ?>">
                Janji Temu Pasien
            </a>
            <a href="<?= base_url('dokter/profil'); ?>" class="flex items-center p-3 rounded-lg hover:bg-gray-700 transition-colors <?= ($this->uri->segment(2) == 'profil') ? 'bg-indigo-600' : '' ?>">
                Profil Saya
            </a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col">
        <header class="bg-white shadow-md p-4 flex justify-between items-center">
             <button id="sidebar-toggle" class="lg:hidden text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
            <h1 class="text-xl font-semibold text-gray-700"><?= $title; ?></h1>
            <a href="<?= base_url('auth/logout'); ?>" class="text-sm text-red-500 hover:text-red-700">Logout</a>
        </header>

        <main class="flex-1 p-6 lg:p-8 overflow-y-auto">