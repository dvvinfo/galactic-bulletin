<?php
require_once __DIR__ . '/../../app/Database.php';

class News
{
    protected $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?: Database::getConnection();
    }

    public function paginate(int $page, int $perPage): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $sql = 'SELECT id, date, title, announce, image FROM news ORDER BY date DESC LIMIT :limit OFFSET :offset';
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function count(): int
    {
        $stmt = $this->pdo->query('SELECT COUNT(*) AS cnt FROM news');
        $row = $stmt->fetch();
        return (int)($row['cnt'] ?? 0);
    }

    public function find(int $id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM news WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function latest()
    {
        // Return the most recently inserted row (highest id) by default
        $stmt = $this->pdo->query('SELECT * FROM news ORDER BY id DESC LIMIT 1');
        return $stmt->fetch() ?: null;
    }
}
