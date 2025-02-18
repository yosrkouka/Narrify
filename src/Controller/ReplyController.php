<?php

namespace App\Controller;
use App\Entity\Post;

use App\Entity\Reply;
use App\Form\ReplyType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ReplyController extends AbstractController
{
    // Edit Reply
  // Edit Reply
#[Route('/reply/edit/{id}', name: 'reply_edit')]
public function edit(Request $request, Reply $reply, EntityManagerInterface $entityManager): Response
{
    // Create a form for editing the reply
    $form = $this->createForm(ReplyType::class, $reply);

    // Handle the form submission
    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->flush(); // Save changes to the database

        // Redirect back to the first associated post's page (if it exists)
        $posts = $reply->getPost(); // Get the associated posts
        if (!$posts->isEmpty()) {
            $firstPost = $posts->first(); // Get the first post from the collection
            return $this->redirectToRoute('post_show', [
                'id' => $firstPost->getId(),
            ]);
        }

        // If no posts are associated, redirect to a generic page
        return $this->redirectToRoute('post_list'); // Change 'post_list' as needed
    }

    // Render the form to edit the reply
    return $this->render('reply/edit.html.twig', [
        'form' => $form->createView(),
        'reply' => $reply,
    ]);
}

   // ReplyController.php

#[Route('/reply/delete/{id}', name: 'reply_delete')]
public function delete(Request $request, Reply $reply, EntityManagerInterface $entityManager): Response
{
    // Get the first associated post (assuming one reply belongs to one post)
    $post = $reply->getPost()->first(); // Get the first post in the collection
    $postId = $post ? $post->getId() : null; // Retrieve the ID from the Post entity, if it exists

    // Remove the reply from the database
    $entityManager->remove($reply);
    $entityManager->flush();

    // Redirect to the post's page after deletion
    return $this->redirectToRoute('post_show', ['id' => $postId]);
}

}