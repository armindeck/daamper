<?php // It is part of https://github.com/armindeck/daamper

class Model
{
    public static string $file;
    public static array $data;

    public static function Read(string $file, array $data = null)
    {
        $file = str_replace([".json", ".php", "../", "database/"], "", $file);
        $file = str_replace("./", "", $file);
        $filePath = $file;
        if (substr($file, 0, 4) != "http") {
            $filePath = __DIR__ . "/../../database/{$file}.json";
            if (!file_exists($filePath)) {
                return [];
            }
        }

        $fileRead = file_get_contents($filePath);
        return json_decode($fileRead, true) ?? [];
    }

    public static function Save(string $file, array $data){
        $file = str_replace([".json", ".php", "../", "database/"], "", $file);
        $file = str_replace("./", "", $file);
        $file = $file[-1] == "/" ? substr($file, 0, strlen($file)-1) : $file;
        $file = $file . ".json";
        $route = RAIZ . "database/$file";
        $dirname = dirname($file) != "." ? dirname($file) . "/" : "";
        $basename = basename($file);
        if(!empty($dirname)){ createFolders("database/$dirname"); }
        return file_put_contents($route, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public static function Post(string $file, array $data = null)
    {
        return self::Read("post/" . $file, $data);
    }

    public static function User(string $file = "user", array $data = null)
    {
        return self::Read("user/" . $file, $data);
    }

    public static function UserRoute(bool $extras = false, bool $dir__database = true)
    {
        return ($dir__database ? __DIR__ . "/../../database/" : "") . "user/" . ($extras ? "extras" : "user")  . ".json";
    }

    public static function UserAll()
    {
        return mergeLists(self::User(), self::User("extras") ?? []);
    }

    public static function UserByID(int $id)
    {
        return self::UserAll()[$id];
    }

    public static function UserByUser(string $user)
    {
        foreach (self::UserAll() as $id => $data) {
            if ($user == $data["usuario"]) {
                return $data;
            }
        }
        return;
    }

    public static function InsertUser(array $data)
    {
        $users = self::UserAll();
        $users_quantity = count($users);
        $users_new_id = $users_quantity + 1;
        $data["id"] = $users_new_id;
        $users[$users_new_id] = $data;
        return self::Save(self::UserRoute(false, false), $users);
    }

    public static function UpdateUser(array $data, bool $extras = false)
    {
        return self::Save(self::UserRoute($extras, false), $data);
    }

    public static function CommentRoute(bool $extras = false, bool $dir__database = true)
    {
        return ($dir__database ? __DIR__ . "/../../database/" : "") . "comment/" . ($extras ? "extras" : "comment")  . ".json";
    }

    public static function Comment(string $file = "comment", array $data = null)
    {
        return self::Read("comment/" . $file, $data);
    }

    public static function CommentAll()
    {
        $user = self::Read("comment/comment");
        $user_extras = self::Read("comment/extras") ?? [];
        return mergeLists($user, $user_extras);
    }

    public static function UpdateComment(array $data, bool $extras = false)
    {
        return self::Save(self::CommentRoute($extras, false), $data);
    }

    public static function Config(string $file = "config", array $data = null)
    {
        return self::Read("config/" . $file, $data);
    }

    public static function Other(string $file, array $data = null)
    {
        return self::Read("other/" . $file, $data);
    }

    public static function Creator(string $file, array $data = null)
    {
        return self::Read("creator/" . $file, $data);
    }

    public static function CreateEntry(string $route, string $directorio = "./")
    {
        return createEntryClassic($route, $directorio);
    }
}
