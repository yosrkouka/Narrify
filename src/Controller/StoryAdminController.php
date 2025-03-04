<?php

namespace App\Controller;

use App\Entity\Story;
use App\Form\StoryType;
use App\Repository\ChapterRepository;
use App\Repository\StoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Service\NotificationService;

#[Route('/story/admin')]
final class StoryAdminController extends AbstractController
{
    #[Route('/', name: 'app_story_admin', methods: ['GET'])]
    public function index(StoryRepository $storyRepository): Response
    {
        return $this->render('story_admin/index.html.twig', [
            'stories' => $storyRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_story_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ValidatorInterface $validator, NotificationService $pusherService): Response
    {
        $story = new Story();
        $form = $this->createForm(StoryType::class, $story);
        $form->handleRequest($request);
        $errors = $validator->validate($story);

        if ($form->isSubmitted() && $form->isValid()) {
            $story->setPublishDate(new \DateTime()); // Automatically set publish date
            $entityManager->persist($story);
            $entityManager->flush();
            $pusherService->sendNotification($story);
            return $this->redirectToRoute('app_story_admin');
        }

        return $this->render('story_admin/new.html.twig', [
            'form' => $form,
            'errors' => $errors
        ]);
    }
    

    #[Route('/{id}', name: 'app_admin_story_show', methods: ['GET'])]
    public function show(Story $story,ChapterRepository $chapterRepository): Response
    {
        $chapters = $chapterRepository->findBy(['story' => $story]);
        return $this->render('story_admin/show.html.twig', [
            'story' => $story,
            'chapters'=>$chapters
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_story_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Story $story, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StoryType::class, $story);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_story_admin');
        }

        return $this->render('story_admin/edit.html.twig', [
            'form' => $form,
            'story' => $story,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_story_delete', methods: ['POST'])]
    public function delete(Request $request, Story $story, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $story->getId(), $request->request->get('_token'))) {
            $entityManager->remove($story);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_story_admin');
    }
 
}
