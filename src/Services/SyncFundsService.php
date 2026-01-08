<?php

namespace App\Services;

use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class SyncFundsService
{
    private HttpClientInterface $httpClient;
    
    private const EXTERNAL_API_URL = 'https://cdn.core3-dev.ajbbuild.uk/interview/';

    public function __construct(HttpClientInterface $httpClient, private LoggerInterface $logger, private FundUpsertService $fundUpsertService)
    {
        $this->httpClient = $httpClient->withOptions([
            'base_uri' => self::EXTERNAL_API_URL,
            'headers' => [
                'Accept' => 'application/json',
            ],
        ]);
    }

    private function fetchData(string $code): ResponseInterface
    {
        return $this->httpClient->request('GET', "{$code}.json");
    }

    public function syncFunds(array $codes): array
    {
        $successfullySynced = [];

        foreach ($codes as $code) {
            try {
                $response = $this->fetchData($code);
                $successfullySynced[] = $code;
            } catch (Exception $e) {
                $this->logger->error("Failed to fetch data for code {$code}: " . $e->getMessage());
                continue;
            }

            $data = $response->toArray();

            if (!isset($data['data'])) {
                $this->logger->warning("No data found for code {$code}");
                continue;
            }

            $this->fundUpsertService->upsert($data['data']);
        }
        
        return $successfullySynced;
    }
}