<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Model dasar (milik lead: Natasya). Semua query memakai prepared statement.
 * Nama kolom di create()/update() disaring lewat $fillable, jadi aman dari kunci input liar.
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    /** @var string[] */
    protected static array $fillable = [];

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM ' . static::$table . ' ORDER BY ' . static::$primaryKey);
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT * FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?',
            [$id]
        );
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $data = $this->saring($data);

        if ($data === []) {
            throw new \InvalidArgumentException('Data kosong.');
        }

        $kolom = implode(', ', array_keys($data));
        $penampung = implode(', ', array_fill(0, count($data), '?'));

        $this->execute(
            'INSERT INTO ' . static::$table . ' (' . $kolom . ') VALUES (' . $penampung . ')',
            array_values($data)
        );

        return (int) $this->db()->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): bool
    {
        $data = $this->saring($data);

        if ($data === []) {
            return false;
        }

        $set = implode(', ', array_map(static fn (string $k): string => $k . ' = ?', array_keys($data)));

        return $this->execute(
            'UPDATE ' . static::$table . ' SET ' . $set . ' WHERE ' . static::$primaryKey . ' = ?',
            [...array_values($data), $id]
        );
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            'DELETE FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?',
            [$id]
        );
    }

    protected function db(): PDO
    {
        return Database::connection();
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function saring(array $data): array
    {
        return array_intersect_key($data, array_flip(static::$fillable));
    }

    /**
     * @param array<int, mixed> $params
     * @return array<int, array<string, mixed>>
     */
    protected function fetchAll(string $sql, array $params = []): array
    {
        $st = $this->db()->prepare($sql);
        $st->execute($params);

        return $st->fetchAll();
    }

    /**
     * @param array<int, mixed> $params
     * @return array<string, mixed>|null
     */
    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $st = $this->db()->prepare($sql);
        $st->execute($params);
        $baris = $st->fetch();

        return $baris === false ? null : $baris;
    }

    /** @param array<int, mixed> $params */
    protected function scalar(string $sql, array $params = []): mixed
    {
        $st = $this->db()->prepare($sql);
        $st->execute($params);

        return $st->fetchColumn();
    }

    /** @param array<int, mixed> $params */
    protected function execute(string $sql, array $params = []): bool
    {
        return $this->db()->prepare($sql)->execute($params);
    }
}
