<?php // It is part of https://github.com/armindeck/daamper

# Auth
if ($Web['ruta_completa'] == '../auth/config.php' && !isset($_SESSION['id'])){
  SendAlert::error(Language('please-login', 'alert'),
		"{$Web['directorio']}auth/login{$Web['phpex']}"
	);
}

Ruta(null,
  isset($_SESSION['cambiar_contrasena']) &&
  $Web['ruta_completa'] != '../auth/change-password.php',
  function () use ($Web) {
    SendAlert::error(Language('change-password', 'alert'),
      "{$Web['directorio']}auth/change-password{$Web['phpex']}"
    );
});

Ruta(null,
  !isset($_SESSION['id']) && $Web['ruta_completa'] == '../auth/change-password.php',
  function () use ($Web) {
    SendAlert::warning(Language('no-access', 'alert'),
      "{$Web['directorio']}auth/login{$Web['phpex']}"
    );
});

Ruta(null,
  in_array($Web['ruta_completa'], ['../auth/login.php', '../auth/register.php', '../auth/forgot-password.php']),
  function () use ($Web) {
    if(isset($_SESSION['id']) && isset($_SESSION['rol'])){
      $usuario = Model::User()[$_SESSION["id"]]["usuario"];
      header("Location: {$Web['directorio']}p/{$usuario}{$Web['phpex']}");
    }
}); ?>