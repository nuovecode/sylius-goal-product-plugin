<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\Entity;

use Sylius\Component\Core\Model\PaymentInterface;
use Sylius\Resource\Model\ResourceInterface;

interface MilestonePaymentInterface extends ResourceInterface
{
    public function getProgress(): ?CustomerGoalProgressInterface;
    public function setProgress(?CustomerGoalProgressInterface $progress): void;

    public function getMilestone(): ?MilestoneInterface;
    public function setMilestone(?MilestoneInterface $milestone): void;

    public function getPayment(): ?PaymentInterface;
    public function setPayment(?PaymentInterface $payment): void;

    public function getPaidAt(): ?\DateTimeImmutable;
    public function setPaidAt(?\DateTimeImmutable $paidAt): void;
}