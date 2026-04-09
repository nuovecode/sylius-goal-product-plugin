<?php

declare(strict_types=1);

namespace Nuovecode\SyliusGoalProductPlugin\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\ProductInterface;

#[ORM\Entity]
#[ORM\Table(name: 'nuovecode_customer_goal_progress')]
class CustomerGoalProgress implements CustomerGoalProgressInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: 'Sylius\Component\Core\Model\CustomerInterface')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CustomerInterface $customer = null;

    #[ORM\ManyToOne(targetEntity: 'Sylius\Component\Core\Model\OrderInterface')]
    #[ORM\JoinColumn(nullable: false)]
    private ?OrderInterface $order = null;

    #[ORM\ManyToOne(targetEntity: 'Sylius\Component\Core\Model\ProductInterface')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ProductInterface $product = null;

    #[ORM\ManyToOne(targetEntity: MilestoneInterface::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?MilestoneInterface $currentMilestone = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $state = 'new';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomer(): ?CustomerInterface
    {
        return $this->customer;
    }

    public function setCustomer(?CustomerInterface $customer): void
    {
        $this->customer = $customer;
    }

    public function getOrder(): ?OrderInterface
    {
        return $this->order;
    }

    public function setOrder(?OrderInterface $order): void
    {
        $this->order = $order;
    }

    public function getProduct(): ?ProductInterface
    {
        return $this->product;
    }

    public function setProduct(?ProductInterface $product): void
    {
        $this->product = $product;
    }

    public function getCurrentMilestone(): ?MilestoneInterface
    {
        return $this->currentMilestone;
    }

    public function setCurrentMilestone(?MilestoneInterface $milestone): void
    {
        $this->currentMilestone = $milestone;
    }

    public function getState(): string
    {
        return $this->state;
    }

    public function setState(string $state): void
    {
        $this->state = $state;
    }
}