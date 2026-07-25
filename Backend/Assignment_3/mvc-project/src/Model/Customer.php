<?php

namespace Abdullah\Mvc\Model;

use Abdullah\Mvc\Model;
use PDO;

class Customer extends Model
{
    protected string $tableName = 'customers';

    public function all(): array
    {
        $stmt = $this->connection->query("SELECT * FROM {$this->tableName} ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->tableName} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail(string $email): array|false
    {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->tableName} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->connection->prepare("SELECT id FROM {$this->tableName} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Registration: insert a new customer with an already-hashed password */
    public function create(array $data): int
    {
        $sql = "INSERT INTO {$this->tableName}
                    (first_name, last_name, email, password, gender, money, city, country, country_code)
                VALUES
                    (:first_name, :last_name, :email, :password, :gender, :money, :city, :country, :country_code)";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            'first_name'   => $data['first_name'],
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'password'     => $data['password'],
            'gender'       => $data['gender'],
            'money'        => $data['money'] ?? 0,
            'city'         => $data['city'],
            'country'      => $data['country'] ?? 'Egypt',
            'country_code' => $data['country_code'] ?? '+20',
        ]);

        return (int) $this->connection->lastInsertId();
    }

    /** Report 1: customers whose money balance is greater than a given amount */
    public function moneyGreaterThan(float $amount): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->tableName} WHERE money > :amount ORDER BY money DESC"
        );
        $stmt->execute(['amount' => $amount]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Report 6: search customers by first or last name */
    public function searchByName(string $name): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->tableName}
             WHERE first_name LIKE :name OR last_name LIKE :name
             ORDER BY first_name ASC"
        );
        $stmt->execute(['name' => '%' . $name . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Report 7: customers in a given city, ordered by name */
    public function byCity(string $city): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->tableName} WHERE city = :city ORDER BY first_name ASC"
        );
        $stmt->execute(['city' => $city]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function distinctCities(): array
    {
        $stmt = $this->connection->query("SELECT DISTINCT city FROM {$this->tableName} ORDER BY city ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Report 9: the richest N customers in a given city */
    public function richestInCity(string $city, int $limit = 2): array
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM {$this->tableName} WHERE city = :city ORDER BY money DESC LIMIT :limit"
        );
        $stmt->bindValue(':city', $city, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}