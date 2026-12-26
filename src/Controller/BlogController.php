<?php

namespace App\Controller;

use App\Repository\PostRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends AbstractController
{
    #[Route('/blog', name: 'app_blog_index')]
    public function index(PostRepository $posts): Response
    {
        return $this->render('blog/index.html.twig', [
            'posts' => $posts->findBy([], ['createdAt' => 'DESC']),
        ]);
    }
}
