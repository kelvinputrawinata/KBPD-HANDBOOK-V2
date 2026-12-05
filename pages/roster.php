<h2 class="page-title">Officer & Roster</h2>
<p class="page-subtitle">Daftar personel aktif Los Santos Police Department.</p>

<div class="content-card">
    <h3><i class="fa-solid fa-users" style="color:#f59e0b"></i> Active Personnel</h3>
    
    <?php
    $roster = [
        'Chief' => [
            ['name' => 'Galang Harrington', 'badge' => '#5934'],
        ],
        'Chief Assistance' => [
            ['name' => 'Nandra El Vincenzo', 'badge' => '#4620'],
        ],
        'Captain' => [
            ['name' => 'Dekop Njawi', 'badge' => '#6098'],
            ['name' => 'Gazelle L Vincenzo', 'badge' => '#5148'],
            ['name' => 'Marco Higgins Island', 'badge' => '#6014'],
            ["name" => 'Elleanor S Kamaguchi', 'badge' => '#7894'],
        ],
        'Lieutenant' => [
            ['name' => 'Mangkuluhur Bimantara', 'badge' => '#9328'],
            ['name' => 'Alex Sandra', 'badge' => '#6247'],
            ['name' => 'Ezra De Patrict Jane', 'badge' => '#1511'],
        ],
        'Sergeant' => [

        ],
        'Officer' => [
            ['name' => 'Thomas W Brown', 'badge' => '#1627'],
            ['name' => 'Julius Darmawan', 'badge' => '#9341'],
            ['name' => 'Leo Davy Harrington', 'badge' => '#6520'],
            ['name' => 'Coco Crust', 'badge' => '#9590'],
            ['name' => 'Karina Elestern', 'badge' => '#4320'],
            ['name' => 'Ryzen Dwi Zinia', 'badge' => '#3026'],
            ['name' => 'Michael Vm', 'badge' => '#2924'],
            ['name' => 'Levi Kunn Kennedy', 'badge' => '#3716'],
            ['name' => 'Chomero Kennedy', 'badge' => '#9408'],
            ['name' => 'Achel Hazels Ashborne', 'badge' => '#7358'],
            ['name' => 'Rex Soren', 'badge' => '#7967'],
            ['name' => 'Natz Putra', 'badge' => '#3733'],
            ['name' => 'Leon Scott Kennedy', 'badge' => '#2408'],
        ],
        'Cadet' => [
            ['name' => 'Peter Maxweel', 'badge' => '#5816'],
            ['name' => 'El Kamaguchi', 'badge' => '#9216'],
            ['name' => 'Boy Montana', 'badge' => '#9895'],
            ['name' => 'El Joentor', 'badge' => '#1050'],
            ['name' => 'Jaammie Harvey', 'badge' => '#2214'],
            ['name' => 'Zein V Redwyne', 'badge' => '#3162'],
        ],
    ];
    
    foreach ($roster as $rank => $members):
    ?>
    <div class="rank-section">
        <h4><i class="fa-solid fa-chevron-right" style="color:#f59e0b;font-size:12px;"></i> <?= $rank ?> (<?= count($members) ?>)</h4>
        <div class="roster-grid">
            <?php foreach ($members as $member): ?>
            <div class="roster-card">
                <div class="roster-avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <div class="roster-name"><?= htmlspecialchars($member['name']) ?></div>
                    <div class="roster-badge">Badge <?= $member['badge'] ?></div>
                    <span class="status-active">ACTIVE</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
