<div class="bg-white p-6 rounded-xl shadow-md mb-8">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Tambah Dokter Baru</h2>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p class="font-bold">Error</p>
            <p><?= $this->session->flashdata('error'); ?></p>
        </div>
    <?php endif; ?>
    <?= form_open('admin/tambah_dokter'); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" class="w-full p-2 border rounded" required>
        <input type="email" name="email" placeholder="Email" class="w-full p-2 border rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 border rounded" required>
        <input type="text" name="nomor_str" placeholder="Nomor STR (Opsional)" class="w-full p-2 border rounded">
        <select name="spesialisasi_id" class="w-full p-2 border rounded" required>
            <option value="">Pilih Spesialisasi</option>
            <?php foreach ($specializations as $spec): ?>
                <option value="<?= $spec->id; ?>"><?= $spec->nama_spesialisasi; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="mt-4 bg-teal-500 hover:bg-teal-600 text-white font-bold py-2 px-4 rounded transition-colors">Simpan Dokter</button>
    <?= form_close(); ?>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-4 font-semibold">Nama</th>
                    <th class="p-4 font-semibold">Email</th>
                    <th class="p-4 font-semibold">Spesialisasi</th>
                    <th class="p-4 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($doctors as $doctor): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4"><?= $doctor->nama_lengkap; ?></td>
                        <td class="p-4"><?= $doctor->email; ?></td>
                        <td class="p-4"><?= $doctor->nama_spesialisasi; ?></td>
                        <td class="p-4">
                            <a href="<?= base_url('admin/hapus_dokter/' . $doctor->user_id); ?>" onclick="return confirm('Yakin ingin menghapus dokter ini?')" class="text-red-500 hover:text-red-700">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>