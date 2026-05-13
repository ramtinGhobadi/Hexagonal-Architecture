<?php
// app/Core/Domain/Product.php
namespace App\Core\Domain;

class Product
{
    public function __construct(
        private ?int $id,
        private string $name,
        private float $price,
        private int $stock
    ) {}

    
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }

   
    public function reduceStock(int $quantity): void
    {
        if ($quantity > $this->stock) {
            throw new \Exception("Stock insufficient");
        }
        $this->stock -= $quantity;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'stock' => $this->stock,
        ];
    }
}