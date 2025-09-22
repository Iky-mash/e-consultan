<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2 space-y-8">
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h1 class="text-3xl font-bold text-gray-900"><?= $doctor->nama_lengkap; ?></h1>
            <p class="text-xl font-semibold text-teal-600 mt-1"><?= $doctor->nama_spesialisasi; ?></p>
            <p class="text-sm text-gray-500 mt-2">No. STR: <?= $doctor->nomor_str; ?></p>
            <hr class="my-4">
            <!-- <h3 class="text-lg font-semibold mb-2">Deskripsi</h3>
            <p class="text-gray-600 leading-relaxed"><?= nl2br($doctor->deskripsi); ?></p> -->
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Jadwal Praktek</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 font-semibold">Hari</th>
                            <th class="p-3 font-semibold">Jam Mulai</th>
                            <th class="p-3 font-semibold">Jam Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($schedules as $schedule): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-3"><?= $schedule->hari; ?></td>
                                <td class="p-3"><?= date('H:i', strtotime($schedule->jam_mulai)); ?></td>
                                <td class="p-3"><?= date('H:i', strtotime($schedule->jam_selesai)); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-xl shadow-lg sticky top-24">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Buat Janji Temu</h2>

            <?php if ($this->session->flashdata('message')): ?>
                <div class="mb-4 p-4 text-sm text-red-700 bg-red-100 rounded-lg">
                    <?= $this->session->flashdata('message'); ?>
                </div>
            <?php endif; ?>

            <?= form_open('pasien/buat_janji'); ?>
            <input type="hidden" name="dokter_id" value="<?= $doctor->dokter_id; ?>">

            <div class="space-y-4">
                <div>
                    <label for="jadwal_id" class="block font-semibold mb-1">Pilih Jadwal</label>
                    <select name="jadwal_id" id="jadwal_id" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500" required>
                        <option value="">-- Pilih Hari & Jam --</option>
                        <?php foreach ($schedules as $schedule): ?>
                            <option value="<?= $schedule->id; ?>"><?= $schedule->hari . ' (' . date('H:i', strtotime($schedule->jam_mulai)) . ' - ' . date('H:i', strtotime($schedule->jam_selesai)) . ')'; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="tanggal_temu" class="block font-semibold mb-1">Pilih Tanggal</label>
                    <input type="date" name="tanggal_temu" id="tanggal_temu" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500" required>
                </div>
                <div>
                    <label for="keluhan" class="block font-semibold mb-1">Keluhan Anda</label>
                    <textarea name="keluhan" id="keluhan" rows="4" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500" placeholder="Jelaskan keluhan Anda secara singkat..." required></textarea>
                </div>
                <div>
                    <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-bold py-3 px-4 rounded-lg shadow-sm transition duration-300">
                        Kirim Permintaan Janji Temu
                    </button>
                </div>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>