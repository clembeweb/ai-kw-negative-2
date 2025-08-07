<?php
/** @var array<int, string> $keywords */
$keywords = $keywords ?? [];
?>
<table id="kw-results-table" class="display">
    <thead>
        <tr><th><?php esc_html_e('Keyword', 'ai-negative-kw'); ?></th></tr>
    </thead>
    <tbody>
        <?php foreach ($keywords as $kw): ?>
        <tr><td><?php echo esc_html($kw); ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>
<button id="export-csv" class="button"><?php esc_html_e('Download CSV', 'ai-negative-kw'); ?></button>
