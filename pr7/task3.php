<?php
header("Content-Type: text/html; charset=UTF-8");
class Config {
    private static array $settings = [];
    public static function set(string $key, mixed $value): void {
        self::$settings[$key] = $value;
    }
    public static function get(string $key, mixed $default = null): mixed {
        if (array_key_exists($key, self::$settings)) {
            return self::$settings[$key];
        }
        return $default;
    }
    public static function all(): array {
        return self::$settings;
    }
    public static function remove(string $key): void {
        unset(self::$settings[$key]);
    }
}
Config::set('name', 'Мой сайт');
Config::set('language', 'ru');
Config::set('debug', true);
Config::set('port', 8080);
echo 'Название: ' . Config::get('name') . '<br>';
echo 'Несуществующий ключ theme: ' . Config::get('theme', 'light') . '<br>';
echo 'Все настройки:<pre>'; print_r(Config::all()); echo '</pre>';
Config::remove('debug');
echo 'После удаления debug:<pre>'; print_r(Config::all()); echo '</pre>';
