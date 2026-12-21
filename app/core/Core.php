<?php // It is part of https://github.com/armindeck/daamper

class Core{
    public static string $project_name;
    public static string $project_link;
    public static string $creator_name;
    public static string $creator_link;
    public static string $version;
    public static string $state;
    public static string $updated;
    public static string $created;
    public static string $version_state;
    public static string $license;
    public static string $changelog;
    public static array $info;

    public static function init(array $core, string $license, string $changelog, array $info): void {
        self::$project_name = $core["project_name"] ?? "";
        self::$project_link = $core["project_link"] ?? "";
        self::$creator_name = $core["creator_name"] ?? "";
        self::$creator_link = $core["creator_link"] ?? "";
        self::$version = $core["version"] ?? "";
        self::$state = $core["state"] ?? "";
        self::$updated = $core["updated"] ?? "";
        self::$created = $core["created"] ?? "";
        self::$license = $license ?? "";
        self::$changelog = $changelog ?? "";
        self::$info = $info ?? "";
        self::$version_state = ($core["version"] ?? "") . "-" . ($core["state"] ?? "");
    }
}
