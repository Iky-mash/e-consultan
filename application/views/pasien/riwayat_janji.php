<h1 class="text-3xl font-bold text-gray-800 mb-6">Riwayat Janji Temu Anda</h1>

<?php if ($this->session->flashdata('message')): ?>
    <div class="mb-6 p-4 text-sm text-green-700 bg-green-100 rounded-lg">
        <?= $this->session->flashdata('message'); ?>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-4 font-semibold">Dokter</th>
                    <th class="p-4 font-semibold hidden md:table-cell">Jadwal</th>
                    <th class="p-4 font-semibold">Tanggal Temu</th>
                    <th class="p-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php if (empty($appointments)): ?>
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Anda belum memiliki riwayat janji temu.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($appointments as $appt): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-semibold text-gray-800"><?= $appt->nama_dokter; ?></td>
                            <td class="p-4 text-gray-600 hidden md:table-cell"><?= $appt->hari . ', ' . date('H:i', strtotime($appt->jam_mulai)); ?></td>
                            <td class="p-4 text-gray-600"><?= date('d F Y', strtotime($appt->tanggal_temu)); ?></td>
                            <td class="p-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full capitalize
                                    <?php
                                    switch ($appt->status) {
                                        case 'dijadwalkan':
                                            echo 'bg-blue-100 text-blue-800';
                                            break;
                                        case 'selesai':
                                            echo 'bg-green-100 text-green-800';
                                            break;
                                        case 'dibatalkan':
                                            echo 'bg-red-100 text-red-800';
                                            break;
                                        default:
                                            echo 'bg-gray-100 text-gray-800';
                                    }
                                    ?>">
                                    <?= $appt->status; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>