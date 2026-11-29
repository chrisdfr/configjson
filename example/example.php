<?php

/**
 * example.php
 * @Auteur: Christophe Dufour
 */

declare(strict_types=1);

use ChrisDfr\ConfigJSON\ConfigJSON as Cfg;

require dirname(__DIR__) . str_replace("/", DIRECTORY_SEPARATOR, "/vendor/autoload.php");
$configFile = dirname(__DIR__) . str_replace("/", DIRECTORY_SEPARATOR, "/config/conf.json");

try {
    $cfg = new Cfg($configFile);
}
catch(Exception $e) {
    echo $e->getMessage();
    exit(1);
}

echo "User: " . $cfg->setting["user"] . 
    " (" . $cfg->setting["infos"]["firstname"] . 
    " " . $cfg->setting["infos"]["name"] . ")";
