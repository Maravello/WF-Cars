<?php
include_once("modele\modele_LesEnfants.php");
$enfant = chercherEnfant($_GET["Value"]);

include_once("vue/vue_modifier.php");

