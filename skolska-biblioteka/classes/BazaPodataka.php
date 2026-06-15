<?php

class BazaPodataka
{
    private static ?BazaPodataka $instanca = null;
    private PDO $konekcija;

    private function __construct()
    {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->konekcija = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die("Greška pri povezivanju sa bazom: " . $e->getMessage());
        }
    }

    public static function getInstanca(): BazaPodataka
    {
        if (self::$instanca === null) {
            self::$instanca = new BazaPodataka();
        }
        return self::$instanca;
    }

    public function getKonekcija(): PDO
    {
        return $this->konekcija;
    }
}
