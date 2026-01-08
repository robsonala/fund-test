<?php

namespace App\Tests\Unit\Serializer;

use App\Entity\Fund;
use App\Entity\FundAssets;
use App\Entity\FundHoldings;
use App\Serializer\FundSerializer;
use DateTime;
use PHPUnit\Framework\TestCase;

class FundSerializerTest extends TestCase
{
    private FundSerializer $serializer;

    protected function setUp(): void
    {
        $this->serializer = new FundSerializer();
    }

    public function testSerializeBasicFundData(): void
    {
        $fund = new Fund();
        $fund->setName('VT AJ Bell Responsible Gr I GBP Acc');
        $fund->setMarketCode('FUND:BN0S2V9');
        $fund->setLastPrice('1.20138');
        $fund->setLastPriceDate(new DateTime('2024-06-04'));
        $fund->setOngoingCharge('0.45');
        $fund->setSectorName('Flexible Investment');
        $fund->setCurrency('GBP');
        $fund->setObjective('Test objective');
        $fund->setRatingAnalyst(4);
        $fund->setRatingSrri(5);

        $serialized = $this->serializer->serialize($fund);

        $this->assertEquals('VT AJ Bell Responsible Gr I GBP Acc', $serialized['name']);
        $this->assertEquals('FUND:BN0S2V9', $serialized['marketCode']);
        $this->assertEquals('1.20138', $serialized['lastPrice']);
        $this->assertEquals('2024-06-04', $serialized['lastPriceDate']);
        $this->assertEquals('0.45', $serialized['ongoingCharge']);
        $this->assertEquals('Flexible Investment', $serialized['sectorName']);
        $this->assertEquals('GBP', $serialized['currency']);
        $this->assertEquals('Test objective', $serialized['objective']);
        $this->assertEquals(4, $serialized['ratingAnalyst']);
        $this->assertEquals(5, $serialized['ratingSrri']);
    }

    public function testSerializeWithAssets(): void
    {
        $fund = new Fund();
        $fund->setName('Test Fund');
        $fund->setMarketCode('TEST:001');
        $fund->setLastPrice('100');
        $fund->setLastPriceDate(new DateTime());
        $fund->setOngoingCharge('0.5');
        $fund->setSectorName('Test');
        $fund->setCurrency('GBP');
        $fund->setObjective('Test');
        $fund->setRatingAnalyst(1);

        $asset = new FundAssets();
        $asset->setLabel('Stock');
        $asset->setValue('85.27585');
        $fund->addAsset($asset);

        $serialized = $this->serializer->serialize($fund);

        $this->assertCount(1, $serialized['assets']);
        $this->assertEquals('Stock', $serialized['assets'][0]['label']);
        $this->assertEquals('85.27585', $serialized['assets'][0]['value']);
    }

    public function testSerializeWithHoldings(): void
    {
        $fund = new Fund();
        $fund->setName('Test Fund');
        $fund->setMarketCode('TEST:001');
        $fund->setLastPrice('100');
        $fund->setLastPriceDate(new DateTime());
        $fund->setOngoingCharge('0.5');
        $fund->setSectorName('Test');
        $fund->setCurrency('GBP');
        $fund->setObjective('Test');
        $fund->setRatingAnalyst(1);

        $holding = new FundHoldings();
        $holding->setName('Xtrackers MSCI USA ESG ETF 1C');
        $holding->setWeighting('17.88353');
        $fund->addHolding($holding);

        $serialized = $this->serializer->serialize($fund);

        $this->assertCount(1, $serialized['holdings']);
        $this->assertEquals('Xtrackers MSCI USA ESG ETF 1C', $serialized['holdings'][0]['name']);
        $this->assertEquals('17.88353', $serialized['holdings'][0]['weighting']);
    }
}
