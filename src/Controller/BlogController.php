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
    /**
     * Liste tous les articles, du plus récent au plus ancien.
     *
     * PostRepository est injecté automatiquement par Symfony
     * (autowiring) : c'est le repository Doctrine associé à l'entité Post.
     */
    #[Route('/blog', name: 'app_blog_index')]
    public function index(PostRepository $posts): Response
    {
        return $this->render('blog/index.html.twig', [
            // findBy() : méthode magique du repository.
            // 1er argument = critères (vide = tous), 2e = tri.
            'posts' => $posts->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    /**
     * Affiche et traite le formulaire de création d'un article.
     *
     * Request est la requête HTTP courante, injectée par Symfony.
     * EntityManagerInterface est le service Doctrine qui gère
     * la persistance (persist/flush).
     */
    #[Route('/blog/new', name: 'app_blog_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        // 1. On crée une nouvelle instance vide de Post.
        $post = new Post();

        // 2. On construit le formulaire à partir de PostType,
        //    relié à $post (data_class dans PostType).
        $form = $this->createForm(PostType::class, $post);

        // 3. On hydrate $post avec les données de la requête
        //    (si le formulaire a été soumis). Sans cette ligne,
        //    $post reste vide.
        $form->handleRequest($request);

        // 4. On vérifie que le formulaire est soumis ET valide
        //    (validation via le composant Validator, contraintes
        //    déclarées sur l'entité ou dans PostType).
        if ($form->isSubmitted() && $form->isValid()) {
            // 5. Champs techniques calculés côté serveur.
            $post->setCreatedAt(new \DateTimeImmutable());
            $post->setSlug(str_replace(' ', '-', $post->getTitle()));

            // 6. On persiste (Doctrine prépare l'INSERT)
            //    puis on flush (exécute réellement la requête SQL).
            $em->persist($post);
            $em->flush();

            // 7. Redirection vers la liste : c'est le pattern
            //    PRG (Post/Redirect/Get) qui évite qu'un
            //    rafraîchissement re-soumette le formulaire.
            return $this->redirectToRoute('app_blog_index');
        }

        // 8. Première visite (GET) ou formulaire invalide : on
        //    affiche le formulaire.
        return $this->render('blog/new.html.twig', [
            'form' => $form,
        ]);
    }
}