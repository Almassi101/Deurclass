<?php
include 'Deur.php';


$mijnDeur = new Deur("Voordeur");

echo $mijnDeur->sleutelGebruiken("rechts") . "<br>"; 
echo $mijnDeur->deurOpenen() . "<br>";              
echo $mijnDeur->doorDeurLopen() . "<br>";           
