<?php
/** @var string $nonce */
$placeholder = esc_attr__( 'Campaign name', 'ai-negative-kw' );
?>
<div class="wrap">
    <h1><?php esc_html_e('AI Negative KW Campaign', 'ai-negative-kw'); ?></h1>
    <form method="post">
        <input type="hidden" name="ai_negative_kw_nonce" value="<?php echo esc_attr($nonce); ?>" />
        <table class="form-table">
            <tr>
                <th><label for="campaign_name"><?php esc_html_e('Campaign Name', 'ai-negative-kw'); ?></label></th>
                <td>
                    <input type="text"
                           name="campaign_name"
                           id="campaign_name"
                           class="regular-text"
                           placeholder="<?php echo $placeholder; ?>" />
                </td>
            </tr>
        </table>
        <?php submit_button(__('Generate Script', 'ai-negative-kw')); ?>
    </form>
</div>
