<?php
// À inclure juste après session_start() : page réservée aux personnes connectées
if (!isset($_SESSION["id"])) {
    header("Location: mon-espace.php");
    exit;
} 