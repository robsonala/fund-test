<?php

namespace App\Entity;

use App\Repository\FundsSyncRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FundsSyncRepository::class)]
#[ORM\UniqueConstraint(columns: ['code'], name: 'unique_code')]
class FundsSync
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 55)]
    private ?string $code = null;

    #[ORM\Column]
    private ?\DateTime $last_sync = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

        return $this;
    }

    public function getLastSync(): ?\DateTime
    {
        return $this->last_sync;
    }

    public function setLastSync(\DateTime $last_sync): static
    {
        $this->last_sync = $last_sync;

        return $this;
    }
}
