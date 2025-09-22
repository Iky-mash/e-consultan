<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tambah Spesialisasi</h2>
            <?= form_open('admin/spesialisasi'); ?>
            <div class="mb-4">
                <label for="nama" class="block mb-1">Nama Spesialisasi</label>
                <input type="text" name="nama_spesialisasi" class="w-full p-2 border rounded" required>
                <?= form_error('nama_spesialisasi', '<small class="text-red-500">', '</small>'); ?>
            </div>
            <button type="submit" class="w-full bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded transition-colors">Simpan</button>
            <?= form_close(); ?>
        </div>
    </div>
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="p-4 font-semibold">Nama Spesialisasi</th>
                            <th class="p-4 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($specializations as $spec): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="p-4"><?= $spec->nama_spesialisasi; ?></td>
                                <td class="p-4">
                                    <a href="<?= base_url('admin/hapus_spesialisasi/' . $spec->id); ?>" onclick="return confirm('Yakin ingin menghapus?')" class="text-red-500 hover:text-red-700">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>