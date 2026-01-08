<?php

namespace App\Entity;

use App\Repository\FundRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FundRepository::class)]
#[ORM\Index(columns: ['last_price'], name: 'idx_last_price')]
#[ORM\Index(columns: ['last_price_date'], name: 'idx_last_price_date')]
#[ORM\Index(columns: ['ongoing_charge'], name: 'idx_ongoing_charge')]
#[ORM\Index(columns: ['rating_analyst'], name: 'idx_rating_analyst')]
#[ORM\Index(columns: ['currency'], name: 'idx_currency')]
#[ORM\UniqueConstraint(columns: ['market_code'], name: 'unique_market_code')]
class Fund
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 55)]
    private ?string $market_code = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $last_price = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $last_price_date = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $ongoing_charge = null;

    #[ORM\Column(length: 255)]
    private ?string $sector_name = null;

    #[ORM\Column(length: 5)]
    private ?string $currency = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $objective = null;

    #[ORM\Column]
    private ?int $rating_analyst = null;

    #[ORM\Column(nullable: true)]
    private ?int $rating_srri = null;

    /**
     * @var Collection<int, FundAssets>
     */
    #[ORM\OneToMany(targetEntity: FundAssets::class, mappedBy: 'fund', orphanRemoval: true)]
    private Collection $assets;

    /**
     * @var Collection<int, FundHoldings>
     */
    #[ORM\OneToMany(targetEntity: FundHoldings::class, mappedBy: 'fund', orphanRemoval: true)]
    private Collection $holdings;

    public function __construct()
    {
        $this->assets = new ArrayCollection();
        $this->holdings = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getMarketCode(): ?string
    {
        return $this->market_code;
    }

    public function setMarketCode(string $market_code): static
    {
        $this->market_code = $market_code;

        return $this;
    }

    public function getLastPrice(): ?string
    {
        return $this->last_price;
    }

    public function setLastPrice(string $last_price): static
    {
        $this->last_price = $last_price;

        return $this;
    }

    public function getLastPriceDate(): ?\DateTime
    {
        return $this->last_price_date;
    }

    public function setLastPriceDate(\DateTime $last_price_date): static
    {
        $this->last_price_date = $last_price_date;

        return $this;
    }

    public function getOngoingCharge(): ?string
    {
        return $this->ongoing_charge;
    }

    public function setOngoingCharge(string $ongoing_charge): static
    {
        $this->ongoing_charge = $ongoing_charge;

        return $this;
    }

    public function getSectorName(): ?string
    {
        return $this->sector_name;
    }

    public function setSectorName(string $sector_name): static
    {
        $this->sector_name = $sector_name;

        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }

    public function getObjective(): ?string
    {
        return $this->objective;
    }

    public function setObjective(string $objective): static
    {
        $this->objective = $objective;

        return $this;
    }

    public function getRatingAnalyst(): ?int
    {
        return $this->rating_analyst;
    }

    public function setRatingAnalyst(int $rating_analyst): static
    {
        $this->rating_analyst = $rating_analyst;

        return $this;
    }

    public function getRatingSrri(): ?int
    {
        return $this->rating_srri;
    }

    public function setRatingSrri(?int $rating_srri): static
    {
        $this->rating_srri = $rating_srri;

        return $this;
    }

    /**
     * @return Collection<int, FundAssets>
     */
    public function getAssets(): Collection
    {
        return $this->assets;
    }

    public function addAsset(FundAssets $asset): static
    {
        if (!$this->assets->contains($asset)) {
            $this->assets->add($asset);
            $asset->setFund($this);
        }

        return $this;
    }

    public function removeAsset(FundAssets $asset): static
    {
        if ($this->assets->removeElement($asset)) {
            // set the owning side to null (unless already changed)
            if ($asset->getFund() === $this) {
                $asset->setFund(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, FundHoldings>
     */
    public function getHoldings(): Collection
    {
        return $this->holdings;
    }

    public function addHolding(FundHoldings $holding): static
    {
        if (!$this->holdings->contains($holding)) {
            $this->holdings->add($holding);
            $holding->setFund($this);
        }

        return $this;
    }

    public function removeHolding(FundHoldings $holding): static
    {
        if ($this->holdings->removeElement($holding)) {
            // set the owning side to null (unless already changed)
            if ($holding->getFund() === $this) {
                $holding->setFund(null);
            }
        }

        return $this;
    }
}
