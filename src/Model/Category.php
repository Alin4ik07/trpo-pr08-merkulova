<?php

declare(strict_types=1);

namespace App\Model;

class Category
{
    public function __construct(
        private int $id,
        private string $name
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (int)($data['id'] ?? 0),
            (string)($data['name'] ?? 'Без категории')
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
}
