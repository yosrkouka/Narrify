<?php

namespace App\Controller;

use App\Entity\Reply;
use App\Form\ReplyType;
use App\Service\HuggingFaceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReplyController extends AbstractController
{
    private $huggingFaceService;

    public function __construct(HuggingFaceService $huggingFaceService)
    {
        $this->huggingFaceService = $huggingFaceService;
    }

    #[Route('/reply/edit/{id}', name: 'reply_edit')]
    public function edit(Request $request, Reply $reply, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReplyType::class, $reply);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Check for toxic content
            if ($this->huggingFaceService->isToxic($reply->getContent())) {
                $this->addFlash('error', 'Your reply contains inappropriate content and cannot be updated.');
                return $this->redirectToRoute('reply_edit', ['id' => $reply->getId()]);
            }

            $entityManager->flush();

            $posts = $reply->getPost();
            if (!$posts->isEmpty()) {
                $firstPost = $posts->first();
                return $this->redirectToRoute('post_show', ['id' => $firstPost->getId()]);
            }

            return $this->redirectToRoute('post_list');
        }

        return $this->render('reply/edit.html.twig', [
            'form' => $form->createView(),
            'reply' => $reply,
        ]);
    }

    #[Route('/reply/delete/{id}', name: 'reply_delete')]
    public function delete(Request $request, Reply $reply, EntityManagerInterface $entityManager): Response
    {
        $post = $reply->getPost()->first(); // Get the first post in the collection
        $postId = $post ? $post->getId() : null; // Retrieve the ID from the Post entity, if it exists

        $entityManager->remove($reply);
        $entityManager->flush();

        return $this->redirectToRoute('post_show', ['id' => $postId]);
    }
}