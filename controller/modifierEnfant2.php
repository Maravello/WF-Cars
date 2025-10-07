<?php
include_once("modele/modele_LesEnfants.php");

$id = $_POST['id'] ?? null;
if (!$id) {
    echo "ID manquant dans le POST";
    exit;
}

$data = [
    'adresse'           => $_POST['adresse'] ?? '',
    'commentaire'       => $_POST['commentaire'] ?? '',
    'date_inscription'  => !empty($_POST['date_inscription']) ? $_POST['date_inscription'] . 'T00:00:00' : null,
    'date_intervention' => !empty($_POST['date_intervention']) ? $_POST['date_intervention'] . 'T00:00:00' : null,
    'date_naissance'    => !empty($_POST['date_naissance']) ? $_POST['date_naissance'] . 'T00:00:00' : null,
    'email'             => $_POST['email'] ?? '',
    'nom'               => $_POST['nom'] ?? '',
    'nom_parent'        => $_POST['nom_parent'] ?? '',
    'prenom'            => $_POST['prenom'] ?? '',
    'prenom_parent'     => $_POST['prenom_parent'] ?? '',
    'sexe'              => $_POST['sexe'] ?? '',
    'telephone'         => $_POST['telephone'] ?? '',
];

$modifier = modifierEnfant($id, $data);
var_dump($modifier); // affiche la réponse brute
exit;

if ($modifier) {
   // header("Location: index.php");
    exit;
} else {
    echo "Erreur lors de la modification.";
}
