<?php

class AuthController
{
    private $userRepository;

    public function __construct($userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register()
    {
        $greska = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ime = trim($_POST['ime'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $lozinka = $_POST['lozinka'] ?? '';

            if ($ime === '' || $email === '' || $lozinka === '') {
                $greska = 'Sva polja su obavezna.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $greska = 'Email nije ispravan.';
            } elseif (strlen($lozinka) < 6) {
                $greska = 'Lozinka mora imati najmanje 6 karaktera.';
            } elseif ($this->userRepository->findByEmail($email)) {
                $greska = 'Korisnik sa ovim email-om već postoji.';
            } else {
                $hes = password_hash($lozinka, PASSWORD_DEFAULT);
                $this->userRepository->create($ime, $email, $hes);

                header('Location: index.php?action=login&registrovan=1');
                exit;
            }
        }

        require __DIR__ . '/../../views/register.php';
    }

    public function login()
    {
        $greska = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $lozinka = $_POST['lozinka'] ?? '';

            $korisnik = $this->userRepository->findByEmail($email);

            if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $korisnik['id'];
                $_SESSION['ime'] = $korisnik['ime'];
                $_SESSION['rola'] = $korisnik['rola'];

                if ($korisnik['rola'] === 'admin') {
                    header('Location: index.php?action=admin_termini');
                } else {
                    header('Location: index.php');
                }
                exit;
            }

            $greska = 'Pogrešan email ili lozinka.';
        }

        require __DIR__ . '/../../views/login.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }
}
