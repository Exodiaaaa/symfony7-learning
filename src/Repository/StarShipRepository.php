<?php

namespace App\Repository;

use App\Modal\Enums\StarshipStatusEnum;
use App\Modal\StarShip;
use Psr\Log\LoggerInterface;

readonly class StarShipRepository
{
    public function __construct(
        private LoggerInterface $logger
    )
    {
    }

    public function findAll(): array
    {
        $this->logger->info('StarShips collection started');
        return [
            new StarShip(1, 'USS LeafyCruiser (NCC-0001)', 'Garden', 'Jean-Luc Pickles', StarshipStatusEnum::WAITING),
            new StarShip(2, 'USS  (NCC-0002)', 'Jarden', 'Jean-Luc TOMATO', StarshipStatusEnum::IN_PROGRESS),
            new StarShip(3, 'LeafyCruiser (NCC-0003)', 'Karden', 'Luc Pickles', StarshipStatusEnum::COMPLETED)
        ];
    }

    public function findById(int $id): ?StarShip
    {
        foreach ($this->findAll() as $ship) {
            if ($ship->getId() === $id) {
                return $ship;
            }
        }
        return null;
    }
}
