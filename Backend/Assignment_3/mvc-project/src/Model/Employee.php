<?php

namespace Abdullah\Mvc\Model;

use Abdullah\Mvc\Model;
use PDO;

class Employee extends Model
{
    protected string $tableName = 'employees';

    /** Report 5: every employee next to their manager's name (self-join) */
    public function withManagers(): array
    {
        $sql = "SELECT e.id, e.name AS employee_name, m.name AS manager_name
                FROM employees e
                LEFT JOIN employees m ON e.manager_id = m.id
                ORDER BY e.id ASC";
        $stmt = $this->connection->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
