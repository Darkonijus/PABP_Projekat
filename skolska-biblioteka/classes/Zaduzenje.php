<?php

class Zaduzenje extends OsnovniEntitet
{
    protected string $tabela = 'zaduzenja';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO zaduzenja (ucenik_id, udzbenik_id, ucionica_id, korisnik_id, datum_zaduzenja, rok_vracanja, napomena)
             VALUES (:ucenik_id, :udzbenik_id, :ucionica_id, :korisnik_id, :datum_zaduzenja, :rok_vracanja, :napomena)"
        );
        return $stmt->execute([
            'ucenik_id' => $podaci['ucenik_id'],
            'udzbenik_id' => $podaci['udzbenik_id'],
            'ucionica_id' => $podaci['ucionica_id'] ?: null,
            'korisnik_id' => $podaci['korisnik_id'],
            'datum_zaduzenja' => $podaci['datum_zaduzenja'],
            'rok_vracanja' => $podaci['rok_vracanja'],
            'napomena' => $podaci['napomena'] ?? null,
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE zaduzenja SET ucenik_id = :ucenik_id, udzbenik_id = :udzbenik_id,
             ucionica_id = :ucionica_id, datum_zaduzenja = :datum_zaduzenja,
             rok_vracanja = :rok_vracanja, napomena = :napomena WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'ucenik_id' => $podaci['ucenik_id'],
            'udzbenik_id' => $podaci['udzbenik_id'],
            'ucionica_id' => $podaci['ucionica_id'] ?: null,
            'datum_zaduzenja' => $podaci['datum_zaduzenja'],
            'rok_vracanja' => $podaci['rok_vracanja'],
            'napomena' => $podaci['napomena'] ?? null,
        ]);
    }

    public function readSaDetaljima(?int $id = null): array
    {
        $sql = "SELECT z.*, u.ime AS ucenik_ime, u.prezime AS ucenik_prezime, u.broj_indeksa,
                ud.naslov AS udzbenik_naslov, uc.naziv AS ucionica_naziv
                FROM zaduzenja z
                LEFT JOIN ucenici u ON z.ucenik_id = u.id
                LEFT JOIN udzbenici ud ON z.udzbenik_id = ud.id
                LEFT JOIN ucionice uc ON z.ucionica_id = uc.id";
        if ($id) {
            $stmt = $this->db->prepare($sql . " WHERE z.id = :id");
            $stmt->execute(['id' => $id]);
            $rezultat = $stmt->fetch();
            return $rezultat ?: [];
        }
        $stmt = $this->db->query($sql . " ORDER BY z.datum_zaduzenja DESC");
        return $stmt->fetchAll();
    }

    public function aktivnaZaduzenja(): array
    {
        $sql = "SELECT z.*, u.ime AS ucenik_ime, u.prezime AS ucenik_prezime, u.broj_indeksa,
                ud.naslov AS udzbenik_naslov
                FROM zaduzenja z
                LEFT JOIN ucenici u ON z.ucenik_id = u.id
                LEFT JOIN udzbenici ud ON z.udzbenik_id = ud.id
                WHERE z.id NOT IN (SELECT zaduzenje_id FROM vracanja)
                ORDER BY z.rok_vracanja ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
