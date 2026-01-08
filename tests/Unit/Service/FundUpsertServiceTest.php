<?php

namespace App\Tests\Unit\Service;

use App\Entity\Fund;
use App\Repository\FundRepository;
use App\Services\FundUpsertService;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class FundUpsertServiceTest extends TestCase
{
    private FundUpsertService $service;
    private EntityManagerInterface $entityManager;
    private FundRepository $fundRepository;

    protected function setUp(): void
    {
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->fundRepository = $this->createMock(FundRepository::class);
        
        $this->service = new FundUpsertService($this->entityManager, $this->fundRepository);
    }

    public function testUpsertCreatesNewFundWhenNotFound(): void
    {
        $this->fundRepository
            ->expects($this->once())
            ->method('findOneBy')
            ->with(['market_code' => 'FUND:BN0S2V9'])
            ->willReturn(null);

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $data = [
            'quote' => [
                'marketCode' => 'FUND:BN0S2V9',
                'name' => 'Test Fund',
                'lastPrice' => '100',
                'lastPriceDate' => '2024-01-01',
                'ongoingCharge' => '0.5',
                'sectorName' => 'Tech',
                'currency' => 'GBP',
            ],
        ];

        $result = $this->service->upsert($data);

        $this->assertInstanceOf(Fund::class, $result);
        $this->assertEquals('FUND:BN0S2V9', $result->getMarketCode());
    }

    public function testUpsertUpdatesExistingFund(): void
    {
        $existingFund = new Fund();
        $existingFund->setMarketCode('FUND:BN0S2V9');
        $existingFund->setName('Old Name');

        $this->fundRepository
            ->expects($this->once())
            ->method('findOneBy')
            ->with(['market_code' => 'FUND:BN0S2V9'])
            ->willReturn($existingFund);

        $this->entityManager
            ->expects($this->once())
            ->method('persist');

        $this->entityManager
            ->expects($this->once())
            ->method('flush');

        $data = [
            'quote' => [
                'marketCode' => 'FUND:BN0S2V9',
                'name' => 'New Name',
                'lastPrice' => '100',
                'lastPriceDate' => '2024-01-01',
                'ongoingCharge' => '0.5',
                'sectorName' => 'Tech',
                'currency' => 'GBP',
            ],
        ];

        $result = $this->service->upsert($data);

        $this->assertEquals('New Name', $result->getName());
    }
}
