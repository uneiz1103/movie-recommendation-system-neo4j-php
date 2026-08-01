<?php

namespace Vilas\MovieRecommendationSystem;

class Config
{
    public const URI = '';
    public const USERNAME = '';
    public const PASSWORD = '';
    public const DATABASE = '';

    public static function uri()
    {
        return $_ENV['NEO4J_URI'];
    }

    public static function username()
    {
        return $_ENV['NEO4J_USERNAME'];
    }

    public static function password()
    {
        return $_ENV['NEO4J_PASSWORD'];
    }

    public static function database()
    {
        return $_ENV['NEO4J_DATABASE'];
    }
}