<h2 class="page-title">Penal Code</h2>
<p class="page-subtitle">Undang-Undang Kriminal Kota Baru: Ringan, Sedang, Berat, dan Lalu Lintas.</p>

<input type="text" class="search-box" id="penalSearch" placeholder="🔍 Cari pasal, tindak pidana, denda, atau sanksi..." onkeyup="filterPenal()">

<?php
// Format tiap baris: [ayat, pasal / tindak pidana, denda (Rp), sanksi / penjara]
$penalCodes = [
    'Undang-Undang Kriminal Ringan' => [
        'color' => '#22c55e',
        'rows' => [
            ['1.1',  'Tidak membawa kartu identitas', '50.000', '5 Bulan'],
            ['1.2',  'Penganiayaan / Melukai Warga', '50.000', '10 Bulan'],
            ['1.3',  'Mengganggu Ketertiban Umum', '70.000', '10 Bulan'],
            ['1.4',  'Membawa Minuman Beralkohol > 15 Botol', '70.000', '5 Bulan / Hukuman sosial'],
            ['1.5',  'Telanjang / Memakai Topeng Di Area Publik', '50.000', '5 Bulan'],
            ['1.6',  'Penipuan / Memberikan Informasi Palsu melalui Medsos (Delik Aduan)', '70.000', '10 Bulan'],
            ['1.7',  'Pencemaran Nama Baik / Perbuatan Tidak Menyenangkan (Delik Aduan)', '75.000', '15 Bulan'],
            ['1.8',  'Perjudian / Taruhan tidak pada tempatnya', '20.000', '10 Bulan'],
            ['1.9',  'Merusak fasilitas Umum', '70.000', '5 Bulan'],
            ['1.10', 'Melakukan Vandalisme Fasilitas Umum', '50.000', '5 Bulan'],
            ['1.11', 'Mabuk di Area Publik', '50.000', '10 Bulan'],
            ['1.12', 'Melakukan Aksi Demo Tanpa Izin', '70.000', '10 Bulan'],
        ],
    ],
    'Undang-Undang Kriminal Sedang' => [
        'color' => '#eab308',
        'rows' => [
            ['2.1',  'Upaya Korupsi / Melawan Petugas / Menghilangkan Barang Bukti', '70.000', '15 Bulan'],
            ['2.2',  'Penyalahgunaan Atribut Kepolisian', '80.000', '20 Bulan'],
            ['2.3',  'Berada di Zona Merah / Zona Peperangan / Zona Terlarang (Zona Ilegal)', '50.000', '5 Bulan'],
            ['2.4',  'Kepemilikan Barang Ilegal Mentah <50', '75.000', '5 Bulan'],
            ['2.5',  'Kepemilikan Barang Ilegal Mentah 50 - 200', '100.000', '5 Bulan'],
            ['2.6',  'Kepemilikan Barang Ilegal Mentah >200', '150.000', '10 Bulan'],
            ['2.7',  'Kepemilikan Barang Ilegal Jadi <50', '75.000', '5 Bulan'],
            ['2.8',  'Kepemilikan Barang Ilegal Jadi 50 - 150', '100.000', '8 Bulan'],
            ['2.9',  'Kepemilikan Barang Ilegal Jadi >150-250', '150.000', '10 Bulan'],
            ['2.10', 'Kepemilikan Uang Tidak Berseri < 500.000', '50.000', '5 Bulan'],
            ['2.11', 'Kepemilikan Uang Tidak Berseri 500.000 - 1.000.000', '75.000', '10 Bulan'],
            ['2.12', 'Kepemilikan Uang Tidak Berseri 1.000.000 - 5.000.000', '100.000', '15 Bulan'],
            ['2.13', 'Penyalahgunaan Barang Ilegal (Pemakai / Pecandu)', '25.000', '15 Bulan'],
            ['2.14', 'Tidak memiliki lisensi senjata', '50.000', '10 Bulan'],
            ['2.15', 'Membawa Barang Ilegal (Chip, Vest, Peluru, Dll)', '50.000', '7 Bulan'],
            ['2.16', 'Upaya Melindungi, Menyembunyikan, dan Membantu Pelaku Tindak Kriminal', '25.000', '10 Bulan'],
            ['2.17', 'Pemburuan Ilegal / Tidak Memiliki Lisensi Senjata untuk Berburu', '50.000', '15 Bulan'],
            ['2.18', 'Melakukan Tindak Anarkis Pada Saat Demo', '50.000', '10 Bulan'],
            ['2.19', 'Melakukan Penyuapan Terhadap Instansi', '50.000', '10 Bulan'],
            ['2.20', 'Menangkap Satwa Laut Dilindungi (Illegal Fishing)', '50.000', '10 Bulan'],
            ['2.21', 'Ujaran Kebencian / Provokasi, Tindakan / Berbicara Tidak Sopan terhadap Petugas', '80.000', '15 Bulan'],
            ['2.22', 'Pencekokan Barang Haram Kepada Warga', '70.000', '10 Bulan'],
            ['2.23', 'Menyelipkan Barang Ilegal Kepada Warga', '70.000', '10 Bulan'],
        ],
    ],
    'Undang-Undang Kriminal Berat' => [
        'color' => '#ef4444',
        'rows' => [
            ['3.1',  'Upaya Pembunuhan Terhadap Warga', '50.000', '15 Bulan'],
            ['3.2',  'Jual Beli Barang / Senjata Ilegal (Pengedar) Skala Kecil < 15', '50.000', '100 Bulan'],
            ['3.3',  'Jual Beli Barang / Senjata Ilegal (Pengedar) Skala Besar > 15', '50.000', '200 Bulan / Hukuman Mati'],
            ['3.4',  'Pembunuhan Terhadap Warga', '1.000.000', 'Hukuman Mati'],
            ['3.5',  'Penodongan / Pembegalan Terhadap Warga', '20.000', '15 Bulan'],
            ['3.6',  'Penodongan / Pembegalan Terhadap Petugas', '20.000', '20 Bulan'],
            ['3.7',  'Kepemilikan Senjata Ilegal', '75.000', '15 Bulan'],
            ['3.8',  'Penyanderaan Terhadap Warga', '100.000', '40 Bulan'],
            ['3.9',  'Kejahatan tidak disengaja / kelalaian', '30.000', '10 Bulan'],
            ['3.10', 'Penembakan terhadap warga', '75.000', '15 Bulan'],
            ['3.11', 'Penembakan terhadap petugas', '75.000', '25 Bulan'],
            ['3.12', 'Perampokan di Warung', '70.000', '25 Bulan'],
            ['3.13', 'Perampokan di Bank Flecca/Jewelry', '75.000', '30 Bulan'],
            ['3.14', 'Perampokan di Bank Besar', '100.000', '35 Bulan'],
            ['3.15', 'Perampokan Cargo', '100.000', '35 Bulan'],
            ['3.15', 'Pembobolan / Pencurian Kendaraan', '70.000', '20 Bulan'],
            ['3.16', 'Pembobolan / Pencurian Rumah', '70.000', '20 Bulan'],
            ['3.17', 'Pembocoran Informasi Rahasia Negara', '75.000', '25 Bulan'],
            ['3.18', 'Kepemilikan Senjata Negara', '100.000', '30 Bulan'],
            ['3.19', 'Penyalahgunaan Teknologi', '50.000', '20 Bulan'],
            ['3.20', 'Terorisme', '500.000', '250 Bulan / Hukuman Mati'],
            ['3.21', 'Kepemilikan Uang Tidak Berseri > 5.000.000', '100.000', 'Hukuman Mati'],
            ['3.22', 'Menjadi Dalang Atau Otak Dari Suatu Tindakan Kriminal', '150.000', '50 Bulan'],
            ['3.23', 'Peperangan Antar Kelompok', '75.000', '20 Bulan'],
            ['3.24', 'Pelecehan Seksual (Delik Aduan)', '100.000', '30 Bulan'],
            ['3.25', 'Pencemaran Nama Baik / Pelecehan Seksual Melalui Media Sosial (Delik Aduan)', '100.000', '20 Bulan'],
            ['3.26', 'Pencekokan Barang Haram Ke Pihak Kepolisian', '100.000', '30 Bulan'],
            ['3.27', 'Kepemilikan Kendaraan Dinas Ilegal / Kepolisian Kota Baru', '300.000', '40 Bulan & Perampasan Aset'],
            ['3.28', 'Menyelipkan Barang Ilegal Kepada Anggota Kepolisian', '100.000', '20 Bulan'],
            ['3.29', 'Melakukan Tindakan Kriminal di Zona Yang Terlindungi', '200.000', '50 Bulan'],
        ],
    ],
    'Undang-Undang Lalu Lintas' => [
        'color' => '#06b6d4',
        'rows' => [
            ['4.1',  'Tidak melengkapi atribut berkendara', '25.000', 'Hukuman sosial/Tilang'],
            ['4.2',  'Berkendara tidak sesuai medan', '25.000', 'Hukuman sosial/Tilang'],
            ['4.3',  'Memodifikasi kendaraan tidak sesuai', '50.000', 'Hukuman sosial/Tilang'],
            ['4.4',  'Parkir ilegal / trotoar', '10.000', 'Kunci Ban/Sita Kendaraan/Tilang'],
            ['4.5',  'Ugal - ugalan saat berkendara', '10.000', 'Hukuman sosial/Tilang'],
            ['4.6',  'Menghambat lalu lintas', '10.000', 'Hukuman sosial/Tilang'],
            ['4.7',  'Tidak mematuhi rambu lalu lintas', '10.000', 'Hukuman sosial/Tilang'],
            ['4.8',  'Tabrak Lari', '70.000', 'Cabut SIM + 15 Bulan'],
            ['4.9',  'Mengemudi tanpa SIM', '20.000', 'Hukuman sosial/Tilang'],
            ['4.10', 'Tidak memiliki STNK / BPKB', '20.000', 'Hukuman sosial/Sita Kendaraan'],
            ['4.11', 'Mabuk saat mengemudi', '50.000', '7 Bulan'],
            ['4.12', 'Melebihi kecepatan berkendara di area perumahan (80KMH)', '20.000', 'Hukuman sosial/Tilang'],
            ['4.13', 'Melebihi kecepatan berkendara di area perkotaan (150KMH)', '30.000', 'Hukuman sosial/Tilang'],
            ['4.14', 'Melebihi kecepatan berkendara di area tol (200KMH)', '50.000', 'Hukuman sosial/Tilang'],
            ['4.15', 'Balap Liar', '100.000', 'Sita Kendaraan'],
            ['4.16', 'Penggunaan Klakson Kepolisian (Rotator)', '30.000', 'Hukuman sosial + Pencopotan Rotator'],
        ],
    ],
];

