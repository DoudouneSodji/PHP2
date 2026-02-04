<?php
require_once "Traitement/requete.php";

$tache_a_modifier = null;
if(isset($_GET['modifier'])){
    $tache_a_modifier = getTacheById($_GET['modifier']);
}

$taches = getTaches();
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Gestion des Tâches</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tâches</li>
    </ol>

    <!-- Formulaire Ajout / Modification -->
    <form method="POST" action="Traitement/action.php" class="mb-4">
        <?php if($tache_a_modifier): ?>
            <input type="hidden" name="id" value="<?= $tache_a_modifier['id'] ?>">
            <input type="hidden" name="modifier" value="1">
        <?php else: ?>
            <input type="hidden" name="ajouter" value="1">
        <?php endif; ?>

        <div class="mb-2">
            <label class="form-label">Titre de la tâche</label>
            <input class="form-control" name="titre" value="<?= $tache_a_modifier['titre'] ?? '' ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description"><?= $tache_a_modifier['description'] ?? '' ?></textarea>
        </div>

        <div class="mb-2">
            <label class="form-label">Priorité</label>
            <select class="form-select" name="priorite">
                <option value="basse" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite']=="basse")?"selected":"" ?>>Basse</option>
                <option value="moyenne" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite']=="moyenne")?"selected":"" ?>>Moyenne</option>
                <option value="haute" <?= (isset($tache_a_modifier) && $tache_a_modifier['priorite']=="haute")?"selected":"" ?>>Haute</option>
            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Date limite</label>
            <input type="date" class="form-control" name="date_limite" value="<?= $tache_a_modifier['date_limite'] ?? '' ?>">
        </div>

        <div class="mb-2">
            <label class="form-label">Responsable</label>
            <input class="form-control" name="responsable" value="<?= $tache_a_modifier['responsable'] ?? '' ?>">
        </div>

        <?php if($tache_a_modifier && $tache_a_modifier['statut'] != "terminée"): ?>
        <div class="mb-2">
            <label class="form-label">Statut</label>
            <select class="form-select" name="statut">
                <option value="à faire" <?= $tache_a_modifier['statut']=="à faire"?"selected":"" ?>>À faire</option>
                <option value="en cours" <?= $tache_a_modifier['statut']=="en cours"?"selected":"" ?>>En cours</option>
            </select>
        </div>
        <?php endif; ?>

        <button class="btn btn-success"><?= $tache_a_modifier?"Enregistrer les modifications":"Ajouter la tâche" ?></button>
    </form>

    <!-- Tableau des tâches -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Liste des tâches
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Titre</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Date limite</th>
                        <th>Responsable</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($taches as $t): ?>
                    <tr>
                        <td><?= htmlspecialchars($t['titre']) ?></td>
                        <td>
                            <span class="badge bg-<?= $t['priorite']=="haute"?"danger":($t['priorite']=="moyenne"?"warning":"secondary") ?>">
                                <?= $t['priorite'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $t['statut']=="terminée"?"success":($t['statut']=="en cours"?"info":"secondary") ?>">
                                <?= $t['statut'] ?>
                            </span>
                        </td>
                        <td><?= $t['date_limite'] ?></td>
                        <td><?= htmlspecialchars($t['responsable']) ?></td>
                        <td>
                            <a href="index.php?page=indextache&modifier=<?= $t['id'] ?>" 
                               class="btn btn-warning btn-sm <?= $t['statut']=="terminée"?"disabled":"" ?>">
                               Modifier
                            </a>

                            <a href="Traitement/action.php?supprimer=<?= $t['id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Supprimer cette tâche ?')">
                               Supprimer
                            </a>

                            <?php if($t['statut'] != "terminée"): ?>
                            <a href="Traitement/action.php?statut=<?= $t['id'] ?>" 
                               class="btn btn-info btn-sm">
                               Changer Statut
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
