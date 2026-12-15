<?php

class AppointmentService
{
    private $repository;

    const RADNO_OD = '09:00';
    const RADNO_DO = '20:00';

    public function __construct($repository)
    {
        $this->repository = $repository;
    }

    // KLIJENTSKI DEO 
    public function bookAppointment($klijentId, $uslugaId, $radnikId, $datum, $vreme)
    {
        if ($uslugaId === '' || $radnikId === '' || $datum === '' || $vreme === '') {
            return $this->greska('Sva polja su obavezna.');
        }

        $usluga = $this->repository->getServiceById((int) $uslugaId);
        if (!$usluga) {
            return $this->greska('Izabrana usluga ne postoji.');
        }

        if (!$this->repository->workerExists((int) $radnikId)) {
            return $this->greska('Izabrani radnik ne postoji.');
        }

        $pocetak = DateTime::createFromFormat('Y-m-d H:i', $datum . ' ' . $vreme);
        $greskeParsiranja = DateTime::getLastErrors();
        if (!$pocetak || ($greskeParsiranja && ($greskeParsiranja['warning_count'] || $greskeParsiranja['error_count']))) {
            return $this->greska('Datum ili vreme nisu ispravni.');
        }

        if ($pocetak <= new DateTime()) {
            return $this->greska('Termin ne može biti u prošlosti.');
        }

        if ($pocetak->format('N') === '7') {
            return $this->greska('Salon ne radi nedeljom. Izaberite drugi dan.');
        }

        $kraj = (clone $pocetak)->modify('+' . (int) $usluga['trajanje_minuta'] . ' minutes');
        $radnoOd = DateTime::createFromFormat('Y-m-d H:i', $datum . ' ' . self::RADNO_OD);
        $radnoDo = DateTime::createFromFormat('Y-m-d H:i', $datum . ' ' . self::RADNO_DO);
        if ($pocetak < $radnoOd || $kraj > $radnoDo) {
            return $this->greska('Salon radi od ' . self::RADNO_OD . ' do ' . self::RADNO_DO . '. Usluga mora da se završi do kraja radnog vremena.');
        }

        if ($this->repository->hasConflict((int) $radnikId, $pocetak->format('Y-m-d H:i:s'), $kraj->format('Y-m-d H:i:s'))) {
            return $this->greska('Izabrani radnik je zauzet u to vreme. Izaberite drugo vreme ili drugog radnika.');
        }

        $this->repository->create((int) $klijentId, (int) $uslugaId, (int) $radnikId, $pocetak->format('Y-m-d H:i:s'));

        return ['uspeh' => true, 'greska' => ''];
    }

    public function getMyAppointments($klijentId)
    {
        return $this->repository->getByClientId($klijentId);
    }

    public function getAllServices()
    {
        return $this->repository->getAllServices();
    }

    public function getAllWorkers()
    {
        return $this->repository->getAllWorkers();
    }

    private function greska($poruka)
    {
        return ['uspeh' => false, 'greska' => $poruka];
    }

    // ADMIN DEO 
    // TODO Tasa: metode za promenu statusa termina dodati ovde.
}
