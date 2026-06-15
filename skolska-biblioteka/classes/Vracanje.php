<?php

class Vracanje extends OsnovniEntitet
{
    protected string $tabela = 'vracanja';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO vracanja (zaduzenje_id, datum_vracanja, stanje, napomena, korisnik_id)
             VALUES (:zaduzenje_id, :datum_vracanja, :stanje, :napomena, :korisnik_id)"
        );
        return $stmt->execute([
            'zaduzenje_id' => $podaci['zaduzenje_id'],
            'datum_vracanja' => $podaci['datum_vracanja'],
            'stanje' => $podaci['stanje'] ?? 'dobro',
            'napomena' => $podaci['napomena'] ?? null,
            'korisnik_id' => $podaci['korisnik_id'],
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE vracanja SET datum_vracanja = :datum_vracanja, stanje = :stanje,
             napomena = :napomena WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'datum_vracanja' => $podaci['datum_vracanja'],
            'stanje' => $podaci['stanje'],
            'napomena' => $podaci['napomena'] ?? null,
        ]);
    }

    public function readSaDetaljima(?int $id = null): array
    {
        $sql = "SELECT v.*, z.datum_zaduzenja, z.rok_vracanja,
                u.ime AS ucenik_ime, u.prezime AS ucenik_prezime, u.broj_indeksa,
                ud.naslov AS udzbenik_naslov
                FROM vracanja v
                LEFT JOIN zaduzenja z ON v.zaduzenje_id = z.id
                LEFT JOIN ucenici u ON z.ucenik_id = u.id
                LEFT JOIN udzbenici ud ON z.udzbenik_id = ud.id";
        if ($id) {
            $stmt = $this->db->prepare($sql . " WHERE v.id = :id");
            $stmt->execute(['id' => $id]);
            $rezultat = $stmt->fetch();
            return $rezultat ?: [];
        }
        $stmt = $this->db->query($sql . " ORDER BY v.datum_vracanja DESC");
        return $stmt->fetchAll();
    }
}
