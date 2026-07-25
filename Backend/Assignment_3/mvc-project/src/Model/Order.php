<?php

namespace Abdullah\Mvc\Model;

use Abdullah\Mvc\Model;
use PDO;

class Order extends Model
{
    protected string $tableName = 'orders';

    /** Report 3: number of orders per customer */
    public function ordersCountPerCustomer(): array
    {
        $sql = "SELECT c.id, c.first_name, c.last_name, COUNT(o.id) AS orders_count
                FROM customers c
                LEFT JOIN orders o ON o.customer_id = c.id
                GROUP BY c.id, c.first_name, c.last_name
                ORDER BY orders_count DESC";
        $stmt = $this->connection->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Report 4: top selling products, quantity sold and revenue earned */
    public function topSellingProducts(): array
    {
        $sql = "SELECT p.id, p.name, SUM(od.quantity) AS total_quantity,
                       SUM(od.quantity * od.price) AS total_revenue
                FROM products p
                JOIN order_details od ON od.product_id = p.id
                GROUP BY p.id, p.name
                ORDER BY total_quantity DESC";
        $stmt = $this->connection->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Report 8: products whose total quantity sold exceeds a given number */
    public function productsWithQuantityAbove(int $qty): array
    {
        $sql = "SELECT p.id, p.name, SUM(od.quantity) AS total_quantity
                FROM products p
                JOIN order_details od ON od.product_id = p.id
                GROUP BY p.id, p.name
                HAVING total_quantity > :qty
                ORDER BY total_quantity DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute(['qty' => $qty]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Report 10: full sales history for a single product */
    public function productSalesInfo(int $productId): array
    {
        $countStmt = $this->connection->prepare(
            "SELECT COUNT(*) AS times_sold FROM order_details WHERE product_id = :id"
        );
        $countStmt->execute(['id' => $productId]);
        $timesSold = (int) $countStmt->fetch(PDO::FETCH_ASSOC)['times_sold'];

        $orderIdsStmt = $this->connection->prepare(
            "SELECT DISTINCT order_id FROM order_details WHERE product_id = :id ORDER BY order_id"
        );
        $orderIdsStmt->execute(['id' => $productId]);
        $orderIds = $orderIdsStmt->fetchAll(PDO::FETCH_COLUMN);

        $customersStmt = $this->connection->prepare(
            "SELECT DISTINCT c.id, c.first_name, c.last_name, c.money
             FROM customers c
             JOIN orders o ON o.customer_id = c.id
             JOIN order_details od ON od.order_id = o.id
             WHERE od.product_id = :id
             ORDER BY c.money DESC"
        );
        $customersStmt->execute(['id' => $productId]);
        $customers = $customersStmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'times_sold' => $timesSold,
            'order_ids'  => $orderIds,
            'customers'  => $customers,
        ];
    }
}
