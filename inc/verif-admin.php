<?php
// À inclure juste après session_start() : page réservée à l'administrateur
require "inc/verif-connecte.php";

if ($_SESSION["role"] != "admin") {
    header("Location: espace.php");
    exit;
} 