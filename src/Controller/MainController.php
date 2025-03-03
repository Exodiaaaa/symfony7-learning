<?php

namespace App\Controller;

use App\Repository\StarShipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_main_homepage')]
    public function homePage(StarShipRepository $starShipRepository): Response
    {
        $ships = $starShipRepository->findAll();
        $myShip = $ships[array_rand($ships)];
        return $this->render('main/homePage.html.twig', [
            'ships' => $ships,
            'myShip' => $myShip,
        ]);
    }
}
