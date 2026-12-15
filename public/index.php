<?php

session_start();

require_once __DIR__ . '/../config/Database.php';

require_once __DIR__ . '/../src/Repositories/UserRepository.php';
require_once __DIR__ . '/../src/Repositories/ServiceRepository.php';
require_once __DIR__ . '/../src/Repositories/AppointmentRepository.php';

require_once __DIR__ . '/../src/Services/ServiceService.php';
require_once __DIR__ . '/../src/Services/AppointmentService.php';

require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/ServiceController.php';
require_once __DIR__ . '/../src/Controllers/AppointmentController.php';

$database = new Database();
$db = $database->getConnection();

// Kontrola pristupa
function proveriLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

function proveriAdmina()
{
    proveriLogin();

    if ($_SESSION['rola'] !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

$action = $_GET['action'] ?? 'home';

switch ($action) {
    // Prijava i registracija
    case 'login':
        $authController = new AuthController(new UserRepository($db));
        $authController->login();
        break;

    case 'register':
        $authController = new AuthController(new UserRepository($db));
        $authController->register();
        break;

    case 'logout':
        $authController = new AuthController(new UserRepository($db));
        $authController->logout();
        break;

    // Klijent
    case 'zakazi':
        proveriLogin();
        $appointmentController = new AppointmentController(new AppointmentService(new AppointmentRepository($db)));
        $appointmentController->book();
        break;

    case 'moji_termini':
        proveriLogin();
        $appointmentController = new AppointmentController(new AppointmentService(new AppointmentRepository($db)));
        $appointmentController->myAppointments();
        break;

    // Admin - usluge
    case 'admin_usluge':
        proveriAdmina();
        $serviceController = new ServiceController(new ServiceService(new ServiceRepository($db)));
        $serviceController->index();
        break;

    case 'usluga_dodaj':
        proveriAdmina();
        $serviceController = new ServiceController(new ServiceService(new ServiceRepository($db)));
        $serviceController->store();
        break;

    case 'usluga_izmeni':
        proveriAdmina();
        $serviceController = new ServiceController(new ServiceService(new ServiceRepository($db)));
        $serviceController->update();
        break;

    case 'usluga_obrisi':
        proveriAdmina();
        $serviceController = new ServiceController(new ServiceService(new ServiceRepository($db)));
        $serviceController->delete();
        break;

    // Admin - termini
    case 'admin_termini':
        proveriAdmina();
        $appointmentController = new AppointmentController(new AppointmentService(new AppointmentRepository($db)));
        $appointmentController->index();
        break;

    case 'termin_status':
        proveriAdmina();
        $appointmentController = new AppointmentController(new AppointmentService(new AppointmentRepository($db)));
        $appointmentController->update();
        break;
        
    case 'o_nama':
        require __DIR__ . '/../views/o_nama.php';
        break;

    case 'kontakt':
        require __DIR__ . '/../views/kontakt.php';
        break;

    default:
        require __DIR__ . '/../views/home.php';
        break;
}
