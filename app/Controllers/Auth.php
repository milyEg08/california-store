<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private string $recaptchaSecret = '6Ldmr4gsAAAAACQWFjJDFHnjRiKQyTfZes9MSKVa';

    public function register()
    {
        return view('register');
    }

    public function save()
    {
        helper(['form']);

        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]'
                . '|regex_match[/[A-Z]/]'
                . '|regex_match[/[a-z]/]'
                . '|regex_match[/[^a-zA-Z0-9]/]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $name     = esc($this->request->getPost('name'));
        $email    = esc($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        if ($this->tieneConsecutivos($password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'No se permiten caracteres consecutivos.');
        }

        $userModel = new UserModel();

        $userModel->save([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'employee'
        ]);

        $this->logSeguridad('info', 'REGISTRO', $email);

        return redirect()->to('/register')
            ->with('success', 'Usuario registrado correctamente');
    }

    public function login()
    {
        return view('login');
    }

    public function auth()
    {
        $session = session();
        $model   = new UserModel();

        $captchaResponse = $this->request->getPost('g-recaptcha-response');

        if (empty($captchaResponse)) {
            $this->logSeguridad('warning', 'CAPTCHA_VACIO', 'guest');
            return redirect()->back()->with('error', 'Completa el CAPTCHA.');
        }

        if (!$this->verifyCaptcha($captchaResponse)) {
            $this->logSeguridad('warning', 'CAPTCHA_INVALIDO', 'guest');
            return redirect()->back()->with('error', 'CAPTCHA inválido.');
        }

        $email    = esc($this->request->getPost('email'));
        $password = $this->request->getPost('password');

        $user = $model->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            $this->logSeguridad('info', 'LOGIN_EXITOSO', $email);

            $session->set([
                'id'        => $user['id'],
                'name'      => $user['name'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'logged_in' => true
            ]);

            return redirect()->to('/dashboard');
        }

        $this->logSeguridad('warning', 'LOGIN_FALLIDO', $email);

        return redirect()->back()->with('error', 'Credenciales incorrectas');
    }

    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function forgot()
    {
        return view('forgot');
    }

    public function sendReset()
    {
        $email = esc($this->request->getPost('email'));
        $model = new UserModel();

        $user = $model->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'El correo no existe.');
        }

        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $model->update($user['id'], [
            'reset_token'   => $token,
            'reset_expires' => $expires
        ]);

        $link = base_url("reset/$token");

        $this->logSeguridad('info', 'RECUPERACION_PASSWORD', $email);

        return redirect()->back()->with('success', "Link de recuperación: $link");
    }

    public function reset($token)
    {
        $model = new UserModel();

        $user = $model->where('reset_token', $token)
                      ->where('reset_expires >=', date('Y-m-d H:i:s'))
                      ->first();

        if (!$user) {
            return redirect()->to('/login')
                ->with('error', 'Token inválido o expirado.');
        }

        return view('reset', ['token' => $token]);
    }

    public function updatePassword()
    {
        $token    = $this->request->getPost('token');
        $password = $this->request->getPost('password');

        $model = new UserModel();

        $user = $model->where('reset_token', $token)
                      ->where('reset_expires >=', date('Y-m-d H:i:s'))
                      ->first();

        if (!$user) {
            return redirect()->to('/login')
                ->with('error', 'Token inválido.');
        }

        if ($this->tieneConsecutivos($password)) {
            return redirect()->back()
                ->with('error', 'No se permiten caracteres consecutivos.');
        }

        $model->update($user['id'], [
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'reset_token'   => null,
            'reset_expires' => null
        ]);

        $this->logSeguridad('info', 'CAMBIO_PASSWORD', $user['email']);

        return redirect()->to('/login')
            ->with('success', 'Contraseña actualizada correctamente.');
    }

    /*
    |------------------------------------------------------------------
    | LOGS
    |------------------------------------------------------------------
    */
    private function logSeguridad($nivel, $evento, $usuario)
    {
        $ipLocal  = $this->request->getIPAddress();
        $ipPublic = $this->obtenerIPPublica();

        log_message(
            $nivel,
            $evento . ' - Usuario: ' . $usuario .
            ' | IP local: ' . $ipLocal .
            ' | IP del servidor: ' . $ipPublic
        );
    }

    private function obtenerIPPublica(): string
    {
        try {
            $hostname = gethostname();
            $ips      = dns_get_record($hostname, DNS_A + DNS_AAAA);

            if (!empty($ips)) {
                $resultado = [];
                foreach ($ips as $record) {
                    if (isset($record['ip']))   $resultado[] = $record['ip'];
                    if (isset($record['ipv6'])) $resultado[] = $record['ipv6'];
                }
                if (!empty($resultado)) {
                    return implode(' / ', $resultado);
                }
            }

            // Fallback simple
            $ip = gethostbyname($hostname);
            return ($ip !== $hostname) ? $ip : 'No disponible';

        } catch (\Exception $e) {
            log_message('error', 'IP error: ' . $e->getMessage());
            return 'No disponible';
        }
    }

    /*
    |------------------------------------------------------------------
    | CAPTCHA
    |------------------------------------------------------------------
    */
    private function verifyCaptcha(string $token): bool
    {
        try {
            $url  = 'https://www.google.com/recaptcha/api/siteverify';
            $data = http_build_query([
                'secret'   => $this->recaptchaSecret,
                'response' => $token
            ]);

            $options = [
                'http' => [
                    'method'  => 'POST',
                    'header'  => 'Content-Type: application/x-www-form-urlencoded',
                    'content' => $data,
                ]
            ];

            $context = stream_context_create($options);
            $result  = file_get_contents($url, false, $context);

            if ($result === false) {
                log_message('error', 'No se pudo contactar a Google reCAPTCHA');
                return false;
            }

            $response = json_decode($result, true);
            log_message('debug', 'CAPTCHA response: ' . json_encode($response));

            return $response['success'] ?? false;

        } catch (\Exception $e) {
            log_message('error', 'Error verificando CAPTCHA: ' . $e->getMessage());
            return false;
        }
    }

    /*
    |------------------------------------------------------------------
    | CONSECUTIVOS
    |------------------------------------------------------------------
    */
    private function tieneConsecutivos($password)
    {
        if (preg_match('/012|123|234|345|456|567|678|789/', $password)) {
            return true;
        }

        $alphabet = 'abcdefghijklmnopqrstuvwxyz';

        for ($i = 0; $i < strlen($alphabet) - 2; $i++) {
            if (stripos($password, substr($alphabet, $i, 3)) !== false) {
                return true;
            }
        }

        return false;
    }
}
