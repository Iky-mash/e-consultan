<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">Janji Temu Mendatang</div>
            <div class="text-3xl font-bold text-gray-800"><?= $janji_dijadwalkan; ?></div>
        </div>
        <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
        <div>
            <div class="text-sm font-medium text-gray-500">Total Seluruh Janji Temu</div>
            <div class="text-3xl font-bold text-gray-800"><?= $janji_total; ?></div>
        </div>
        <div class="bg-green-100 text-green-600 p-3 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
        </div>
    </div>
</div>