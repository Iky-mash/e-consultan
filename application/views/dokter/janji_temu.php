<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-4 font-semibold">Nama Pasien</th>
                    <th class="p-4 font-semibold">Tanggal Temu</th>
                    <th class="p-4 font-semibold hidden md:table-cell">Keluhan</th>
                    <th class="p-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($appointments as $appt): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="p-4 font-semibold text-gray-800"><?= $appt->nama_pasien; ?></td>
                        <td class="p-4 text-gray-600"><?= date('d F Y', strtotime($appt->tanggal_temu)); ?></td>
                        <td class="p-4 text-gray-600 hidden md:table-cell"><?= $appt->keluhan; ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full capitalize 
                            <?= ($appt->status == 'dijadwalkan') ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' ?>">
                                <?= $appt->status; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>