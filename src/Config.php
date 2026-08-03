<?php

namespace Vilas\MovieRecommendationSystem;

final class Config
{
    public static function uri(): string
    {
        return $_ENV['NEO4J_URI'];
    }

    public static function username(): string
    {
        return $_ENV['NEO4J_USERNAME'];
    }

    public static function password(): string
    {
        return $_ENV['NEO4J_PASSWORD'];
    }

    public static function database(): string
    {
        return $_ENV['NEO4J_DATABASE'];
    }
}