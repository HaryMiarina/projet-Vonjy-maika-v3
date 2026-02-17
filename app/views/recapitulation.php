<div class="container mt-4">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2><i class="bi bi-clipboard-data me-2"></i>Recapitulation</h2>
                <p class="text-muted">Vue d'ensemble des besoins, dons et achats en montant</p>
            </div>
            <button class="btn btn-primary-custom" onclick="actualiserRecap()" id="btn-actualiser">
                <i class="bi bi-arrow-clockwise me-2"></i>Actualiser
            </button>
        </div>
    </div>

    <div id="recap-contenu">
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Chargement...</p>
        </div>
    </div>
</div>

<script>
function actualiserRecap() {
    var btn = document.getElementById('btn-actualiser');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Chargement...';

    var xhr = new XMLHttpRequest();
    xhr.open('GET', '<?= url('/recapitulation/donnees') ?>', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-arrow-clockwise me-2"></i>Actualiser';

            if (xhr.status == 200) {
                var data = JSON.parse(xhr.responseText);
                afficherRecap(data);
            } else {
                document.getElementById('recap-contenu').innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des donnees.</div>';
            }
        }
    };
    xhr.send();
}

function formatMontant(val) {
    return parseInt(val).toLocaleString('fr-FR');
}

function afficherRecap(data) {
    var pourcentageBesoinsSatisfaits = 0;
    if (data.besoins_total_montant > 0) {
        pourcentageBesoinsSatisfaits = Math.round((data.besoins_satisfaits_montant / data.besoins_total_montant) * 100);
    }
    if (pourcentageBesoinsSatisfaits > 100) pourcentageBesoinsSatisfaits = 100;

    var pourcentageDonsUtilises = 0;
    if (data.dons_argent_recus > 0) {
        var depenses_argent = data.dons_argent_recus - data.dons_solde_montant;
        pourcentageDonsUtilises = Math.round((depenses_argent / data.dons_argent_recus) * 100);
    }
    if (pourcentageDonsUtilises > 100) pourcentageDonsUtilises = 100;
    var pourcentageDonsRestants = 100 - pourcentageDonsUtilises;

    var html = '';
    html += '<div class="row g-4">';

    html += '<div class="col-md-6">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-list-check me-2 text-primary"></i>Besoins totaux (montant)</h5>';
    html += '<h2 class="text-primary">' + formatMontant(data.besoins_total_montant) + ' Ar</h2>';
    html += '</div></div></div>';

    html += '<div class="col-md-6">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-check-circle me-2 text-success"></i>Besoins satisfaits (montant)</h5>';
    html += '<h2 class="text-success">' + formatMontant(data.besoins_satisfaits_montant) + ' Ar</h2>';
    html += '<div class="progress progress-custom mt-2"><div class="progress-bar bg-success" style="width:' + pourcentageBesoinsSatisfaits + '%">' + pourcentageBesoinsSatisfaits + '%</div></div>';
    html += '</div></div></div>';

    html += '<div class="col-md-4">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-cash-coin me-2 text-warning"></i>Dons recus (montant)</h5>';
    html += '<h2 class="text-warning">' + formatMontant(data.dons_recus_montant) + ' Ar</h2>';
    html += '</div></div></div>';

    html += '<div class="col-md-4">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-arrow-left-right me-2 text-info"></i>Dons dispatches (montant)</h5>';
    html += '<h2 class="text-info">' + formatMontant(data.dons_dispatches_montant) + ' Ar</h2>';
    html += '</div></div></div>';

    html += '<div class="col-md-4">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-piggy-bank me-2 text-primary"></i>Solde dons en argent</h5>';
    html += '<h2 class="text-primary">' + formatMontant(data.dons_solde_montant) + ' Ar</h2>';
    html += '<div class="progress progress-custom mt-2"><div class="progress-bar bg-primary" style="width:' + pourcentageDonsRestants + '%">' + pourcentageDonsRestants + '%</div></div>';
    html += '</div></div></div>';

    html += '<div class="col-md-12">';
    html += '<div class="card card-custom">';
    html += '<div class="card-body text-center">';
    html += '<h5><i class="bi bi-cart-check me-2 text-danger"></i>Total achats</h5>';
    html += '<h2 class="text-danger">' + formatMontant(data.total_achats) + ' Ar</h2>';
    html += '</div></div></div>';

    html += '</div>';

    document.getElementById('recap-contenu').innerHTML = html;
}

actualiserRecap();
</script>
