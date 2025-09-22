<h1 class="text-3xl font-bold text-gray-800 mb-6">Temukan Dokter Anda</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($doctors)): ?>
        <div class="col-span-full bg-white p-6 rounded-lg shadow-md text-center">
            <p class="text-gray-500">Belum ada dokter yang tersedia saat ini.</p>
        </div>
    <?php else: ?>
        <?php foreach ($doctors as $doctor): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-1 transition-transform duration-300">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900"><?= $doctor->nama_lengkap; ?></h2>
                    <p class="text-md font-semibold text-teal-600 mt-1"><?= $doctor->nama_spesialisasi; ?></p>
                    <!-- <p class="text-gray-600 mt-4 h-20 overflow-hidden">
                        <?= substr($doctor->deskripsi ?? '', 0, 120); ?>
                    </p> -->
                    <div class="mt-6">
                        <a href="<?= base_url('pasien/detail_dokter/' . $doctor->dokter_id); ?>" class="w-full text-center bg-teal-500 hover:bg-teal-600 text-white font-semibold px-4 py-2 rounded-lg shadow-sm transition duration-300 inline-block">
                            Lihat Detail & Jadwal
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>