<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\Entity;

use Sylius\Component\Core\Model\ProductInterface;
use Sylius\Resource\Model\ResourceInterface;

interface MilestoneInterface extends ResourceInterface
{
    public function getProduct(): ?ProductInterface;
    public function setProduct(?ProductInterface $product): void;

    public function getName(): ?string;
    public function setName(string $name): void;

    public function getDescription(): ?string;
    public function setDescription(?string $description): void;

    public function getPosition(): int;
    public function setPosition(int $position): void;

    public function getAmount(): int;
    public function setAmount(int $amount): void;

    public function isFirst(): bool;
    public function setIsFirst(bool $isFirst): void;
}