<?php

namespace App\Controller;

use App\Modal\StarShip;
use App\Repository\StarShipRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('//api/starships')]
class StarShipApiController extends AbstractController
{
    #[Route('')]
    public function getCollection(StarShipRepository $starShipRepository): Response
    {

        $myShip = $starShipRepository->findAll();
        return $this->json($myShip);
    }
    #[Route('/{id<\d+>}', name: 'starship', methods: ['GET'])]
    public function get(int $id, StarShipRepository $starShipRepository): Response
    {
        $starShip = $starShipRepository->findById($id);
        if (!$starShip) {
            throw $this->createNotFoundException('StarShip not found');
        }
        return $this->json($starShip);
    }
}
