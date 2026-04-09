<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\PaymentInterface;

#[ORM\Entity]
#[ORM\Table(name: 'nuovecode_milestone_payment')]
class MilestonePayment implements MilestonePaymentInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: CustomerGoalProgressInterface::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?CustomerGoalProgressInterface $progress = null;

    #[ORM\ManyToOne(targetEntity: MilestoneInterface::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?MilestoneInterface $milestone = null;

    #[ORM\ManyToOne(targetEntity: 'Sylius\Component\Core\Model\PaymentInterface')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PaymentInterface $payment = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $paidAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProgress(): ?CustomerGoalProgressInterface
    {
        return $this->progress;
    }

    public function setProgress(?CustomerGoalProgressInterface $progress): void
    {
        $this->progress = $progress;
    }

    public function getMilestone(): ?MilestoneInterface
    {
        return $this->milestone;
    }

    public function setMilestone(?MilestoneInterface $milestone): void
    {
        $this->milestone = $milestone;
    }

    public function getPayment(): ?PaymentInterface
    {
        return $this->payment;
    }

    public function setPayment(?PaymentInterface $payment): void
    {
        $this->payment = $payment;
    }

    public function getPaidAt(): ?\DateTimeImmutable
    {
        return $this->paidAt;
    }

    public function setPaidAt(?\DateTimeImmutable $paidAt): void
    {
        $this->paidAt = $paidAt;
    }
}