<?php

class Ucionica extends OsnovniEntitet
{
    protected string $tabela = 'ucionice';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO ucionice (naziv, sprat, kapacitet, tip, opis)
             VALUES (:naziv, :sprat, :kapacitet, :tip, :opis)"
        );
        return $stmt->execute([
            'naziv' => $podaci['naziv'],
            'sprat' => $podaci['sprat'],
            'kapacitet' => $podaci['kapacitet'],
            'tip' => $podaci['tip'],
            'opis' => $podaci['opis'] ?? null,
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE ucionice SET naziv = :naziv, sprat = :sprat, kapacitet = :kapacitet,
             tip = :tip, opis = :opis WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'naziv' => $podaci['naziv'],
            'sprat' => $podaci['sprat'],
            'kapacitet' => $podaci['kapacitet'],
            'tip' => $podaci['tip'],
            'opis' => $podaci['opis'] ?? null,
        ]);
    }
}
