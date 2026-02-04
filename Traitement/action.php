<?php
require_once "requete.php";

// Ajouter ou modifier
if($_SERVER['REQUEST_METHOD']=="POST"){
    if(isset($_POST['ajouter'])){
        ajouterTache(
            $_POST['titre'],
            $_POST['description'],
            $_POST['priorite'],
            $_POST['date_limite'],
            $_POST['responsable']
        );
    }
    elseif(isset($_POST['modifier']) && isset($_POST['id'])){
        $statut = $_POST['statut'] ?? null;
        modifierTache(
            $_POST['id'],
            $_POST['titre'],
            $_POST['description'],
            $_POST['priorite'],
            $_POST['date_limite'],
            $_POST['responsable'],
            $statut
        );
    }

    header("Location: ../index.php?page=indextache");
    exit;
}

// Supprimer
if(isset($_GET['supprimer'])){
    supprimerTache($_GET['supprimer']);
    header("Location: ../index.php?page=indextache");
    exit;
}

// Changer statut
if(isset($_GET['statut'])){
    changerStatut($_GET['statut']);
    header("Location: ../index.php?page=indextache");
    exit;
}
?>
