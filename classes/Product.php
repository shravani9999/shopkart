<?php

class Product
{
    public int $id;
    public string $name;
    public string $slug;
    public string $description;
    public float $price;
    public int $stock;
    public ?string $image;
    public string $category;

    public static function fromRow(array $row): self
    {
        $p = new self();
        $p->id          = (int) $row['id'];
        $p->name        = $row['name'];
        $p->slug        = $row['slug'];
        $p->description = $row['description'] ?? '';
        $p->price       = (float) $row['price'];
        $p->stock       = (int) $row['stock'];
        $p->image       = $row['image'];
        $p->category    = $row['category'] ?? 'General';
        return $p;
    }

    public static function all(?string $search = null, ?string $category = null): array
    {
        $sql    = 'SELECT * FROM products WHERE 1=1';
        $params = [];

        if ($search !== null && $search !== '') {
            $sql                .= ' AND (name LIKE :q OR description LIKE :q)';
            $params[':q']        = '%' . $search . '%';
        }
        if ($category !== null && $category !== '') {
            $sql              .= ' AND category = :cat';
            $params[':cat']    = $category;
        }
        $sql .= ' ORDER BY created_at DESC';

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);

        return array_map([self::class, 'fromRow'], $stmt->fetchAll());
    }

    public static function find(int $id): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function findBySlug(string $slug): ?self
    {
        $stmt = Database::connection()->prepare('SELECT * FROM products WHERE slug = :slug');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function categories(): array
    {
        $stmt = Database::connection()->query('SELECT DISTINCT category FROM products ORDER BY category');
        return array_column($stmt->fetchAll(), 'category');
    }

    public static function create(array $data): int
    {
        $sql = 'INSERT INTO products (name, slug, description, price, stock, image, category)
                VALUES (:name, :slug, :description, :price, :stock, :image, :category)';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':image'       => $data['image'] ?? null,
            ':category'    => $data['category'] ?? 'General',
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $sql = 'UPDATE products
                   SET name = :name,
                       slug = :slug,
                       description = :description,
                       price = :price,
                       stock = :stock,
                       category = :category'
            . (isset($data['image']) ? ', image = :image' : '')
            . ' WHERE id = :id';

        $params = [
            ':id'          => $id,
            ':name'        => $data['name'],
            ':slug'        => $data['slug'],
            ':description' => $data['description'],
            ':price'       => $data['price'],
            ':stock'       => $data['stock'],
            ':category'    => $data['category'] ?? 'General',
        ];
        if (isset($data['image'])) {
            $params[':image'] = $data['image'];
        }

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function decrementStock(int $id, int $quantity): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE products SET stock = stock - :q WHERE id = :id AND stock >= :q'
        );
        $stmt->execute([':id' => $id, ':q' => $quantity]);
    }
}
