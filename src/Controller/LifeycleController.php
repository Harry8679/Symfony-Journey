<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LifeycleController extends AbstractController
{
    #[Route('/lifeycle', name: 'app_lifeycle')]
    public function index(): Response
    {
        return $this->render('lifeycle/index.html.twig', [
            'controller_name' => 'LifeycleController',
        ]);
    }
}
