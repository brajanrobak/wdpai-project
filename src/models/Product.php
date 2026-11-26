<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $category,
        private string $location,
        private int $quantity,
        private DateTimeImmutable $expirationDate,
        private string $status = 'active',
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getExpirationDate(): DateTimeImmutable
    {
        return $this->expirationDate;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getDaysLeft(): int
    {
        $today = new DateTimeImmutable('today');
        $expiration = $this->expirationDate->setTime(0, 0);

        return (int) $today->diff($expiration)->format('%r%a');
    }
}
