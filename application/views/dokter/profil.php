<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold text-gray-800 mb-1"><?= $profil->nama_lengkap; ?></h2>
    <p class="text-md text-gray-500 mb-4"><?= $profil->email; ?></p>
    <p class="text-lg font-semibold text-indigo-600"><?= $profil->nama_spesialisasi; ?></p>
    <hr class="my-6">

    <?= form_open('dokter/profil'); ?>
    <div class="mb-4">
        <label for="deskripsi" class="block font-semibold mb-2">Deskripsi / Bio</label>
        <textarea name="deskripsi" id="deskripsi" rows="6" class="w-full p-2 border rounded" placeholder="Tulis deskripsi singkat tentang Anda..."><?= $profil->deskripsi; ?></textarea>
    </div>
    <button type="submit" class="w-full bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded transition-colors">
        Perbarui Profil
    </button>
    <?= form_close(); ?>
</div>