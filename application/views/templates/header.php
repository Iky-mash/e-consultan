<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - E-Konsultan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom scrollbar (optional) */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

<nav class="bg-white shadow-md sticky top-0 z-50">
  <div class="container mx-auto px-4">
    <div class="flex justify-between items-center py-4">
      <a class="text-2xl font-bold text-teal-600" href="<?= base_url('pasien'); ?>">E-Konsultan</a>
      
      <div class="hidden md:flex items-center space-x-8">
        <a href="<?= base_url('pasien/cari_dokter'); ?>" class="text-gray-600 hover:text-teal-600 transition duration-300">Cari Dokter</a>
        <a href="<?= base_url('pasien/riwayat'); ?>" class="text-gray-600 hover:text-teal-600 transition duration-300">Riwayat Janji Temu</a>
        <a href="<?= base_url('auth/logout'); ?>" class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition duration-300">Logout</a>
      </div>

      <div class="md:hidden">
        <button id="mobile-menu-button" class="text-gray-600 hover:text-teal-600 focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>
      </div>
    </div>
  </div>
  <div id="mobile-menu" class="md:hidden hidden px-4 pt-2 pb-4 space-y-2 bg-white border-t">
    <a href="<?= base_url('pasien/cari_dokter'); ?>" class="block text-gray-600 hover:bg-teal-50 rounded-md px-3 py-2">Cari Dokter</a>
    <a href="<?= base_url('pasien/riwayat'); ?>" class="block text-gray-600 hover:bg-teal-50 rounded-md px-3 py-2">Riwayat Janji Temu</a>
    <a href="<?= base_url('auth/logout'); ?>" class="block bg-red-500 text-white text-center font-semibold mt-2 px-4 py-2 rounded-lg shadow-sm">Logout</a>
  </div>
</nav>

<main class="container mx-auto p-4 md:p-6 lg:p-8">