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
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

            if ($name === '' || $email === '' || $password === '') {
                $error = 'Wszystkie pola są wymagane.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Podaj poprawny adres e-mail.';
            } elseif (strlen($password) < 6) {
                $error = 'Hasło musi mieć co najmniej 6 znaków.';
            } elseif ($password !== $confirmPassword) {
                $error = 'Hasła nie są identyczne.';
            } elseif ($this->userRepository->findByEmail($email) !== null) {
                $error = 'Konto z tym adresem e-mail już istnieje.';
            } else {
                try {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $user = new User(null, $email, $hashedPassword, $name);
                    $this->userRepository->save($user);

                    header('Location: /login?registered=1');
                    exit;
                } catch (PDOException) {
                    $error = 'Nie udało się utworzyć konta. Spróbuj ponownie.';
                }
            }
        }

        $pageTitle = 'Rejestracja — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/register.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function login(): void
    {
        $error = null;
        $success = isset($_GET['registered']) ? 'Konto zostało utworzone. Możesz się zalogować.' : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            $user = $this->userRepository->findByEmail($email);

            if ($user === null || !password_verify($password, $user->getPassword())) {
                $error = 'Nieprawidłowy adres e-mail lub hasło.';
            } else {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                session_regenerate_id(true);
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['user_email'] = $user->getEmail();
                $_SESSION['user_name'] = $user->getName();

                header('Location: /products');
                exit;
            }
        }

        $pageTitle = 'Logowanie — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/login.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header('Location: /login');
        exit;
    }
}