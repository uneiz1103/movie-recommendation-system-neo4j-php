<?php

namespace Vilas\MovieRecommendationSystem;

use Laudis\Neo4j\ClientBuilder;
use Laudis\Neo4j\Authentication\Authenticate;
use Laudis\Neo4j\Contracts\ClientInterface;

final class Neo4j
{
    private static ?ClientInterface $client = null;

    public static function getClient(): ClientInterface
    {
        if (self::$client === null) {

            self::$client = ClientBuilder::create()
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

        return self::$client;
    }
}