<?php
// Verifica che l'utente sia autenticato
if (is_user_logged_in()) :
    global $wpdb;

    $user_id = get_current_user_id();

    // Recupera l'ultimo script generato
    $last_script = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}script_generati WHERE user_id = %d ORDER BY created_at DESC LIMIT 1",
            $user_id
        )
    );

    if ($last_script) :
        $serial_key = get_user_meta($user_id, 'serial_key', true);
?>
<div class="ai-negative-kw-tool">
    <h2>Script Generato</h2>
    <textarea readonly style="width: 100%; height: 400px;">
function main() {
    var KeyUser = "<?php echo esc_html($serial_key); ?>";
    var campaignName = "<?php echo esc_html($last_script->campaign_name); ?>";
    var campaignStrategyDescription = "<?php echo esc_html($last_script->strategy); ?>";

    analyzeAdGroups(campaignName, campaignStrategyDescription, KeyUser);
}

function analyzeAdGroups(campaignName, campaignStrategyDescription, KeyUser) {
    var campaignIterator = AdsApp.campaigns()
        .withCondition('Name = "' + campaignName + '"')
        .get();

    if (campaignIterator.hasNext()) {
        var campaign = campaignIterator.next();
        var adGroups = campaign.adGroups().get();
        
        while (adGroups.hasNext()) {
            var adGroup = adGroups.next();
            var adGroupName = adGroup.getName();
            var searchTerms = getSearchTerms(adGroup);
            var prompt = buildPrompt(adGroupName, searchTerms, campaignStrategyDescription);

            // Invia i dati al server per generare le keyword negate
            sendToApiClementeteodonno(campaignName, adGroupName, prompt, KeyUser);
        }
    } else {
        Logger.log('Non è stata trovata nessuna campagna con il nome specificato: ' + campaignName);
    }
}

function getSearchTerms(adGroup) {
    var searchQueryPerformanceReport = AdsApp.report(
        "SELECT Query " +
        "FROM SEARCH_QUERY_PERFORMANCE_REPORT " +
        "WHERE AdGroupId = " + adGroup.getId() +
        " DURING LAST_30_DAYS");

    var rows = searchQueryPerformanceReport.rows();
    var searchTerms = [];
    while (rows.hasNext()) {
        var row = rows.next();
        searchTerms.push(row['Query']);
    }
    return searchTerms;
}

function buildPrompt(adGroupName, searchTerms, campaignStrategyDescription) {
    var allTerms = searchTerms.join(', ');
    return "Gruppo di annunci: " + adGroupName + "\nStrategia di campagna: " + campaignStrategyDescription + "\nTermini di ricerca: " + allTerms + " ";
}

function sendToApiClementeteodonno(campaignName, adGroupName, prompt, KeyUser) {
    var url = "https://api.clementeteodonno.it/wp-json/myplugin/v1/ai-negative-kw-suggestions-ainstein?user_key=" + KeyUser;
    var payload = {
        prompt_text: prompt,
        campaign_name: campaignName,
        adgroup_name: adGroupName
    };
    var options = {
        method: "post",
        contentType: "application/json",
        payload: JSON.stringify(payload),
        muteHttpExceptions: true
    };

    try {
        var response = UrlFetchApp.fetch(url, options);
        if (response.getResponseCode() === 200) {
            Logger.log("Keyword negate inviate con successo per AdGroup: " + adGroupName);
        } else {
            Logger.log("Errore nella risposta API: " + response.getContentText());
        }
    } catch (error) {
        Logger.log('Errore durante la chiamata API: ' + error.toString());
    }
}

    </textarea>
</div>
<?php else : ?>
<p>Nessuno script generato. Torna alla <a href="<?php echo esc_url(add_query_arg('step', 'main', home_url())); ?>">pagina principale</a>.</p>
<?php endif; ?>
<?php else : ?>
<p>Devi effettuare il login per visualizzare questa pagina.</p>
<?php endif; ?>