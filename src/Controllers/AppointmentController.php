<?php

class AppointmentController
{
    private $service;

    public function __construct($service)
    {
        $this->service = $service;
    }

    // KLIJENTSKI DEO 
    public function book()
    {
        $greska = '';
        $usluge = $this->service->getAllServices();
        $radnici = $this->service->getAllWorkers();

        $izabrano = [
            'usluga_id' => $_GET['usluga'] ?? '',
            'radnik_id' => '',
            'datum' => '',
            'vreme' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $izabrano = [
                'usluga_id' => trim($_POST['usluga_id'] ?? ''),
                'radnik_id' => trim($_POST['radnik_id'] ?? ''),
                'datum' => trim($_POST['datum'] ?? ''),
                'vreme' => trim($_POST['vreme'] ?? ''),
            ];

            $rezultat = $this->service->bookAppointment(
                $_SESSION['user_id'],
                $izabrano['usluga_id'],
                $izabrano['radnik_id'],
                $izabrano['datum'],
                $izabrano['vreme']
            );

            if ($rezultat['uspeh']) {
                header('Location: index.php?action=moji_termini&uspeh=1');
                exit;
            }

            $greska = $rezultat['greska'];
        }

        require __DIR__ . '/../../views/zakazi.php';
    }

    public function myAppointments()
    {
        $uspeh = isset($_GET['uspeh']) ? 'Termin je uspešno zakazan.' : '';
        $termini = $this->service->getMyAppointments($_SESSION['user_id']);

        require __DIR__ . '/../../views/moji_termini.php';
    }

    //  ADMIN DEO 
    // TODO Tamara: index() i update() dodati ovde.
    // METODE ZA ADMINA

    
    public function index() {
        // Ovde će pisati logiku za prikaz svih termina
        $termini = []; 
        require __DIR__ . '/../../views/admin_termini.php';
    }

    public function update() {
        // Ovde će pisati logiku za promenu statusa termina
        header('Location: index.php?action=admin_termini');
        exit;
    }
}
