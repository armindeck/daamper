<?php // It is part of https://github.com/armindeck/daamper

if (isset($_SESSION['id']) || isset($_SESSION['rol'])) {
	if (!file_exists(Model::UserRoute())) {
		unset($_SESSION['id']);
		unset($_SESSION['rol']);
		SendAlert::error(
			Language('user-not-found', 'alert'),
			"{$Web['directorio']}auth/register{$Web['phpex']}"
		);
	}
	$usu = Model::User();
	if (!isset($usu[$_SESSION['id']]) or !isset($usu[$_SESSION['id']]['rol'])) {
		unset($_SESSION['id']);
		unset($_SESSION['rol']);
		SendAlert::error(
			Language('user-not-exist', 'alert'),
			"{$Web['directorio']}auth/login{$Web['phpex']}"
		);
	}

	if (file_exists(Model::UserRoute(true))) {
		$usu = Model::UserAll();
		if ($usu[$_SESSION['id']]['estado'] != 'publico') {
			unset($_SESSION['id']);
			unset($_SESSION['rol']);
			SendAlert::error(
				Language('user-suspended-deleted', 'alert'),
				"{$Web['directorio']}auth/login{$Web['phpex']}"
			);
		}
	}
	if ($_SESSION['rol'] != $usu[$_SESSION['id']]['rol']) {
		unset($_SESSION['id']);
		unset($_SESSION['rol']);
		SendAlert::error(
			Language('role-mismatch', 'alert'),
			"{$Web['directorio']}auth/login{$Web['phpex']}"
		);
	}
}
