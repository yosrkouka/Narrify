<?php

namespace App\Controller;

use App\Entity\Chapter;use App\Entity\Story;
use App\Form\ChapterType;
use App\Repository\ChapterRepository;use App\Repository\StoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/chapter/admin')]// Define a clear admin route prefix
final class ChapterAdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_chapter_index', methods: ['GET'])]
    public function index(ChapterRepository $chapterRepository): Response
    {
        return $this->render('chapter_admin/index.html.twig', [
            'chapters' => $chapterRepository->findAll(),
        ]);
    }

    #[Route('/new/{id}', name: 'app_admin_chapter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        $chapter = new Chapter();
        // Manually set the story entity
          $story = $entityManager->getRepository(Story::class)->find($id);
          $chapter->setStory($story);
    
        $form = $this->createForm(ChapterType::class, $chapter);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            // Get the content from the form
            $content = $chapter->getContent();
    
            // Define the path where to save the text file
            $fileName = 'chapter_' . uniqid() . '.txt';
            $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $fileName;
    
            // Save the content as a text file
            file_put_contents($filePath, $content);
    
            // Set the file path in the Chapter entity (store the path in the 'content' column)
            $rawContent = $form->get('content')->getData();
            $allowedTags = '<p><br><strong><em><u><a><h1><h2><h3>'; // Allow these tags
            $cleanedContent = strip_tags($rawContent, $allowedTags); // Clean the content
    
            // Set the cleaned content
            $chapter->setContent($cleanedContent);
    
            // Persist the Chapter entity
            $entityManager->persist($chapter);
            $entityManager->flush();
    
            return $this->redirectToRoute('app_admin_story_show', ['id' => $id], Response::HTTP_SEE_OTHER);
        }
        return $this->render('chapter_admin/new.html.twig', [
            'chapter' => $chapter,
            'form' => $form,
            'idStory'=>$id
    
        ]);
    
    }
    #[Route('/{id}', name: 'app_admin_chapter_show', methods: ['GET'])]
    public function show(Chapter $chapter): Response
    {
        return $this->render('chapter_admin/show.html.twig', [
            'chapter' => $chapter,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_chapter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Chapter $chapter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ChapterType::class, $chapter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_chapter_index');
        }

        return $this->render('chapter_admin/edit.html.twig', [
            'form' => $form,
            'chapter' => $chapter,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_chapter_delete', methods: ['POST'])]
    public function delete(Request $request, Chapter $chapter, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $chapter->getId(), $request->request->get('_token'))) {
            $entityManager->remove($chapter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_chapter_index');
    }
}
