<?php
/** @var \AiNegativeKW\Admin\KeywordListTable|null $table */
?>
<div class="wrap">
    <h1><?php esc_html_e('Negative Keywords', 'ai-negative-kw'); ?></h1>
    <?php if ($table): ?>
    <form method="post">
        <?php $table->display(); ?>
    </form>
    <?php else: ?>
        <p><?php esc_html_e('No keywords available.', 'ai-negative-kw'); ?></p>
    <?php endif; ?>
</div>
