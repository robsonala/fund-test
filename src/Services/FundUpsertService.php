<?php

namespace App\Services;

use App\Entity\Fund;
use App\Entity\FundAssets;
use App\Entity\FundHoldings;
use App\Repository\FundRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;

class FundUpsertService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private FundRepository $fundRepository,
    ) {
    }

    public function upsert(array $data): Fund
    {
        $marketCode = $data['quote']['marketCode'] ?? null;

        $fund = $this->fundRepository->findOneBy(['market_code' => $marketCode]);

        if (!$fund) {
            $fund = new Fund();
            $fund->setMarketCode($marketCode);
        }

        if (isset($data['quote'])) {
            $quote = $data['quote'];
            $fund->setName($quote['name'] ?? $fund->getName());
            $fund->setLastPrice($quote['lastPrice'] ?? $fund->getLastPrice());
            
            if (isset($quote['lastPriceDate'])) {
                $fund->setLastPriceDate(new DateTime($quote['lastPriceDate']));
            }
            
            $fund->setOngoingCharge($quote['ongoingCharge'] ?? $fund->getOngoingCharge());
            $fund->setSectorName($quote['sectorName'] ?? $fund->getSectorName());
            $fund->setCurrency($quote['currency'] ?? $fund->getCurrency());
        }

        if (isset($data['profile'])) {
            $fund->setObjective($data['profile']['objective'] ?? $fund->getObjective());
        }

        if (isset($data['ratings'])) {
            $ratings = $data['ratings'];
            $fund->setRatingAnalyst($ratings['analystRating'] ?? $fund->getRatingAnalyst());
            $fund->setRatingSrri($ratings['SRRI'] ?? $fund->getRatingSrri());
        }

        if (isset($data['portfolio']['asset'])) {
            $this->upsertAssets($fund, $data['portfolio']['asset']);
        }

        if (isset($data['portfolio']['top10Holdings'])) {
            $this->upsertHoldings($fund, $data['portfolio']['top10Holdings']);
        }

        $this->entityManager->persist($fund);
        $this->entityManager->flush();

        return $fund;
    }

    private function upsertAssets(Fund $fund, array $assetsData): void
    {
        foreach ($fund->getAssets() as $asset) {
            $fund->removeAsset($asset);
            $this->entityManager->remove($asset);
        }

        foreach ($assetsData as $assetData) {
            $asset = new FundAssets();
            $asset->setLabel($assetData['label']);
            $asset->setValue($assetData['value']);
            $asset->setFund($fund);
            $fund->addAsset($asset);
            $this->entityManager->persist($asset);
        }
    }

    private function upsertHoldings(Fund $fund, array $holdingsData): void
    {
        foreach ($fund->getHoldings() as $holding) {
            $fund->removeHolding($holding);
            $this->entityManager->remove($holding);
        }

        foreach ($holdingsData as $holdingData) {
            $holding = new FundHoldings();
            $holding->setName($holdingData['name']);
            $holding->setWeighting($holdingData['weighting']);
            $holding->setFund($fund);
            $fund->addHolding($holding);
            $this->entityManager->persist($holding);
        }
    }
}
