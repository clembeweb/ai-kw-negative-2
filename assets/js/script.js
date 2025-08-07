document.addEventListener('DOMContentLoaded', function () {
    // Funzione per confermare azioni importanti
    const confirmButtons = document.querySelectorAll('.confirm-action');
    confirmButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            const message = this.dataset.confirmMessage || "Sei sicuro di voler procedere?";
            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Funzione per esportare i dati della tabella in CSV
    const exportButton = document.getElementById('export-csv');
    if (exportButton) {
        exportButton.addEventListener('click', function () {
            const table = document.querySelector('#kw-results-table');
            if (!table) {
                alert("Nessuna tabella trovata per l'esportazione.");
                return;
            }

            const rows = Array.from(table.querySelectorAll('tr'));
            const csvContent = rows.map(row => {
                const cols = Array.from(row.querySelectorAll('td, th'));
                return cols.map(col => `"${col.textContent.trim()}"`).join(',');
            }).join('\n');

            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);

            const a = document.createElement('a');
            a.href = url;
            a.download = 'keyword-negate-results.csv';
            a.click();

            URL.revokeObjectURL(url);
        });
    }

    /*Feedback visivo sui pulsanti dopo il click
    const buttons = document.querySelectorAll('button, .button');
    buttons.forEach(button => {
        button.addEventListener('click', function () {
            if (!this.classList.contains('no-feedback')) {
                this.textContent = "Caricamento...";
                this.disabled = true;
            }
        });
    });*/

    // Gestione del submit del modulo
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            const submitButton = form.querySelector('button[type="submit"]');
            const formData = new FormData(form);

            if (submitButton) {
                submitButton.textContent = "Caricamento...";
                submitButton.disabled = true;
            }

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Errore nella risposta del server.");
                    }
                    return response.text();
                })
                .then(result => {
                    // Mostra un messaggio di successo
                    document.body.insertAdjacentHTML('beforeend', `<div class="success">${result}</div>`);
                    if (submitButton) {
                        submitButton.textContent = "Salva Dati";
                        submitButton.disabled = false;
                    }

                    // Reindirizzamento alla pagina generazione script
                    setTimeout(() => {
                        window.location.href = '?step=generate-script';
                    }, 2000); // Attende 2 secondi prima di reindirizzare
                })
                .catch(error => {
                    alert("Errore durante il salvataggio dei dati: " + error.message);
                    if (submitButton) {
                        submitButton.textContent = "Salva Dati";
                        submitButton.disabled = false;
                    }
                });
        });
    });
});