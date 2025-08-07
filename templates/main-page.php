<?php if (is_user_logged_in()) : ?>
<div class="ai-negative-kw-tool">
    <h2>AI Negative KW Tool</h2>
    <p>Benvenuto nel tool per gestire e ottimizzare le keyword negate delle tue campagne Google Ads.</p>
    
    <h3>Come vuoi procedere?</h3>
    <ul>
        <li>
            <a href="<?php echo esc_url(add_query_arg('step', 'manual-input', home_url('ai-negative-kw/'))); ?>">
                Inserisci i dati manualmente
            </a>
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('step', 'select-campaign', home_url('ai-negative-kw/'))); ?>">
                Collega Google Ads e seleziona una campagna
            </a>
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('step', 'view-results', home_url('ai-negative-kw/'))); ?>">
                Visualizza Keyword Negate
            </a>
        </li>
        <li>
            <a href="<?php echo esc_url(add_query_arg('step', 'view-scripts', home_url('ai-negative-kw/'))); ?>">
                Vedi Script Generati
            </a>
        </li>
    </ul>
</div>
<?php else : ?>
<p>Devi effettuare il login per utilizzare questo strumento.</p>
<?php endif; ?>
