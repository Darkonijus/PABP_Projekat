<?php

class Ucenik extends OsnovniEntitet
{
    protected string $tabela = 'ucenici';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO ucenici (ime, prezime, broj_indeksa, razred, odeljenje, email, telefon)
             VALUES (:ime, :prezime, :broj_indeksa, :razred, :odeljenje, :email, :telefon)"
        );
        return $stmt->execute([
            'ime' => $podaci['ime'],
            'prezime' => $podaci['prezime'],
            'broj_indeksa' => $podaci['broj_indeksa'],
            'razred' => $podaci['razred'],
            'odeljenje' => $podaci['odeljenje'],
            'email' => $podaci['email'] ?? null,
            'telefon' => $podaci['telefon'] ?? null,
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE ucenici SET ime = :ime, prezime = :prezime, broj_indeksa = :broj_indeksa,
             razred = :razred, odeljenje = :odeljenje, email = :email, telefon = :telefon WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'ime' => $podaci['ime'],
            'prezime' => $podaci['prezime'],
            'broj_indeksa' => $podaci['broj_indeksa'],
            'razred' => $podaci['razred'],
            'odeljenje' => $podaci['odeljenje'],
            'email' => $podaci['email'] ?? null,
            'telefon' => $podaci['telefon'] ?? null,
        ]);
    }

    public function pretraga(string $pojam): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM ucenici WHERE ime LIKE :pojam OR prezime LIKE :pojam2 OR broj_indeksa LIKE :pojam3"
        );
        $like = "%{$pojam}%";
        $stmt->execute(['pojam' => $like, 'pojam2' => $like, 'pojam3' => $like]);
        return $stmt->fetchAll();
    }
}
