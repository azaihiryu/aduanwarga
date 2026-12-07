<?php if (!empty($flashes)): ?>
    <div class="flash-stack" role="region" aria-label="Pemberitahuan sistem">
        <?php foreach ($flashes as $flash): ?>
            <?php
            $type = in_array($flash['type'], ['success', 'error', 'warning', 'info'], true)
                ? $flash['type']
                : 'info';
            $labelMap = [
                'success' => 'Berhasil',
                'error'   => 'Gagal',
                'warning' => 'Perhatian',
                'info'    => 'Informasi',
            ];
            ?>
            <div class="alert alert-<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
                <span class="alert-tag"><?= e($labelMap[$type]) ?></span>
                <p class="alert-text"><?= e($flash['message']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
