<?php
declare(strict_types=1);

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::autenticado()) {
            redirigir('admin');
        }

        if ($this->esPost()) {
            csrf_verificar();

            $usuario  = $this->entrada('usuario');
            $password = (string) ($_POST['password'] ?? '');

            if ($usuario === '' || $password === '') {
                flash('error', 'Ingresa tu usuario y contrasena.');
                redirigir('login');
            }

            // Limite simple de intentos por sesion
            $_SESSION['intentos'] = (int) ($_SESSION['intentos'] ?? 0);
            if ($_SESSION['intentos'] >= 5) {
                flash('error', 'Demasiados intentos fallidos. Cierra el navegador y vuelve a intentarlo.');
                redirigir('login');
            }

            if (Auth::intentar($usuario, $password)) {
                unset($_SESSION['intentos']);
                flash('exito', 'Bienvenido al panel administrativo.');
                redirigir('admin');
            }

            $_SESSION['intentos']++;
            flash('error', 'Usuario o contrasena incorrectos.');
            redirigir('login');
        }

        $this->vista('auth.login', ['titulo' => 'Acceso administrativo'], 'limpio');
    }

    public function logout(): void
    {
        Auth::cerrarSesion();
        flash('exito', 'Sesion cerrada correctamente.');
        redirigir('login');
    }
}
