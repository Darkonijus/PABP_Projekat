<?php

abstract class OsnovniEntitet implements CrudInterfejs
{
    protected PDO $db;
    protected string $tabela;

    public function __construct()
    {
        $this->db = BazaPodataka::getInstanca()->getKonekcija();
    }

    public function read(?int $id = null): array
    {
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM {$this->tabela} WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $rezultat = $stmt->fetch();
            return $rezultat ?: [];
        }
        $stmt = $this->db->query("SELECT * FROM {$this->tabela}");
        return $stmt->fetchAll();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM {$this->tabela} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function brojRedova(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->tabela}");
        return (int)$stmt->fetchColumn();
    }
}
