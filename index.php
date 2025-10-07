<?php




if(!isset($_GET["Section"])or $_GET["Section"] == null){
    include_once("controller/menu.php");
}elseif($_GET["Section"] == "LesEnfants"){
    include_once("controller/LesEnfants.php");
}elseif($_GET["Section"] == "modifier" && !empty($_GET["Value"])) {
    include_once("controller/modifierEnfant.php");
}elseif($_GET["Section"] == "modifier2"){
include_once("controller/modifierEnfant2.php");
}