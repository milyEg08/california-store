<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        security_log('info', 'TEST_LOG', 'usuario_prueba', [
            'message' => 'Probando logs'
        ]);

        return view('welcome_message');
    }

    public function testLog()
    {
        security_log('info', 'TEST_LOG', 'usuario_prueba');

        return "OK - revisa writable/logs/log-" . date('Y-m-d') . ".log";
    }
}
