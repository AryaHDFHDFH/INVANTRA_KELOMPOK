<?php

declare(strict_types=1);

class AuthController
{
    private User $userModel;

    public function __construct(PDO $db)
    {
        $this->userModel = new User($db);
    }

    public function showLoginForm(?string $error = null, string $oldUsername = ''): void
    {
        if (isLoggedIn()) {
            redirectTo('dashboard');
        }

        $pageTitle = 'Masuk';
        $flash = consumeFlash();

        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(): void
    {
        if (isLoggedIn()) {
            redirectTo('dashboard');
        }

        requirePostWithCsrf('login');

        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $this->showLoginForm('Username dan password wajib diisi.', $username);
            return;
        }

        try {
            $user = $this->userModel->login($username, $password);
        } catch (InvalidArgumentException $e) {
            $this->showLoginForm($e->getMessage(), $username);
            return;
        } catch (PDOException $e) {
            $this->showLoginForm(translatePdoException($e), $username);
            return;
        }

        if (!is_array($user) || !isset($user['id'])) {
            $this->showLoginForm('Username atau password tidak sesuai. Periksa kembali kredensial Anda.', $username);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'username' => (string) ($user['username'] ?? $username),
            'nama_lengkap' => (string) ($user['nama_lengkap'] ?? $user['username'] ?? $username),
        ];
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        setFlash('success', 'Selamat datang kembali, ' . $_SESSION['user']['nama_lengkap'] . '.');
        redirectTo('dashboard');
    }

    public function logout(): void
    {
        requireLogin();
        requirePostWithCsrf('dashboard');

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }

        session_destroy();

        session_start();
        setFlash('success', 'Anda telah keluar dari INVENTRA.');
        redirectTo('login');
    }
}
