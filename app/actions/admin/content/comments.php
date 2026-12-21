<?php // It is part of https://github.com/armindeck/daamper

$LISTA_DATOS_POST=['id_comentario','estado_comentario'];

foreach ($LISTA_DATOS_POST as $key => $value) {
    if(!isset($_POST[$value]) || empty($_POST[$value])){
        SendAlert::error(Language("do-not-modify-hidden-fields", "alert"), "../admin.php?ap=$Apartado");
    }
}

if(!file_exists(Model::CommentRoute()) || empty(Model::Comment())){
    SendAlert::error(Language("no-comments-yet", "alert"), "../admin.php?ap=$Apartado");
}

foreach (Model::CommentAll() as $key => $value) {
    if($_POST["id_comentario"] == Daamper::$scripts->hash($value["ruta"], $value["comentario"], $value["id"])){
        $id = $value["id"];
    }
}

if(!isset($id) || !in_array($_POST["estado_comentario"], ["publico", "revision", "eliminado"])){
    SendAlert::error(Language("do-not-modify-hidden-fields", "alert"), "../admin.php?ap=$Apartado");
}
$comments = Model::Comment("extras");
$comments[$id]["estado"] = secureString($_POST["estado_comentario"]);
$confirmar = Model::UpdateComment($comments, true);

function Historial($status = false) {
	$file = RAIZ . "database/files/txt/history/comments.txt";
	if (!file_exists($file)) { file_put_contents($file, 'Generado: ' . datetime()); }
	$leer = file_get_contents($file);
	$guardar = datetime() . ' ~ '.($status ? 'Modificado' : 'Fallo').' → ' . $_SESSION['id'];
	file_put_contents($file, "$guardar\n$leer");
}

if(!$confirmar){
	Historial(false);
	SendAlert::error(Language('data-no-save'), "../admin.php?ap=$Apartado");
}

Historial(true);
SendAlert::success(Language('data-save'), "../admin.php?ap=$Apartado");

$DATOS_DEFAULT = false;