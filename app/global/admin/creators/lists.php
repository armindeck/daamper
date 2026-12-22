<?php // It is part of https://github.com/armindeck/daamper

// ----- Juego -----
$read_tags = Model::Read("creator/list-tags");
$lista_generos = $read_tags["genres-game"];
$lista_motores = $read_tags["game-engine"];
$lista_os_requisitos = $read_tags["os-requirements"];
$lista_os = $read_tags["os"];
$lista_estados = $read_tags["status-software"];

// ----- Anime Entrada -----
$lista_categorias = [];
foreach (Model::Read("creator/list-tags")["genres-anime"] ?? [] as $value) {
    $lista_categorias[$value] = Language(["categories-tags", $value]);
}