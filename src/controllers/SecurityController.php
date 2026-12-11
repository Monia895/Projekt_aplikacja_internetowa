<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\UserRepository;
use PDOException;

final class SecurityController extends AppController
{
    private UserRepository $userRepository;

    public function __construct(?UserRepository $userRepository = null)
    {
        $this->userRepository = $userRepository
            ?? new UserRepository((new Database())->connect());
    }

    public function register(): void
    {
        $errors = [];
        $form = ['name' => '', 'email' => ''];

        if ($this->isPost()) {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $confirmation = (string) ($_POST['passwordConfirmation'] ?? '');
            $token = (string) ($_POST['csrfToken'] ?? '');

            $form = ['name' => $name, 'email' => $email];

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
            }
            if ($name === '') {
                $errors[] = 'Podaj imię i nazwisko.';
            }
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $errors[] = 'Podaj poprawny adres e-mail.';
            }
            if (mb_strlen($password) < 8) {
                $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
            }
            if ($password !== $confirmation) {
                $errors[] = 'Hasła nie są takie same.';
            }
            if ($errors === [] && $this->userRepository->findByEmail($email) !== null) {
                $errors[] = 'Konto dla tego adresu już istnieje.';
            }

            if ($errors === []) {
                try {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $user = new User(null, $email, $passwordHash, $name);
                    $this->userRepository->save($user);

                    $this->redirect('/login?registered=1');
                } catch (PDOException) {
                    $errors[] = 'Konto dla tego adresu już istnieje.';
                }
            }
        }

        $csrfToken = $this->csrfToken();
        $pageTitle = 'Rejestracja — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/register.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function login(): void
    {
        $errors = [];
        $email = '';
        $success = isset($_GET['registered']) ? 'Konto zostało utworzone. Możesz się zalogować.' : null;

        if ($this->isPost()) {
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $token = (string) ($_POST['csrfToken'] ?? '');

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
            } else {
                $user = $this->userRepository->findByEmail($email);

                if ($user === null || !password_verify($password, $user->getPassword())) {
                    $errors[] = 'Nieprawidłowy e-mail lub hasło.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $user->getId();
                    $_SESSION['user_email'] = $user->getEmail();
                    $_SESSION['user_name'] = $user->getName();
                    $_SESSION['logged_in_at'] = time();

                    $this->redirect('/products');
                }
            }
        }

        $csrfToken = $this->csrfToken();
        $pageTitle = 'Logowanie — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/login.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function logout(): void
    {
        if (!$this->isPost()) {
            $this->redirect('/');
        }

        $token = (string) ($_POST['csrfToken'] ?? '');

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->redirect('/login');
    }
}