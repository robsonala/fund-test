<?php

namespace App\Command;

use App\Repository\FundsSyncRepository;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use App\Services\SyncFundsService;
use Exception;

#[AsCommand(
    name: 'app:sync-funds',
    description: 'Sync funds from external API.',
)]
class SyncFundsCommand extends Command
{
    public function __construct(
        private SyncFundsService $syncFundsService,
        private FundsSyncRepository $fundsSyncRepository,
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    public function __invoke(OutputInterface $output): int
    {
        $output->writeln('Started Funds sync process.');

        $codes = $this->fundsSyncRepository->findCodesToSync(new DateTime());

        $output->writeln('Codes to sync: ' . implode(', ', $codes));

        try {
            $this->entityManager->beginTransaction();

            $syncedCodes = $this->syncFundsService->syncFunds($codes);

            $output->writeln('Synced codes: ' . implode(', ', $syncedCodes));

            $this->fundsSyncRepository->updateLastSyncedAt($syncedCodes, new DateTime());

            $this->entityManager->commit();

            $output->writeln('Finished Funds sync process.');
        } catch (Exception $e) {
            $this->entityManager->rollBack();
            $output->writeln('Error during sync: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}