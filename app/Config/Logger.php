<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Log\Handlers\FileHandler;

class Logger extends BaseConfig
{
    /**
     * --------------------------------------------------------------------------
     * Error Logging Threshold
     * --------------------------------------------------------------------------
     * 9 = registra TODOS los niveles (ideal para desarrollo)
     */
    public $threshold = 9;

    /**
     * --------------------------------------------------------------------------
     * Date Format for Logs
     * --------------------------------------------------------------------------
     */
    public string $dateFormat = 'Y-m-d H:i:s';

    /**
     * --------------------------------------------------------------------------
     * Log Handlers
     * --------------------------------------------------------------------------
     */
    public array $handlers = [

        FileHandler::class => [
            'handles' => [
                'critical',
                'alert',
                'emergency',
                'debug',
                'error',
                'info',
                'notice',
                'warning',
            ],

            // nombre de extensión
            'fileExtension' => 'log',

            // permisos del archivo
            'filePermissions' => 0644,
            'path' => WRITEPATH . 'logs/',

            'dateFormat' => 'Y-m-d H:i:s',
        ],
    ];
}