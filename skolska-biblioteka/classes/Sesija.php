<?php

class Sesija
{
    public static function pokreni(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function postaviKorisnika(array $korisnik): void
    {
        $_SESSION['korisnik_id'] = $korisnik['id'];
        $_SESSION['korisnik_ime'] = $korisnik['ime'];
        $_SESSION['korisnik_prezime'] = $korisnik['prezime'];
        $_SESSION['korisnik_email'] = $korisnik['email'];
        $_SESSION['korisnik_uloga'] = $korisnik['uloga'];
        $_SESSION['prijavljen'] = true;
    }

    public static function jePrijavljen(): bool
    {
        return isset($_SESSION['prijavljen']) && $_SESSION['prijavljen'] === true;
    }

    public static function getKorisnikId(): ?int
    {
        return $_SESSION['korisnik_id'] ?? null;
    }

    public static function getKorisnikIme(): string
    {
        return ($_SESSION['korisnik_ime'] ?? '') . ' ' . ($_SESSION['korisnik_prezime'] ?? '');
    }

    public static function getKorisnikUloga(): string
    {
        return $_SESSION['korisnik_uloga'] ?? '';
    }

    public static function odjava(): void
    {
        session_unset();
        session_destroy();
    }

    public static function zahtevajPrijavu(): void
    {
        if (!self::jePrijavljen()) {
            header('Location: login.php');
            exit;
        }
    }
}
