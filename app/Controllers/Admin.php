<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'admin') {
            // Log de seguridad: Acceso denegado a panel de administración para monitoreo y auditoría
            log_message('warning', 'Acceso denegado - Usuario: ' . session()->get('email') . ' intento acceder a ADMIN desde IP: ' . $this->request->getIPAddress());

            return redirect()->to('/dashboard')
                ->with('error', 'No tienes permisos para acceder.');
        }

        return view('admin');
    }
}