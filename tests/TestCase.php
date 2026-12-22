<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        $app['config']->set('database.default', 'mysql');
        $app['config']->set('database.connections.mysql.database', 'testing');
        $app['db']->purge('mysql');

        $database = $app['db']->connection()->getDatabaseName();

        if ($database !== 'testing') {
            throw new RuntimeException("Tests must run against the testing database, got [{$database}].");
        }

        return $app;
    }
}
