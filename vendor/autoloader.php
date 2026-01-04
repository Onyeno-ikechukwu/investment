<?php

spl_autoload_register("AutoLoaderFunction");


function AutoLoaderFunction($className) {
    require_once "../classes/helper/functions.php";
    $baseDir = __DIR__ . "/../classes/";

    $namespacePrefix = "app\\";
    $prefixLength = strlen($namespacePrefix);
    
    if (strncmp($namespacePrefix, $className, $prefixLength) !== 0) {
        return;
    }

    $relativeClass = substr($className, $prefixLength);

    
    $filePath = $baseDir . str_replace('\\', '/', $relativeClass) . ".php";

    if (file_exists($filePath)) {
        require_once $filePath;
    } else {
        return false;
    }
}

