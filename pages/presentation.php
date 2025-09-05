<h1>Présentation</h1>

<h2>Regex PHP|JS</h2>
<?php
    if(preg_match("#PHP|JS#i", "Je fais du python")){
        echo "ok";
    }else{
        echo "pas PHP ni JS";
    }
?>

<h2>REGEX début / fin de chaîne</h2>

<?php
    //if(preg_match("#Bonjour!$#", "les webdevs! Bonjour!"))
    if(preg_match("#^les#", "les webdevs! Bonjour!")){
        echo "ok";
    }else{
        echo "pas bonjour au début de phrase";
    }
?>

<h2>REGEX les classes de caractères</h2>

<?php
    if(preg_match("#gr[iao]s#", "gris")){
        echo "ok";
    }else{
        echo "ni gris, ni gras, ni gros";
    }
?>

<h2>REGEX intervalles</h2>

<?php
    if(preg_match("#<h[1-6]>#", "<h7>Bonjour les webdev</h7>")){
        echo "ok";
    }else{
        echo "h1 jusque h6";
    }
    //[a-zA-Z0-9]
?>

<h2>REGEX négations</h2>

<?php
    if(preg_match("#<h[^a-z]>#", "<ha>Bonjour les webdev</ha>")){
        echo "ok";
    }else{
        echo "pas de lettre";
    }
    //[^a-zA-Z0-9]
?>
