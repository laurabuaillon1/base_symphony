<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController extends AbstractController
{

    #[Route('/hello', name: 'app_hello')]
    public function index(): Response
    {
        return $this->render('hello/index.html.twig', [
            'message' => 'Bienvenue dans Symfony avec Twigg !',
        ]);
    }

    #[Route('/hello/{nom}{prenom}', name: 'app_hello_paramètre')]
    public function secondIndex(string $nom, string $prenom): Response
    {

        return $this->render('hello/index.html.twig', [
            'nom' => $nom,
            'prenom' => $prenom,
        ]);
    }

    
    public function salut(string $nom): Response
    {
        return $this->render('hello/salut.html.twig', [
            'nom' => $nom,
        ]);
    }
}
