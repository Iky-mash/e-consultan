<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">Total Dokter</div>
            <div class="text-3xl font-bold text-gray-800"><?= $total_dokter; ?></div>
        </div>
        <div class="bg-teal-100 text-teal-600 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">Total Pasien</div>
            <div class="text-3xl font-bold text-gray-800"><?= $total_pasien; ?></div>
        </div>
        <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2z" />
            </svg>
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">Total Janji Temu</div>
            <div class="text-3xl font-bold text-gray-800"><?= $total_janji; ?></div>
        </div>
        <div class="bg-indigo-100 text-indigo-600 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>
</div>