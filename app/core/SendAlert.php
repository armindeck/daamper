<?php // It is part of https://github.com/armindeck/daamper

class SendAlert {
	private static array $types;

	public static function init(array $types = []): void {
		self::$types = $types;
	}
	
	private static function send(string $type = "success", string $text = "", string $route = "", array $tmp = []){
		$type = !in_array($type, self::$types) ? "default" : $type;
		
		$_SESSION['sendAlert'] = ["type" => $type, "text" => $text];
		if(!empty($tmp)){ $_SESSION['tmpForm'] = $tmp; }
		if(!empty($route)){ header("Location: $route"); exit; }
	}
	public static function success(string $text, string $route, array $tmp = []){
		return self::send("success", $text, $route, $tmp);
	}
	public static function warning(string $text, string $route, array $tmp = []){
		return self::send("warning", $text, $route, $tmp);
	}
	public static function error(string $text, string $route, array $tmp = []){
		return self::send("error", $text, $route, $tmp);
	}
	public static function info(string $text, string $route, array $tmp = []){
		return self::send("info", $text, $route, $tmp);
	}
	public static function refresh(string $text, string $route, array $tmp = []){
		return self::send("refresh", $text, $route, $tmp);
	}
}
