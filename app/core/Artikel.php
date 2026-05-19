<?php
class Artikel
{
    private PDO $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    public function tampil(?string $keyword = null): array
    {
        if ($keyword) {
            $sql = 'SELECT * FROM artikel WHERE judul LIKE :keyword OR penulis LIKE :keyword OR kategori LIKE :keyword ORDER BY tanggal DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['keyword' => '%' . $keyword . '%']);
        } else {
            $sql = 'SELECT * FROM artikel ORDER BY tanggal DESC';
            $stmt = $this->db->query($sql);
        }

        return $stmt->fetchAll();
    }

    public function ambilById(int $id): ?array
    {
        $sql = 'SELECT * FROM artikel WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function tambah(array $data): bool
    {
        $sql = 'INSERT INTO artikel (judul, penulis, kategori, tanggal, isi) VALUES (:judul, :penulis, :kategori, :tanggal, :isi)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'judul' => $data['judul'],
            'penulis' => $data['penulis'],
            'kategori' => $data['kategori'],
            'tanggal' => $data['tanggal'],
            'isi' => $data['isi'],
        ]);
    }

    public function edit(int $id, array $data): bool
    {
        $sql = 'UPDATE artikel SET judul = :judul, penulis = :penulis, kategori = :kategori, tanggal = :tanggal, isi = :isi WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'judul' => $data['judul'],
            'penulis' => $data['penulis'],
            'kategori' => $data['kategori'],
            'tanggal' => $data['tanggal'],
            'isi' => $data['isi'],
            'id' => $id,
        ]);
    }

    public function hapus(int $id): bool
    {
        $sql = 'DELETE FROM artikel WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
