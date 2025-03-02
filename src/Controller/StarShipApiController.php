<?php

namespace App\Controller;

use App\Modal\StarShip;
use App\Repository\StarShipRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StarShipApiController extends AbstractController
{
    #[Route('/api/starships')]
    public function getCollection(StarShipRepository $starShipRepository): Response
    {

        $myShip = $starShipRepository->findAll();
        return $this->json($myShip);
    }
}
