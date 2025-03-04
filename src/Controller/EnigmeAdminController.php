<?php

namespace App\Controller;

use App\Entity\Enigme;
use App\Form\EnigmeType;
use App\Repository\EnigmeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class EnigmeAdminController extends AbstractController
{
    // List all enigmes (Read)
    #[Route('/enigme/admin/index', name: 'app_enigme_admin_index')]
    public function index(EnigmeRepository $enigmeRepository): Response
    {
        $enigmes = $enigmeRepository->findAll();
        return $this->render('enigme_admin/index.html.twig', [
            'enigmes' => $enigmes,
        ]);
    }

    // Create new enigme (Create)
    #[Route('/enigme/admin/new', name: 'app_enigme_admin_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $enigme = new Enigme();
        $form = $this->createForm(EnigmeType::class, $enigme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($enigme);
            $entityManager->flush();
            $this->addFlash('success', 'Énigme créée avec succès.');

            return $this->redirectToRoute('app_enigme_admin_index');
        }

        return $this->render('enigme_admin/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/enigme/admin/{id}/show', name: 'app_enigme_admin_show', methods: ['GET'])]
    public function show(Enigme $enigme): Response
    {
        return $this->render('enigme_admin/show.html.twig', [
            'enigme' => $enigme,
        ]);
    }
    // Edit an enigme (Update)
    #[Route('/enigme/admin/{id}/edit', name: 'app_enigme_admin_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Enigme $enigme, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EnigmeType::class, $enigme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Énigme mise à jour avec succès.');

            return $this->redirectToRoute('app_enigme_admin');
        }

        return $this->render('enigme_admin/edit.html.twig', [
            'enigme' => $enigme,
            'form' => $form->createView(),
        ]);
    }
   
    // Delete an enigme (Delete)
    #[Route('/enigme/admin/{id}/delete', name: 'app_enigme_admin_delete', methods: ['POST'])]
    public function delete(Request $request, Enigme $enigme, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $enigme->getId(), $request->request->get('_token'))) {
            $entityManager->remove($enigme);
            $entityManager->flush();
            $this->addFlash('success', 'Énigme supprimée avec succès.');
        }

        return $this->redirectToRoute('app_enigme_admin');
    }
}
