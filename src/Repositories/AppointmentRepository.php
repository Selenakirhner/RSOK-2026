<?php

class AppointmentRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // KLIJENTSKI DEO 
    public function create($klijentId, $uslugaId, $radnikId, $datumVreme)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO termini (klijent_id, usluga_id, radnik_id, datum_vreme) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$klijentId, $uslugaId, $radnikId, $datumVreme]);
    }

    public function getByClientId($klijentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT t.id, t.datum_vreme, t.status,
                    u.naziv AS usluga,
                    CONCAT(r.ime, ' ', r.prezime) AS radnik
             FROM termini t
             JOIN usluge u ON u.id = t.usluga_id
             JOIN radnici r ON r.id = t.radnik_id
             WHERE t.klijent_id = ?
             ORDER BY t.datum_vreme DESC"
        );
        $stmt->execute([$klijentId]);
        return $stmt->fetchAll();
    }

    public function getAllServices()
    {
        return $this->conn->query("SELECT id, naziv, cena, trajanje_minuta FROM usluge ORDER BY naziv")->fetchAll();
    }

    public function getServiceById($id)
    {
        $stmt = $this->conn->prepare("SELECT id, naziv, cena, trajanje_minuta FROM usluge WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllWorkers()
    {
        return $this->conn->query("SELECT id, ime, prezime, specijalnost FROM radnici ORDER BY ime")->fetchAll();
    }

    public function workerExists($id)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM radnici WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }

    public function hasConflict($radnikId, $pocetak, $kraj)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*)
             FROM termini t
             JOIN usluge u ON u.id = t.usluga_id
             WHERE t.radnik_id = ?
               AND t.status <> 'otkazano'
               AND t.datum_vreme < ?
               AND DATE_ADD(t.datum_vreme, INTERVAL u.trajanje_minuta MINUTE) > ?"
        );
        $stmt->execute([$radnikId, $kraj, $pocetak]);
        return $stmt->fetchColumn() > 0;
    }

    // ADMIN DEO 
    // TODO Tamara: getAll() i updateStatus() dodati ovde.
}
