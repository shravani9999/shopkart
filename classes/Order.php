<?php

class Order
{
    /**
     * Create an order with its line items inside a transaction.
     * Returns the new order id.
     */
    public static function create(array $customer, array $cartItems, float $totalAmount): int
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, total_amount)
                 VALUES (:name, :email, :phone, :address, :total)'
            );
            $stmt->execute([
                ':name'    => $customer['name'],
                ':email'   => $customer['email'],
                ':phone'   => $customer['phone'],
                ':address' => $customer['address'],
                ':total'   => $totalAmount,
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                 VALUES (:order_id, :product_id, :product_name, :price, :quantity)'
            );

            foreach ($cartItems as $row) {
                $product = $row['product'];
                $itemStmt->execute([
                    ':order_id'     => $orderId,
                    ':product_id'   => $product->id,
                    ':product_name' => $product->name,
                    ':price'        => $product->price,
                    ':quantity'     => $row['quantity'],
                ]);
                Product::decrementStock($product->id, (int) $row['quantity']);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function all(): array
    {
        $stmt = Database::connection()->query('SELECT * FROM orders ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $order = $stmt->fetch();
        if (!$order) {
            return null;
        }

        $itemsStmt = Database::connection()->prepare(
            'SELECT * FROM order_items WHERE order_id = :id'
        );
        $itemsStmt->execute([':id' => $id]);
        $order['items'] = $itemsStmt->fetchAll();

        return $order;
    }

    public static function updateStatus(int $id, string $status): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE orders SET status = :s WHERE id = :id'
        );
        $stmt->execute([':id' => $id, ':s' => $status]);
    }
}
