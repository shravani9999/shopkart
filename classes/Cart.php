<?php

/**
 * Session-based shopping cart.
 * Items are stored in $_SESSION['cart'] as [product_id => quantity].
 */
class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(int $productId, int $quantity = 1): void
    {
        if ($quantity < 1) {
            $quantity = 1;
        }
        $cart                = $_SESSION['cart'] ?? [];
        $cart[$productId]    = ($cart[$productId] ?? 0) + $quantity;
        $_SESSION['cart']    = $cart;
    }

    public static function setQuantity(int $productId, int $quantity): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }
        $_SESSION['cart'] = $cart;
    }

    public static function remove(int $productId): void
    {
        $cart = $_SESSION['cart'] ?? [];
        unset($cart[$productId]);
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function totalItems(): int
    {
        return array_sum(self::items());
    }

    /**
     * Returns an array of [product => Product, quantity => int, line_total => float].
     */
    public static function detailedItems(): array
    {
        $detailed = [];
        foreach (self::items() as $id => $qty) {
            $product = Product::find((int) $id);
            if ($product === null) {
                continue;
            }
            $detailed[] = [
                'product'    => $product,
                'quantity'   => $qty,
                'line_total' => $product->price * $qty,
            ];
        }
        return $detailed;
    }

    public static function totalAmount(): float
    {
        $total = 0.0;
        foreach (self::detailedItems() as $row) {
            $total += $row['line_total'];
        }
        return $total;
    }
}
