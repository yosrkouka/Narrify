<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\StoryRepository;
use App\Repository\EnigmeRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Enigme;
use App\Form\EnigmeType;

#[Route('/admin', name: 'admin_')]
final class AdminController extends AbstractController
{ 
    #[Route('/', name: 'dashboard')]
    public function index(StoryRepository $storyRepository,EnigmeRepository $enigmeRepository ): Response
    {
        $stories = $storyRepository->findAll(); // Récupération des histoires si besoin
        $enigmes=$enigmeRepository->findAll();
        return $this->render('admin/dashboard.html.twig', [
            'stories' => $stories, // Passer les histoires à Twig
            'enigmes'=> $enigmes
        ]);
    }
    /*
    #[Route('admin/new', name: 'admin_enigmes_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $enigme = new Enigme();
        $form = $this->createForm(EnigmeType::class, $enigme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($enigme);
            $entityManager->flush();

            $this->addFlash('success', 'Énigme créée avec succès.');
            return $this->redirectToRoute('admin_enigmes_list'); // Assure-toi que cette route existe
        }

        return $this->render('admin/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'admin_enigmes_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Enigme $enigme, EntityManagerInterface $entityManager, EnigmeRepository $enigmeRepository): Response
    {
        $form = $this->createForm(EnigmeType::class, $enigme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Énigme mise à jour avec succès.');
            return $this->redirectToRoute('admin_enigmes_dashboard');
        }

        return $this->render('admin/dashboard.html.twig', [
            'form' => $form->createView(),
            'enigmes' => $enigmeRepository->findAll(),
        ]);
    }

    #[Route('/{id}/delete', name: 'admin_enigmes_delete', methods: ['POST'])]
    public function delete(Request $request, Enigme $enigme, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$enigme->getId(), $request->request->get('_token'))) {
            $entityManager->remove($enigme);
            $entityManager->flush();
            $this->addFlash('success', 'Énigme supprimée avec succès.');
        }

        return $this->redirectToRoute('admin_enigmes_dashboard');
    }*/
 
}

