<?php

class UserRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM korisnici WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($ime, $email, $lozinka)
    {
        $stmt = $this->conn->prepare("INSERT INTO korisnici (ime, email, lozinka, rola) VALUES (?, ?, ?, 'klijent')");
        return $stmt->execute([$ime, $email, $lozinka]);
    }
}
