<?php // It is part of https://github.com/armindeck/daamper

if(!file_exists(RAIZ . "app/views/admin/creators/{$ACR_FORM['creador']}-view.php")){
    die(Language('creator-not-found', 'alert', ['value' => "<strong>{$ACR_FORM['creador']}</strong>"]));
}
$AXR = $ACR_FORM; $AX = $AC_FORM;


$page_data = require_once __DIR__ ."/page_data.php";