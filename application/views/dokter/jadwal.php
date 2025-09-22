<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tambah Jadwal</h2>
            <?= form_open('dokter/tambah_jadwal'); ?>
            <div class="space-y-4">
                <div>
                    <label class="block mb-1">Hari</label>
                    <select name="hari" class="w-full p-2 border rounded" required>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                        <option value="Minggu">Minggu</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full p-2 border rounded" required>
                </div>
                <div>
                    <label class="block mb-1">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full p-2 border rounded" required>
                </div>
                <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded transition-colors">Simpan Jadwal</button>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="p-4 font-semibold">Hari</th>
                            <th class="p-4 font-semibold">Jam Mulai</th>
                            <th class="p-4 font-semibold">Jam Selesai</th>
                            <th class="p-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($schedules as $schedule): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4"><?= $schedule->hari; ?></td>
                                <td class="p-4"><?= date('H:i', strtotime($schedule->jam_mulai)); ?></td>
                                <td class="p-4"><?= date('H:i', strtotime($schedule->jam_selesai)); ?></td>
                                <td class="p-4"><a href="<?= base_url('dokter/hapus_jadwal/' . $schedule->id); ?>" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-500 hover:text-red-700">Hapus</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>