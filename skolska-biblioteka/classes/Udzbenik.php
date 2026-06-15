<?php

class Udzbenik extends OsnovniEntitet
{
    protected string $tabela = 'udzbenici';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO udzbenici (naslov, autor, isbn, izdavac, godina_izdanja, predmet, razred, ukupan_broj, dostupan_broj)
             VALUES (:naslov, :autor, :isbn, :izdavac, :godina_izdanja, :predmet, :razred, :ukupan_broj, :dostupan_broj)"
        );
        return $stmt->execute([
            'naslov' => $podaci['naslov'],
            'autor' => $podaci['autor'],
            'isbn' => $podaci['isbn'] ?? null,
            'izdavac' => $podaci['izdavac'] ?? null,
            'godina_izdanja' => $podaci['godina_izdanja'] ?? null,
            'predmet' => $podaci['predmet'],
            'razred' => $podaci['razred'],
            'ukupan_broj' => $podaci['ukupan_broj'],
            'dostupan_broj' => $podaci['dostupan_broj'] ?? $podaci['ukupan_broj'],
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE udzbenici SET naslov = :naslov, autor = :autor, isbn = :isbn, izdavac = :izdavac,
             godina_izdanja = :godina_izdanja, predmet = :predmet, razred = :razred,
             ukupan_broj = :ukupan_broj, dostupan_broj = :dostupan_broj WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'naslov' => $podaci['naslov'],
            'autor' => $podaci['autor'],
            'isbn' => $podaci['isbn'] ?? null,
            'izdavac' => $podaci['izdavac'] ?? null,
            'godina_izdanja' => $podaci['godina_izdanja'] ?? null,
            'predmet' => $podaci['predmet'],
            'razred' => $podaci['razred'],
            'ukupan_broj' => $podaci['ukupan_broj'],
            'dostupan_broj' => $podaci['dostupan_broj'],
        ]);
    }

    public function pretraga(string $pojam): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM udzbenici WHERE naslov LIKE :pojam OR autor LIKE :pojam2 OR predmet LIKE :pojam3"
        );
        $like = "%{$pojam}%";
        $stmt->execute(['pojam' => $like, 'pojam2' => $like, 'pojam3' => $like]);
        return $stmt->fetchAll();
    }
}
