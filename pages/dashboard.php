<?php
require_once "Traitement/requete.php";
$s = getStats();
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>

    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Total tâches</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="h4"><?= $s['total'] ?></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Terminées</div>
                <div class="card-footer">
                    <span class="h4"><?= $s['terminees'] ?></span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Pourcentage</div>
                <div class="card-footer">
                    <span class="h4"><?= $s['pourcent'] ?>%</span>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">En retard</div>
                <div class="card-footer">
                    <span class="h4"><?= $s['retard'] ?></span>
                </div>
            </div>
        </div>

    </div>
</div>
