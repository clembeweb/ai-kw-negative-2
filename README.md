# AI Negative KW Tool

Strumento WordPress per generare e gestire keyword negative per campagne Google Ads.

## Setup
1. Clonare il repository nel folder `wp-content/plugins`.
2. Eseguire `composer install` per installare la libreria Google Ads.
3. Attivare il plugin da **Plugin > Installati**.

## OAuth Google Ads
1. Creare un progetto Google Cloud e scaricare le credenziali OAuth.
2. Impostare la redirect URI su `https://example.com/wp-admin/admin.php?page=ai-negative-kw`.
3. Salvare le credenziali nel file `client_credentials.json` e configurare le variabili nel plugin.

## Flusso d'uso
1. Dal menu **AI Negative KW** selezionare o creare una campagna.
2. Generare lo script e copiarlo o scaricarlo.
3. Visualizzare script e keyword tramite le relative sottopagine.

## Test
Eseguire i test unitari:
```bash
composer install
vendor/bin/phpunit
```

## Troubleshooting
- Verificare che le API di Google Ads siano abilitate nel progetto.
- Controllare il log di errore di WordPress o l'hook `ai_negative_kw_error` per dettagli sugli errori.
