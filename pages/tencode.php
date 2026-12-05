<h2 class="page-title">Ten Code</h2>
<p class="page-subtitle">Referensi kode radio standar LSPD.</p>

<style>
    .rules-search { position: sticky; top: 0; z-index: 20; margin-bottom: 16px; padding: 8px 0; background: var(--bg, #0f172a); }
    .rules-search-box { position: relative; display: flex; align-items: center; }
    .rules-search-box > i.fa-magnifying-glass { position: absolute; left: 14px; color: #94a3b8; pointer-events: none; }
    .rules-search-input { width: 100%; padding: 12px 84px 12px 40px; font: inherit; color: #f8fafc; background: #1e293b; border: 1px solid #334155; border-radius: 8px; outline: none; }
    .rules-search-input::placeholder { color: #94a3b8; }
    .rules-search-input:focus-visible { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, .25); }
    .rules-search-clear { position: absolute; right: 8px; padding: 6px 10px; font: inherit; font-size: 13px; color: #94a3b8; background: transparent; border: 0; border-radius: 6px; cursor: pointer; display: none; }
    .rules-search-clear:hover { color: #f8fafc; background: #334155; }
    .rules-search-status { margin-top: 6px; font-size: 13px; color: #94a3b8; min-height: 18px; }
    .rules-hidden { display: none !important; }
    mark.rules-hit { background: #f59e0b; color: #0f172a; padding: 0 2px; border-radius: 3px; }
</style>

<div class="rules-search" role="search">
    <div class="rules-search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="rulesSearch" class="rules-search-input" placeholder="Cari kode atau arti, contoh: 10-41, off duty, ambulan, razia..." aria-label="Cari ten code" autocomplete="off">
        <button type="button" id="rulesSearchClear" class="rules-search-clear">Hapus</button>
    </div>
    <div class="rules-search-status" id="rulesSearchStatus" aria-live="polite"></div>
</div>


<div class="content-card">
    <h3><i class="fa-solid fa-tower-broadcast" style="color:#f59e0b"></i> 10-Code HT KBPD</h3>
    <table class="data-table">
        <thead>
            <tr><th>Kode</th><th>Keterangan / Arti Kode</th></tr>
        </thead>
        <tbody>
            <tr><td style="color:#f59e0b;font-weight:bold;">1-1</td><td>Hubungi via HP</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">1-2</td><td>Pribadi Menghadap pusat</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">1-3</td><td>Temui Pelapor dan dapatkan keterangan yg lengkap</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">1-4</td><td>Hubungi via HT</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">2-1</td><td>Razia Kendaraan di ...</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">2-2</td><td>Razia Kendaraan penumpang umum di ...</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">2-3</td><td>Razia orang yang dicurigai di ...</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">2-4</td><td>Razia orang yang dicurigai di awas berbahaya ...</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-1</td><td>Dimintai Keterangan KTP / Identitas</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-3M</td><td>Kecelakaan Lalin korban material</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-3K</td><td>Kecelakaan Lalin korban pingsan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-3L</td><td>Kecelakaan Lalin korban luka-luka</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-4M</td><td>Kecelakaan, korban material, pelaku melarikan diri</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-4K</td><td>Kecelakaan, korban pingsan, pelaku melarikan diri</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">3-4L</td><td>Kecelakaan, korban luka-luka, pelaku melarikan diri</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">5-1</td><td>Sedang ada pertemuan terlarang</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">5-2</td><td>Sedang ada perkelahian</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">5-3</td><td>Sedang ada kerusuhan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">5-4</td><td>Sedang ada demonstrasi</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-1</td><td>Perampokan di ...</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-1S</td><td>Perampokan di .... Positif terdapat sandera.</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-2</td><td>Pencurian Kendaraan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-3</td><td>Penyanderaan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-4</td><td>Pembegalan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">6-5</td><td>Kekurangan anggota</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-1</td><td>Ambulan segera diperlukan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-2</td><td>Ambulan segera dikirim</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-3</td><td>Ambulan minta ditambah</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-4</td><td>Asuransikan kendaraan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-5</td><td>Sita kendaraan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-06</td><td>Eagle Eye mengudara</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-07</td><td>Eagle Eye standby</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-09</td><td>Eagle Eye berhenti mengudara</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">7-10</td><td>Eagle Eye Fail Engine</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">8-1-2</td><td>Selamat beristirahat</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">8-1-3</td><td>Selamat bertugas</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">8-1 GANTI</td><td>Tes Radio / Radio Check</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">Taruna</td><td>Loud and Clear</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">9-1</td><td>Tugas pengawalan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">9-2</td><td>Tugas pengawalan tamu VIP</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-1</td><td>Meeting / Berkumpul</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-2</td><td>Posisi</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-3</td><td>Keluar radio</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-4</td><td>Siap / Laksanakan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-5</td><td>Bertemu secara pribadi</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-6</td><td>Kosong / Tidak terdapat apa-apa</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-7</td><td>Tidak sesuai / Dilarang</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-8</td><td>Menuju</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-9</td><td>Kurang jelas, mohon diulangi</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-10</td><td>Butuh jemputan</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-11</td><td>Kembali ke Mabes Pusat</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-41</td><td>On Duty</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-42</td><td>Off Duty</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">10-43</td><td>Beristirahat</td></tr>
        </tbody>
    </table>
</div>


<div class="content-card">
    <h3><i class="fa-solid fa-traffic-light" style="color:#f59e0b"></i> Situation Response Codes</h3>
    <table class="data-table">
        <thead>
            <tr><th>Kode</th><th>Nama</th><th>Deskripsi</th></tr>
        </thead>
        <tbody>
            <tr><td style="color:#10b981;font-weight:bold;">Code 0</td><td>Game Crash</td><td>Petugas mengalami gangguan teknis / crash game</td></tr>
            <tr><td style="color:#10b981;font-weight:bold;">Code 1</td><td>Routine</td><td>Respons normal, tidak ada sirene. Patuhi rambu lalu lintas</td></tr>
            <tr><td style="color:#38bdf8;font-weight:bold;">Code 2</td><td>Urgent</td><td>Respons mendesak dengan lampu, tanpa sirene. Boleh langgar lampu merah dengan hati-hati</td></tr>
            <tr><td style="color:#f59e0b;font-weight:bold;">Code 3</td><td>Emergency</td><td>Respons darurat penuh. Sirene dan lampu aktif, kecepatan tinggi</td></tr>
            <tr><td style="color:#10b981;font-weight:bold;">Code 4</td><td>All Clear</td><td>Situasi sudah aman, tidak perlu backup tambahan</td></tr>
            <tr><td style="color:#dc3545;font-weight:bold;">Code 5</td><td>Stakeout</td><td>Operasi pengintaian. Semua unit diam dan tidak terdeteksi</td></tr>
            <tr><td style="color:#dc3545;font-weight:bold;">Code 99</td><td>All Units</td><td>Semua unit harus merespons segera. Situasi kritis</td></tr>
        </tbody>
    </table>
</div>

<script>
(function () {
    var input = document.getElementById('rulesSearch');
    var clearBtn = document.getElementById('rulesSearchClear');
    var status = document.getElementById('rulesSearchStatus');
    var cards = Array.prototype.slice.call(document.querySelectorAll('.content-card'));

    // Kelompokkan konten: setiap h3/h4 membuka satu grup beserta isinya
    var groups = [];
    cards.forEach(function (card) {
        var current = null;
        Array.prototype.slice.call(card.children).forEach(function (el) {
            if (el.tagName === 'H3' || el.tagName === 'H4') {
                current = { card: card, title: el, blocks: [] };
                groups.push(current);
            } else if (current) {
                current.blocks.push(el);
            }
        });
    });

    function clearMarks(root) {
        root.querySelectorAll('mark.rules-hit').forEach(function (m) {
            var parent = m.parentNode;
            parent.replaceChild(document.createTextNode(m.textContent), m);
            parent.normalize();
        });
    }

    function highlight(root, q) {
        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, null);
        var nodes = [], n;
        while ((n = walker.nextNode())) {
            if (n.nodeValue.toLowerCase().indexOf(q) !== -1) nodes.push(n);
        }
        nodes.forEach(function (node) {
            var text = node.nodeValue, lower = text.toLowerCase();
            var frag = document.createDocumentFragment(), pos = 0, i;
            while ((i = lower.indexOf(q, pos)) !== -1) {
                frag.appendChild(document.createTextNode(text.slice(pos, i)));
                var mk = document.createElement('mark');
                mk.className = 'rules-hit';
                mk.textContent = text.slice(i, i + q.length);
                frag.appendChild(mk);
                pos = i + q.length;
            }
            frag.appendChild(document.createTextNode(text.slice(pos)));
            node.parentNode.replaceChild(frag, node);
        });
    }

    function units(block) {
        if ((block.tagName === 'UL' || block.tagName === 'OL')) return Array.prototype.slice.call(block.children);
        if (block.tagName === 'TABLE') return Array.prototype.slice.call(block.querySelectorAll('tbody tr'));
        return [block];
    }

    function show(el, visible) { el.classList.toggle('rules-hidden', !visible); }

    function run() {
        var q = input.value.trim().toLowerCase();
        clearBtn.style.display = q ? 'block' : 'none';
        clearMarks(document);

        if (!q) {
            document.querySelectorAll('.rules-hidden').forEach(function (el) { el.classList.remove('rules-hidden'); });
            status.textContent = '';
            return;
        }

        var totalHits = 0;
        groups.forEach(function (g) {
            var titleMatch = g.title.textContent.toLowerCase().indexOf(q) !== -1;
            var groupHits = 0;

            g.blocks.forEach(function (block) {
                var us = units(block);
                var blockHits = 0;
                us.forEach(function (u) {
                    var hit = titleMatch || u.textContent.toLowerCase().indexOf(q) !== -1;
                    show(u, hit);
                    if (hit) blockHits++;
                });
                var isContainer = block.tagName === 'UL' || block.tagName === 'OL' || block.tagName === 'TABLE';
                if (isContainer) show(block, blockHits > 0);
                groupHits += blockHits;
                if (blockHits) highlight(block, q);
            });

            if (titleMatch) highlight(g.title, q);
            show(g.title, titleMatch || groupHits > 0);
            totalHits += groupHits;
        });

        // Sembunyikan card jika semua grup di dalamnya tidak cocok
        cards.forEach(function (card) {
            var any = groups.some(function (g) {
                return g.card === card && !g.title.classList.contains('rules-hidden');
            });
            show(card, any);
        });

        status.textContent = totalHits
            ? totalHits + ' hasil untuk "' + input.value.trim() + '"'
            : 'Tidak ada hasil untuk "' + input.value.trim() + '". Coba kata kunci lain.';
    }

    input.addEventListener('input', run);
    clearBtn.addEventListener('click', function () { input.value = ''; run(); input.focus(); });
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { input.value = ''; run(); }
    });
})();
</script>
