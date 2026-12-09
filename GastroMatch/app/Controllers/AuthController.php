<?php
namespace App\Controllers;

use App\Core\View;
use App\Models\User;
use App\Models\Recipe;

class AuthController {
    public function landing(): void {
        $filters = ['q'=>'','category'=>'Todas','diet'=>'Todas as dietas','difficulty'=>'Qualquer nível','max_time'=>''];
        $recipes = Recipe::filter($filters);
        View::render('pages/home', compact('recipes', 'filters'));
    }

    public function loginForm(): void {
        View::render('auth/login');
    }

    public function login(): void {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password,$user['password'])) {
            set_flash('error', 'E-mail ou senha inválidos.');
            redirect('/login');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user;
        set_flash('success', "Bem-vindo(a) de volta, {$user['name']}!");
        if ($user['role'] === 'admin') redirect('/admin');
        if ($user['role'] === 'creator') redirect('/painel-chef');
        redirect('/explorar');
    }

    public function registerForm(): void {
        View::render('auth/register');
    }

    public function register(): void {
        $cities = [
            'Joinville, SC' => [-26.3044, -48.8487],
            'Curitiba, PR'  => [-25.4284, -49.2733],
            'São Paulo, SP' => [-23.5505, -46.6333],
        ];
        $city =$_POST['city'] ?? 'Joinville, SC';
        [$lat,$lon] = $cities[$city] ?? [-26.3044, -48.8487];

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            set_flash('error', 'Informe nome, e-mail válido e senha com pelo menos 8 caracteres.');
            redirect('/register');
        }
        if (User::findByEmail($email)) {
            set_flash('error', 'Este e-mail já está cadastrado.');
            redirect('/register');
        }

        $id = User::create([
            'name'      => $name,
            'email'     => $email,
            'password'  => $password,
            'city'      => $city,
            'latitude'  => $lat,
            'longitude' => $lon,
        ]);

        session_regenerate_id(true);
        $_SESSION['user'] = User::findById($id);
        set_flash('success', 'Conta criada com sucesso!');
        redirect('/explorar');
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('/');
    }
}