<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

    #[Route('/blog/new', name: 'app_blog_new')]
    public function new(Request $request, EntityManagerInterface $em): Response {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setCreatedAt(new \DateTimeImmutable());
            $post->setSlug(str_replace(' ', '-', $post->getTitle()));

            $em->persist($post);
            $em->flush();
        }

        return $this->render('blog/new.html.twig', [
            'form' => $form,
        ]);
    }
}
