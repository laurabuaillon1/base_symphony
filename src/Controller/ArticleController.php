<?php

namespace App\Controller;

use App\Entity\Article;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/article', name: 'app_article')]
    public function index(): Response
    {
        return $this->render('article/index.html.twig', [
            'controller_name' => 'ArticleController',
        ]);
    }

     #[Route('/article/new', name: 'article_new')]
    public function ajouterArticle(EntityManagerInterface $em): Response
    {
        $article = new Article();
        $article->setTitre('Article Test');
        $article->setContenu('Contenu de l\'article test.');

        $em->persist($article);
        $em->flush();

        return new Response('Article ajouté avec succès.');
    }

    #[Route('/article/list', name: 'article_list')]
    public function listeArticles(ArticleRepository $repository): Response
{
    $articles = $repository->findAll();
    return $this->render('article/index.html.twig', [
        'articles' => $articles,
    ]);
}
}
