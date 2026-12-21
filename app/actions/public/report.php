<?php // It is part of https://github.com/armindeck/daamper

$Web['directorio'] = '../'; $Web['ruta'] = 'process/report.php';
require_once $Web['directorio'].'app/controller/admin.php';

if (!isset($_POST['reportar']) || !isset($_SESSION['id'])) {
    SendAlert::warning(Language("login-or-do-not-modify-hidden-fields", "alert"), $Web['directorio']);
}

$lista = ['motivos', 'motivos_texto', 'token-comentario', 'resultado', 'resultado_verificar'];
foreach ($lista as $key => $value) {
    if (!isset($_POST[$value]) || empty($_POST[$value])) {
        SendAlert::error(Language("fill-all-fields", "alert"), "report" . $Web['phpex']);
    }
    $post[$value] = secureString($_POST[$value]);
}

$ruta = $Web['directorio'] . "report" . $Web['phpex'] . '?r=' . $post['token-comentario'];

if (Daamper::$scripts->SimpleToken($_POST['resultado']) !== $_POST['resultado_verificar']) {
    SendAlert::warning(Language("incorrect-sum", "alert"), $ruta);
}
$comentarios = [];
if (file_exists(Model::CommentRoute())){ $comentarios = Model::CommentAll(); }
if (count($comentarios) <= 0) {
    SendAlert::error(Language("no-comments-yet", "alert"), "report" . $Web['phpex']);
}
for ($i = 1; $i <= count($comentarios); $i++) {
    if (Daamper::$scripts->SimpleToken($i) == $post['token-comentario']) { $id = $i; $encontro = true; break; }
}
if (!isset($encontro)) {
    SendAlert::error(Language("comment-to-report-not-exist", "alert"), "report" . $Web['phpex']);
}

if ($comentarios[$id]['estado'] != 'publico') {
    header("Location: report{$Web['phpex']}?r={$post['token-comentario']}");
}

$post['fecha'] = datetime();

if (!file_exists(Model::CommentRoute(true))) { Model::Save(Model::CommentRoute(true, false), []); }
$file_comentarios_extras_leer = Model::Comment("extras");

$reportes = 1;
$conteo = 0;
if (isset($comentarios[$id]['reportes'])) { $reportes = count($comentarios[$id]['reportes']) + 1;
    foreach ($comentarios[$id]['reportes'] as $key => $value) {
        if ($value['id_usuario'] == $_SESSION['id']) {
            SendAlert::warning(Language("report-already-sent", "alert"), $ruta);
        }
        $conteo++;
    }
}
$file_comentarios_extras_leer[$id]['reportes'][$reportes] = ['id_usuario' => $_SESSION['id'], 'motivos' => $post['motivos'], 'motivos_texto' => $post['motivos_texto'], 'fecha' => $post['fecha']];
$resultado = Model::UpdateComment($file_comentarios_extras_leer, true);
if ($resultado) {
    if ($conteo % 3 == 0 && $conteo != 0) {
        $file_comentarios_extras_leer[$id]['estado'] = 'revision';
        Model::UpdateComment($file_comentarios_extras_leer, true);
    }
    SendAlert::success(Language("comment-reported", "alert"), $ruta);
}
SendAlert::error(Language("failed-to-report-comment", "alert"), $ruta);