<?php

namespace App\Entity;

use App\Repository\FundHoldingsRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FundHoldingsRepository::class)]
class FundHoldings
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'holdings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Fund $fund = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 5)]
    private ?string $weighting = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFund(): ?Fund
    {
        return $this->fund;
    }

    public function setFund(?Fund $fund): static
    {
        $this->fund = $fund;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getWeighting(): ?string
    {
        return $this->weighting;
    }

    public function setWeighting(string $weighting): static
    {
        $this->weighting = $weighting;

        return $this;
    }
}
