<?php

namespace App\Serializer;

use App\Entity\Fund;
use App\Entity\FundAssets;
use App\Entity\FundHoldings;

class FundSerializer
{
    private function serializeAssets(FundAssets $asset): array
    {
        return [
            'id' => $asset->getId(),
            'label' => $asset->getLabel(),
            'value' => $asset->getValue(),
        ];
    }

    private function serializeHoldings(FundHoldings $holding): array
    {
        return [
            'id' => $holding->getId(),
            'name' => $holding->getName(),
            'weighting' => $holding->getWeighting(),
        ];
    }

    public function serialize(Fund $fund): array
    {
        return [
            'name' => $fund->getName(),
            'marketCode' => $fund->getMarketCode(),
            'lastPrice' => $fund->getLastPrice(),
            'lastPriceDate' => $fund->getLastPriceDate()?->format('Y-m-d'),
            'ongoingCharge' => $fund->getOngoingCharge(),
            'sectorName' => $fund->getSectorName(),
            'currency' => $fund->getCurrency(),
            'objective' => $fund->getObjective(),
            'ratingAnalyst' => $fund->getRatingAnalyst(),
            'ratingSrri' => $fund->getRatingSrri(),
            'assets' => array_map( fn($asset) => $this->serializeAssets($asset), $fund->getAssets()->toArray()),
            'holdings' => array_map( fn($holding) => $this->serializeHoldings($holding), $fund->getHoldings()->toArray()),
        ];
    }
}