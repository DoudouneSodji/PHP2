<?php
require_once "db.php";
function getStats(){
    $taches = getTaches();
    $total = count($taches);
    $terminees = 0;
    $retard = 0;

    foreach($taches as $t){
        if($t['statut']=="terminée") $terminees++;

        // 👉 Gestion des retards
        if($t['statut']!="terminée" && strtotime($t['date_limite']) < time()){
            $retard++;
        }
    }

    $pourcent = $total ? round(($terminees/$total)*100,2) : 0;
    return compact("total","terminees","pourcent","retard");
}

// Récupérer toutes les tâches
function getTaches(){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM taches ORDER BY date_creation DESC");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer une tâche par ID
function getTacheById($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Ajouter une tâche
function ajouterTache($titre,$description,$priorite,$date_limite,$responsable){
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO taches(titre,description,priorite,statut,date_creation,date_limite,responsable) VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$titre,$description,$priorite,"à faire",date("Y-m-d"),$date_limite,$responsable]);
}

// Supprimer une tâche
function supprimerTache($id){
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM taches WHERE id=?");
    $stmt->execute([$id]);
}

// Modifier une tâche (uniquement si non terminée)
function modifierTache($id, $titre, $description, $priorite, $date_limite, $responsable, $statut = null){
    global $pdo;
    $t = getTacheById($id);

    if($t && $t['statut'] != "terminée"){
        if($statut === null) $statut = $t['statut']; // garde l'ancien statut si non fourni
        $stmt = $pdo->prepare("
            UPDATE taches 
            SET titre=?, description=?, priorite=?, date_limite=?, responsable=?, statut=?
            WHERE id=?
        ");
        $stmt->execute([$titre,$description,$priorite,$date_limite,$responsable,$statut,$id]);
    }
}

// Changer le statut (à faire → en cours → terminée)
function changerStatut($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT statut FROM taches WHERE id=?");
    $stmt->execute([$id]);
    $t = $stmt->fetch(PDO::FETCH_ASSOC);
    if($t){
        if($t['statut']=="à faire") $nv="en cours";
        elseif($t['statut']=="en cours") $nv="terminée";
        else $nv="terminée";

        $u = $pdo->prepare("UPDATE taches SET statut=? WHERE id=?");
        $u->execute([$nv,$id]);
    }
}

function estEnRetard($tache){
    if($tache['statut'] != "terminée" && !empty($tache['date_limite'])){
        return strtotime($tache['date_limite']) < strtotime(date("Y-m-d"));
    }
    return false;
}

?>
