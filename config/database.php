<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Database Connection Name
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the database connections below you wish
    | to use as your default connection for database operations. This is
    | the connection which will be utilized unless another connection
    | is explicitly specified when you execute a query / statement.
    |
    */

    'default' => env('DB_CONNECTION', 'sqlite'),

    /*
    |--------------------------------------------------------------------------
    | Database Connections
    |--------------------------------------------------------------------------
    |
    | Below are all of the database connections defined for your application.
    | An example configuration is provided for each database system which
    | is supported by Laravel. You're free to add / remove connections.
    |
    */

    'connections' => [

        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => env('DB_FOREIGN_KEYS', true),
            'busy_timeout' => null,
            'journal_mode' => null,
            'synchronous' => null,
            'transaction_mode' => 'DEFERRED',
        ],

        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'mariadb' => [
            'driver' => 'mariadb',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
            ]) : [],
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '5432'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8'),
            'prefix' => '',
            'prefix_indexes' => true,
            'search_path' => 'public',
            'sslmode' => 'prefer',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', 'localhost'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'forge'),
            'username' => env('DB_USERNAME', 'forge'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
            'prefix' => '',
            'prefix_indexes' => true,
            
            // ✅ OPCIONES CRÍTICAS PARA SQL SERVER
            'options' => [
                \PDO::SQLSRV_ATTR_ENCODING => \PDO::SQLSRV_ENCODING_UTF8,
            ],
            'trust_server_certificate' => true, // ✅ MUY IMPORTANTE
            'encrypt' => true, // ✅ IMPORTANTE
            'loginTimeout' => 60,
            'ConnectRetryCount' => 3,
            'ConnectRetryInterval' => 10,
        ],

         'conexion1' => [
            'driver' => env('DB_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB_DATABASE', 'rt_secury'),
            'username' => env('DB_USERNAME', 'sa'),
            'password' => env('DB_PASSWORD', ''),
            'encrypt' => env('DB_ENCRYPT', 'yes'),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'prefix' => '',
            'schema' => 'public',
        ],
                'conexion2' => [
            'driver' => env('DB1_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB1_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB1_DATABASE', ''),
            'username' => env('DB1_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB1_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion3' => [
            'driver' => env('DB2_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB2_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB2_DATABASE', ''),
            'username' => env('DB2_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB2_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion4' => [
            'driver' => env('DB3_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB3_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB3_DATABASE', ''),
            'username' => env('DB3_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB3_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion5' => [
            'driver' => env('DB4_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB4_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB4_DATABASE', ''),
            'username' => env('DB4_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB4_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion6' => [
            'driver' => env('DB5_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB5_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB5_DATABASE', ''),
            'username' => env('DB5_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB5_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion7' => [
            'driver' => env('DB6_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB6_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB6_DATABASE', ''),
            'username' => env('DB6_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB6_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion8' => [
            'driver' => env('DB7_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB7_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB7_DATABASE', ''),
            'username' => env('DB7_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB7_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion9' => [
            'driver' => env('DB8_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB8_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB8_DATABASE', ''),
            'username' => env('DB8_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB8_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

        'conexion10' => [
            'driver' => env('DB9_CONNECTION', env('DB_CONNECTION', 'sqlsrv')),
            'host' => env('DB9_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '1433'),
            'database' => env('DB9_DATABASE', ''),
            'username' => env('DB9_USERNAME', env('DB_USERNAME', 'sa')),
            'password' => env('DB9_PASSWORD', env('DB_PASSWORD', '')),
            'trust_server_certificate' => env('DB_TRUST_SERVER_CERTIFICATE', true),
            'charset' => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix' => '',
            'strict' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Migration Repository Table
    |--------------------------------------------------------------------------
    |
    | This table keeps track of all the migrations that have already run for
    | your application. Using this information, we can determine which of
    | the migrations on disk haven't actually been run on the database.
    |
    */

    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Redis Databases
    |--------------------------------------------------------------------------
    |
    | Redis is an open source, fast, and advanced key-value store that also
    | provides a richer body of commands than a typical key-value system
    | such as Memcached. You may define your connection settings here.
    |
    */

    'redis' => [

        'client' => env('REDIS_CLIENT', 'phpredis'),

        'options' => [
            'cluster' => env('REDIS_CLUSTER', 'redis'),
            'prefix' => env('REDIS_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-database-'),
            'persistent' => env('REDIS_PERSISTENT', false),
        ],

        'default' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_DB', '0'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

        'cache' => [
            'url' => env('REDIS_URL'),
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'username' => env('REDIS_USERNAME'),
            'password' => env('REDIS_PASSWORD'),
            'port' => env('REDIS_PORT', '6379'),
            'database' => env('REDIS_CACHE_DB', '1'),
            'max_retries' => env('REDIS_MAX_RETRIES', 3),
            'backoff_algorithm' => env('REDIS_BACKOFF_ALGORITHM', 'decorrelated_jitter'),
            'backoff_base' => env('REDIS_BACKOFF_BASE', 100),
            'backoff_cap' => env('REDIS_BACKOFF_CAP', 1000),
        ],

    ],

];
