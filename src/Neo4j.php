<?php

namespace Vilas\MovieRecommendationSystem;

use Laudis\Neo4j\ClientBuilder;
use Laudis\Neo4j\Authentication\Authenticate;

class Neo4j
{
    public static function getClient()
    {
        return ClientBuilder::create()
            ->withDriver(
                'default',
                Config::uri(),
                Authenticate::basic(
                    Config::username(),
                    Config::password()
                )
            )
            ->build();
    }
}