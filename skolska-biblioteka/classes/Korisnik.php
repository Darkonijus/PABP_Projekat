<?php

class Korisnik extends OsnovniEntitet
{
    protected string $tabela = 'korisnici';

    public function create(array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO korisnici (ime, prezime, email, lozinka, uloga) VALUES (:ime, :prezime, :email, :lozinka, :uloga)"
        );
        return $stmt->execute([
            'ime' => $podaci['ime'],
            'prezime' => $podaci['prezime'],
            'email' => $podaci['email'],
            'lozinka' => password_hash($podaci['lozinka'], PASSWORD_DEFAULT),
            'uloga' => $podaci['uloga'] ?? 'nastavnik',
        ]);
    }

    public function update(int $id, array $podaci): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE korisnici SET ime = :ime, prezime = :prezime, email = :email, uloga = :uloga WHERE id = :id"
        );
        return $stmt->execute([
            'id' => $id,
            'ime' => $podaci['ime'],
            'prezime' => $podaci['prezime'],
            'email' => $podaci['email'],
            'uloga' => $podaci['uloga'],
        ]);
    }

    public function prijava(string $email, string $lozinka): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM korisnici WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $korisnik = $stmt->fetch();

        if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
            return $korisnik;
        }
        return null;
    }

    public function emailPostoji(string $email): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM korisnici WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