foreach ($penalCodes as $title => $section):
?>
<div class="content-card penal-section">
    <h3 style="color:<?= $section['color'] ?>"><?= htmlspecialchars($title) ?></h3>
    <?php foreach ($section['rows'] as $row):
        [$ayat, $name, $fine, $jail] = $row;
        $search = mb_strtolower($title . ' ayat pasal ' . $ayat . ' ' . $name . ' ' . $fine . ' ' . $jail);
    ?>
    <div class="penal-card" data-search="<?= htmlspecialchars($search) ?>">
        <div class="article">Ayat <?= htmlspecialchars($ayat) ?></div>
        <div class="crime-name"><?= htmlspecialchars($name) ?></div>
        <div class="penalties">
            <span class="penalty-tag penalty-fine"><i class="fa-solid fa-money-bill"></i> Denda: Rp <?= htmlspecialchars($fine) ?></span>
            <span class="penalty-tag penalty-jail"><i class="fa-solid fa-gavel"></i> Sanksi: <?= htmlspecialchars($jail) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<script>
function filterPenal() {
    const q = document.getElementById('penalSearch').value.toLowerCase().trim();
    document.querySelectorAll('.penal-section').forEach(section => {
        let visible = 0;
        section.querySelectorAll('.penal-card').forEach(card => {
            const match = card.getAttribute('data-search').includes(q);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });
        section.style.display = visible ? '' : 'none';
    });
}
</script>
