<?php
/**
 * contoh.php – mengisi (atau mengembalikan) data contoh untuk satu pengguna.
 * Dipakai tombol "Kembalikan data contoh" di Dashboard.
 */
require_once __DIR__ . '/fungsi.php';

function isi_data_contoh(int $uid): void
{
    $pdo = $GLOBALS['pdo'];

    $servis = [
        ['2026-09-12', 'Ganti oli mesin', 24380, 65000, 'Oli mesin diganti dengan oli baru', 'Bengkel Resmi AHASS', 'Kuras oli lama, isi oli baru 0,8 L (SAE 10W-30), cek kebocoran mesin', 'Ganti oli berikutnya sekitar 2.000–3.000 km lagi.'],
        ['2026-07-02', 'Ganti kampas rem', 22900, 85000, 'Kampas rem depan dan belakang diganti', 'Bengkel Jaya Motor', 'Ganti kampas rem depan & belakang, bersihkan kaliper, setel tuas rem', 'Kampas lama sudah tipis (kurang dari 1 mm).'],
        ['2026-04-18', 'Servis berkala', 21150, 150000, 'Servis berkala rutin', 'Bengkel Resmi AHASS', 'Ganti oli, bersihkan filter udara dan injektor, cek CVT, setel rem dan cek kelistrikan', 'Semua komponen dalam kondisi baik.'],
        ['2026-02-05', 'Ganti ban belakang', 19600, 240000, 'Ban belakang diganti baru', 'Toko Ban Sentosa', 'Pasang ban belakang 90/90-14 tubeless, balancing, atur tekanan angin', 'Ban lama aus tidak rata.'],
        ['2026-01-10', 'Ganti filter udara', 18900, 35000, 'Filter udara diganti', 'Bengkel Jaya Motor', 'Ganti filter udara baru dan bersihkan rumah filter', 'Filter lama kotor dan berdebu.'],
        ['2025-11-22', 'Ganti busi', 17800, 25000, 'Busi diganti', 'Bengkel Jaya Motor', 'Ganti busi baru dan cek celah elektroda', 'Tarikan mesin kembali halus.'],
        ['2025-10-05', 'Ganti oli mesin', 17200, 65000, 'Ganti oli mesin rutin', 'Bengkel Resmi AHASS', 'Kuras oli lama, isi oli baru 0,8 L', 'Tidak ada temuan lain.'],
        ['2025-08-14', 'Servis CVT', 16000, 120000, 'Servis CVT', 'Bengkel Resmi AHASS', 'Bersihkan ruang CVT, cek roller dan V-belt, beri pelumas', 'V-belt masih layak pakai.'],
        ['2025-07-01', 'Ganti aki', 15100, 180000, 'Aki diganti baru', 'Toko Aki Makmur', 'Ganti aki 12V 3,5Ah dan cek sistem pengisian', 'Sebelumnya starter terasa berat.'],
        ['2025-05-20', 'Servis berkala', 13900, 150000, 'Servis berkala rutin', 'Bengkel Resmi AHASS', 'Ganti oli, bersihkan filter udara, cek kelistrikan dan rem', 'Kondisi kendaraan baik.'],
        ['2025-03-08', 'Ganti oli mesin', 12600, 60000, 'Ganti oli mesin rutin', 'Bengkel Jaya Motor', 'Kuras oli lama, isi oli baru 0,8 L', 'Tidak ada temuan lain.'],
        ['2025-01-15', 'Ganti kampas rem', 11000, 80000, 'Kampas rem depan diganti', 'Bengkel Jaya Motor', 'Ganti kampas rem depan dan setel rem', 'Kampas lama sudah aus.'],
    ];

    $pdo->beginTransaction();
    try {
        q('DELETE FROM servis WHERE user_id = ?', [$uid]);
        q('DELETE FROM pengingat WHERE user_id = ?', [$uid]);
        q('DELETE FROM kendaraan WHERE user_id = ?', [$uid]);

        q('INSERT INTO kendaraan (user_id, nama, jenis, plat) VALUES (?, ?, ?, ?)',
          [$uid, 'Honda Beat 2021', 'Sepeda motor', 'B 1234 XYZ']);
        $kid = (int)$pdo->lastInsertId();

        $st = $pdo->prepare(
            'INSERT INTO servis (user_id, kendaraan_id, tanggal, jenis, odometer, biaya, keterangan, bengkel, pekerjaan, catatan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($servis as $s) {
            $st->execute(array_merge([$uid, $kid], $s));
        }

        q('INSERT INTO pengingat (user_id, judul, tanggal, km) VALUES (?, ?, ?, ?), (?, ?, ?, ?)', [
            $uid, 'Ganti oli mesin', date('Y-m-d', strtotime('+30 days')), 27000,
            $uid, 'Servis berkala',  date('Y-m-d', strtotime('+90 days')), 30000,
        ]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
