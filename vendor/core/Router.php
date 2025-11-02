<?php

namespace core;

/**
 * Класс Router - простой маршрутизатор для обработки URL и вызова соответствующих контроллеров
 *
 */
class Router
{
    /**
     * @var array $routes Массив всех зарегистрированных маршрутов
     * Формат: ['регулярное выражение' => ['controller' => 'имя', 'action' => 'действие']]
     */
    protected static $routes = [];

    /**
     * @var array $route Текущий обработанный маршрут
     * Содержит параметры контроллера и действия для текущего запроса
     */
    protected static $route = [];

    /**
     * Добавляет новый маршрут в систему
     *
     * @param string $regexp Регулярное выражение для URL
     * @param array $route Параметры маршрута ['controller' => 'имя', 'action' => 'действие']
     */
    public static function add($regexp, $route = [])
    {
        self::$routes[$regexp] = $route;
    }

    /**
     * Возвращает все зарегистрированные маршруты
     *
     * @return array Массив всех маршрутов
     */
    public static function getRoutes()
    {
        return self::$routes;
    }

    /**
     * Проверяет, соответствует ли URL какому-либо маршруту
     *
     * @param string $url URL для проверки
     * @return bool true если маршрут найден, false если нет
     */
    public static function matchRoute($url)
    {
        foreach (self::$routes as $pattern => $route)
        {
            // Проверяем соответствие URL регулярному выражению маршрута
            if (preg_match($pattern, $url, $matches))
            {
                // Обрабатываем именованные группы из регулярного выражения
                foreach ($matches as $k => $v)
                {
                    if (is_string($k))
                    {
                        $route[$k] = $v;
                    }
                }

                // Устанавливаем действие по умолчанию, если не указано
                if (!isset($route['action']))
                {
                    $route['action'] = 'index';
                }

                // Сохраняем обработанный маршрут
                self::$route = $route;

                return true;
            }
        }
        return false;
    }

    /**
     * Преобразует строку в UpperCamelCase формат
     * Пример: 'user-profile' -> 'UserProfile'
     *
     * @param string $name Имя для преобразования
     * @return string Имя в формате UpperCamelCase
     */
    private static function upperCamelCase($name)
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $name)));
    }

    /**
     * Преобразует строку в lowerCamelCase формат
     * Пример: 'user-profile' -> 'userProfile'
     *
     * @param string $name Имя для преобразования
     * @return string Имя в формате lowerCamelCase
     */
    public static function lowerCamelCase($name)
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $name))));
    }

    /**
     * Основной метод для обработки URL и вызова соответствующего контроллера
     *
     * @param string $url URL для обработки
     */
    public static function dispatch($url)
    {
        // Проверяем соответствие URL какому-либо маршруту
        if(self::matchRoute($url)){

            // Преобразуем имя контроллера в UpperCamelCase
            $controller = self::upperCamelCase(self::$route['controller']);

            // Преобразуем имя действия в lowerCamelCase
            $action = self::lowerCamelCase(self::$route['action']);

            // Проверяем существование класса контроллера
            if (class_exists($controller))
            {
                $classObj = new $controller;

                // Проверяем существование метода действия
                if (method_exists($classObj, $action))
                {
                    $classObj->$action();
                }
            }

        } else
        {
            // Если маршрут не найден, возвращаем 404 ошибку
            http_response_code(404);
        }
    }
}