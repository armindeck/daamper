<?php // It is part of https://github.com/armindeck/daamper

class Config{
    public static array $config;
    public static array $admin;
    public static array $scripts;
    public static array $ads;
    public static array $htaccess;
    public static array $captcha;
    public static array $default;
    public static array $language;
    public static array $commands;
    public static array $timezone;
    public static array $template_commands;

    public static function init(array $config, array $admin, array $language, array $default, array $commands, array $timezone, array $template_commands): void {
        self::$config = $config["config"] ?? [];
        self::$admin = $admin ?? [];
        self::$language = $language ?? [];
        self::$commands = $commands ?? [];
        self::$timezone = $timezone ?? [];
        self::$scripts = $config["scripts"] ?? [];
        self::$ads = $config["ads"] ?? [];
        self::$htaccess = $config["htaccess"] ?? [];
        self::$captcha = ["public" => $config["config"]["captcha_public"] ?? "",  "private" => $config["config"]["captcha_private"] ?? ""];
        self::$default = $default ?? [];
        self::$template_commands = $template_commands ?? [];
    }

    public static function all(): array {
        return [
            "config" => self::$config,
            "admin" => self::$admin,
            "scripts" => self::$scripts,
            "ads" => self::$ads,
            "htaccess" => self::$htaccess,
            "captcha" => self::$captcha,
            "language" => self::$language,
            "default" => self::$default,
            "commands" => self::$commands,
            "timezone" => self::$timezone,
            "template_commands" => self::$template_commands
        ];
    }
}
