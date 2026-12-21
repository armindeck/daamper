<?php // It is part of https://github.com/armindeck/daamper

$LISTA_DATOS_POST=[
	'page_name','page_link','timezone',
	'page_published','language','theme', 'color', "captcha_public", "captcha_private",'php','errores',
];

foreach ($LISTA_DATOS_POST as $key => $value) {
	if(!isset($_POST[$value])){ $_POST[$value]=''; }
	$_POST[$value]=secureString($_POST[$value]);
}

$_POST['page_link'] = rtrim($_POST['page_link'], '/');

if(!empty($_POST['php'])){
	$_POST['php'] = '.php';
}

$DATOS_DEFAULT = true;