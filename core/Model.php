<?php
declare(strict_types=1);

abstract class Model implements JsonSerializable
{
    protected static string $table = '';
    protected static PDO $pdo;

    public static function setDatabase(PDO $pdo): void
    {
        static::$pdo = $pdo;
    }

    public static function all(): array
    {
        $stmt = static::$pdo->query("SELECT * FROM " . static::$table);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): array|false
    {
        $stmt = static::$pdo->prepare("SELECT * FROM " . static::$table . " WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function create(array $data): array|false
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO " . static::$table . " ($columns) VALUES ($placeholders)";
        $stmt = static::$pdo->prepare($sql);
        $stmt->execute($data);
        $id = (int) static::$pdo->lastInsertId();
        return static::find($id);
    }

    public static function update(int $id, array $data): array|false
    {
        $fields = '';
        foreach (array_keys($data) as $key) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ', ');
        $sql = "UPDATE " . static::$table . " SET $fields WHERE id = :id";
        $data['id'] = $id;
        $stmt = static::$pdo->prepare($sql);
        $stmt->execute($data);
        return static::find($id);
    }

    public static function delete(int $id): bool
    {
        $stmt = static::$pdo->prepare("DELETE FROM " . static::$table . " WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}