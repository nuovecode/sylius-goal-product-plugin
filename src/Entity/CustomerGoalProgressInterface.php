<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\Entity;

use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\ProductInterface;
use Sylius\Resource\Model\ResourceInterface;

interface CustomerGoalProgressInterface extends ResourceInterface
{
    public function getCustomer(): ?CustomerInterface;
    public function setCustomer(?CustomerInterface $customer): void;

    public function getOrder(): ?OrderInterface;
    public function setOrder(?OrderInterface $order): void;

    public function getProduct(): ?ProductInterface;
    public function setProduct(?ProductInterface $product): void;

    public function getCurrentMilestone(): ?MilestoneInterface;
    public function setCurrentMilestone(?MilestoneInterface $milestone): void;

    public function getState(): string;
    public function setState(string $state): void;
}