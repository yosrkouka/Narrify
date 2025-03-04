<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\Reply;
use App\Form\PostType;
use App\Form\ReplyType;
use App\Repository\PostRepository;
use App\Service\HuggingFaceService;
use App\Service\SwearWordFilter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse; // Add this for JSON responses
use Symfony\Component\Routing\Annotation\Route;

class PostAdminController extends AbstractController
{
    private $huggingFaceService;
    private $swearWordFilter;

    public function __construct(HuggingFaceService $huggingFaceService, SwearWordFilter $swearWordFilter)
    {
        $this->huggingFaceService = $huggingFaceService;
        $this->swearWordFilter = $swearWordFilter;
    }

    #[Route('/post/admin/new', name: 'post_admin_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $post = new Post();
        $post->setCreatedAt(new \DateTimeImmutable());

        $form = $this->createForm(PostType::class, $post);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Check for toxic content using Hugging Face API
            if ($this->huggingFaceService->isToxic($post->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'message' => 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            // Check for swear words
            if ($this->swearWordFilter->containsSwearWords($post->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'message' => 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            // Save the post if it passes both checks
            $entityManager->persist($post);
            $entityManager->flush();

            // Return a JSON response for successful submission
            return new JsonResponse(['success' => true, 'redirect' => $this->generateUrl('post_list')]);
        }

        return $this->render('post_admin/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/post/admin', name: 'post_admin_list')]
    public function list(PostRepository $postRepository): Response
    {
        $posts = $postRepository->findAll();

        return $this->render('post_admin/list.html.twig', [
            'posts' => $posts,
        ]);
    }

    #[Route('/post/admin/edit/{id}', name: 'post_admin_edit')]
    public function edit(Request $request, Post $post, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PostType::class, $post);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Check for toxic content using Hugging Face API
            if ($this->huggingFaceService->isToxic($post->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'message' => 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            // Check for swear words
            if ($this->swearWordFilter->containsSwearWords($post->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'message' => 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            $entityManager->flush();

            // Return a JSON response for successful update
            return new JsonResponse(['success' => true, 'redirect' => $this->generateUrl('post_list')]);
        }

        return $this->render('post_admin/edit.html.twig', [
            'form' => $form->createView(),
            'post' => $post,
        ]);
    }

    #[Route('/post/admin/delete/{id}', name: 'post_admin_delete')]
    public function delete(Request $request, Post $post, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($post);
        $entityManager->flush();

        return $this->redirectToRoute('post_admin_list');
    }

    #[Route('/post/admin/{id}', name: 'post_admin_show')]
    public function show(Post $post, Request $request, EntityManagerInterface $entityManager): Response
    {
        $reply = new Reply();
        $reply->setCreateAt(new \DateTimeImmutable());

        $form = $this->createForm(ReplyType::class, $reply);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Check for toxic content using Hugging Face API
            if ($this->huggingFaceService->isToxic($reply->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'message' => 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            // Check for swear words
            if ($this->swearWordFilter->containsSwearWords($reply->getContent())) {
                // Return a JSON response for dynamic pop-up
                return new JsonResponse(['success' => false, 'Uh-oh! It looks like your post contains some inappropriate language. Let’s keep the conversation kind and constructive!']);
            }

            $reply->addPost($post); // Link the reply to the current post
            $entityManager->persist($reply);
            $entityManager->flush();

            // Return a JSON response for successful reply submission
            return new JsonResponse(['success' => true, 'redirect' => $this->generateUrl('post_show', ['id' => $post->getId()])]);
        }

        return $this->render('post_admin/show.html.twig', [
            'post' => $post,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/post/admin/{id}/like', name: 'post_admin_like', methods: ['POST'])]
    public function like(Post $post, EntityManagerInterface $entityManager): Response
    {
        $post->addLike();
        $entityManager->flush();

        return $this->redirectToRoute('post_show', ['id' => $post->getId()]);
    }

    #[Route('/post/admin/{id}/dislike', name: 'post_admin_dislike', methods: ['POST'])]
    public function dislike(Post $post, EntityManagerInterface $entityManager): Response
    {
        $post->addDislike();
        $entityManager->flush();

        return $this->redirectToRoute('post_admin_show', ['id' => $post->getId()]);
    }

    #[Route('/post/admin/{id}/rate', name: 'post_admin_rate', methods: ['POST'])]
    public function rate(Post $post, Request $request, EntityManagerInterface $entityManager): Response
    {
        $rating = $request->request->get('rating');
        if ($rating !== null && is_numeric($rating)) {
            $post->addRating((float)$rating);
            $entityManager->flush();
        }

        return $this->redirectToRoute('post_admin_show', ['id' => $post->getId()]);
    }
}