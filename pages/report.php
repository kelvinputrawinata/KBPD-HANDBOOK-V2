<h2 class="page-title">Patrol Report Generator</h2>
<p class="page-subtitle">Alat otomatis pembuat format laporan patroli resmi Los Santos Police Department.</p>

<div class="content-card">
    <div class="report-cols">
        <!-- Input Form -->
        <div class="report-col">
            <h4><i class="fa-solid fa-pen-to-square"></i> Form Data Laporan</h4>
            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Nama Petugas</label>
            <input type="text" id="rep_name" class="report-input" placeholder="e.g. Ucup Meletup" value="Ucup Meletup">

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Badge Number</label>
            <input type="text" id="rep_badge" class="report-input" placeholder="e.g. #7070" value="#7070">

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Pangkat / Rank</label>
            <input type="text" id="rep_rank" class="report-input" placeholder="e.g. Lieutenant" value="Lieutenant">

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Station / Divisi</label>
            <input type="text" id="rep_station" class="report-input" placeholder="e.g. Mission Row Police Station (MRPD)" value="MRPD - Recruitment & Training">

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Tanggal & Waktu Kejadian</label>
            <input type="text" id="rep_date" class="report-input" placeholder="e.g. 20 November 2026, 21:00">

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Kronologi Insiden (5W + 1H)</label>
            <textarea id="rep_narrative" class="report-textarea" placeholder="Tuliskan kronologi lengkap kejadian..."></textarea>

            <label style="color:#94a3b8;font-size:12px;font-weight:bold;">Link Bukti / Evidence (URL Gambar / Video)</label>
            <input type="text" id="rep_evidence" class="report-input" placeholder="https://imgur.com/...">

            <button type="button" class="btn-generate" onclick="generateReport()"><i class="fa-solid fa-bolt"></i> Generate Report</button>
        </div>

        <!-- BBCode Output -->
        <div class="report-col">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h4 style="margin:0;"><i class="fa-solid fa-code"></i> Format BBCode (Forum)</h4>
                <button type="button" class="btn-copy" onclick="copyBBCode()"><i class="fa-regular fa-copy"></i> Copy</button>
            </div>
            <textarea id="rep_bbcode" class="bbcode-output" readonly></textarea>
        </div>

        <!-- Live Preview -->
        <div class="report-col">
            <h4><i class="fa-solid fa-eye"></i> Live Preview</h4>
            <div class="live-preview" id="rep_preview">
                <div class="preview-header">
                    <img src="assets/badge.png" alt="Badge" style="width:40px;height:40px;margin-bottom:5px;" onerror="this.style.display='none'">
                    <h5>LOS SANTOS POLICE DEPARTMENT</h5>
                    <small style="color:#94a3b8;letter-spacing:1px;">OFFICIAL PATROL REPORT</small>
                </div>
                <div id="preview_content" style="font-size:13px;line-height:1.6;color:#cbd5e1;">
                    <p style="color:#64748b;text-align:center;">Silakan isi formulir lalu klik tombol Generate Report.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generateReport() {
    const name = document.getElementById('rep_name').value || '-';
    const badge = document.getElementById('rep_badge').value || '-';
    const rank = document.getElementById('rep_rank').value || '-';
    const station = document.getElementById('rep_station').value || '-';
    const date = document.getElementById('rep_date').value || new Date().toLocaleString('id-ID');
    const narrative = document.getElementById('rep_narrative').value || '-';
    const evidence = document.getElementById('rep_evidence').value || '-';

    const bbcode = `[divbox=white]
[center][img]https://ucup-meletup.site/assets/badge.png[/img]
[b][size=130]LOS SANTOS POLICE DEPARTMENT[/size][/b]
[size=90]INCIDENT & PATROL REPORT[/size][/center]
[hr]
[b]Officer Name:[/b] ${name}
[b]Badge Number:[/b] ${badge}
[b]Rank:[/b] ${rank}
[b]Division / Station:[/b] ${station}
[b]Date & Time:[/b] ${date}
[hr]
[b]NARRATIVE / CHRONOLOGY:[/b]
${narrative}
[hr]
[b]EVIDENCE & ATTACHMENTS:[/b]
${evidence !== '-' ? `[url=${evidence}]Click Here for Evidence Attachment[/url]` : 'None'}
[/divbox]`;

    document.getElementById('rep_bbcode').value = bbcode;

    document.getElementById('preview_content').innerHTML = `
        <p><strong>Petugas:</strong> ${name} (${rank} ${badge})</p>
        <p><strong>Stasiun:</strong> ${station}</p>
        <p><strong>Waktu:</strong> ${date}</p>
        <hr style="margin:10px 0;">
        <p><strong>Kronologi Kejadian:</strong><br>${narrative.replace(/\\n/g, '<br>')}</p>
        <hr style="margin:10px 0;">
        <p><strong>Bukti Lampiran:</strong> ${evidence !== '-' ? `<a href="${evidence}" target="_blank" style="color:#38bdf8;">${evidence}</a>` : 'Tidak ada'}</p>
    `;
}

function copyBBCode() {
    const copyText = document.getElementById('rep_bbcode');
    copyText.select();
    navigator.clipboard.writeText(copyText.value);
    alert('BBCode berhasil disalin ke clipboard!');
}
</script>
