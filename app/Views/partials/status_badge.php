<?php
$statusValue = $statusValue ?? 'Diterima';
$slugMap = [
    'Diterima'   => 'received',
    'Diproses'   => 'processing',
    'Diteruskan' => 'forwarded',
    'Selesai'    => 'done',
];
$slug = $slugMap[$statusValue] ?? 'received';
?>
<span class="status-badge status-<?= e($slug) ?>">
    <span class="status-dot" aria-hidden="true"></span>
    <span><?= e($statusValue) ?></span>
</span>
