<?php
/** @var \AiNegativeKW\Admin\ScriptListTable $table */
?>
<div class="wrap">
    <h1><?php esc_html_e('Generated Scripts', 'ai-negative-kw'); ?></h1>
    <form method="post">
        <?php $table->display(); ?>
    </form>
</div>
