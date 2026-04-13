<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /*
    |--------------------------------------------------------------------------
    | Aliases de filtros
    |--------------------------------------------------------------------------
    | Aquí registramos nuestros filtros personalizados y los del framework
    */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // Filtro personalizado para autenticación y roles
        'auth'          => \App\Filters\AuthFilter::class,
    ];

    /*
    |--------------------------------------------------------------------------
    | Filtros requeridos del framework
    |--------------------------------------------------------------------------
    */
    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Filtros globales
    |--------------------------------------------------------------------------
    | Se aplican a toda la aplicación
    */
    public array $globals = [
        'before' => [
            'csrf',        //  Protección CSRF global
            'invalidchars' //  Bloquea caracteres peligrosos
        ],
        'after' => [
            'secureheaders', //  Agrega cabeceras HTTP de seguridad
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Filtros por método HTTP
    |--------------------------------------------------------------------------
    */
    public array $methods = [];

    /*
     Filtros por rutas específicas
    */
    public array $filters = [];
}
