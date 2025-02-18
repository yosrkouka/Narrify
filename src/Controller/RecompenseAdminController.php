<?php

namespace App\Controller;

use App\Entity\Recompense;
use App\Form\RecompenseType;
use App\Repository\RecompenseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class RecompenseAdminController extends AbstractController
{
    // Afficher toutes les récompenses (Read)
    #[Route('/recompense/admin/index', name: 'app_recompense_admin_index')]
    public function index(RecompenseRepository $recompenseRepository): Response
    {
        $recompenses = $recompenseRepository->findAll();
        return $this->render('recompense_admin/index.html.twig', [
            'recompenses' => $recompenses,
        ]);
    }

    // Créer une récompense (Create)
    #[Route('/recompense/admin/new', name: 'app_recompense_admin_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $recompense = new Recompense();
        $form = $this->createForm(RecompenseType::class, $recompense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($recompense);
            $entityManager->flush();
            $this->addFlash('success', 'Récompense créée avec succès.');

            return $this->redirectToRoute('app_recompense_admin_index');
        }

        return $this->render('recompense_admin/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/recompense/admin/{id}/show', name: 'app_recompense_admin_show', methods: ['GET'])]
    public function show(Recompense $recompense): Response
    {
        return $this->render('recompense_admin/show.html.twig', [
            'recompense' => $recompense,
        ]);
    }
    // Modifier une récompense (Update)
    #[Route('/recompense/admin/{id}/edit', name: 'app_recompense_admin_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Recompense $recompense, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RecompenseType::class, $recompense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Récompense mise à jour avec succès.');

            return $this->redirectToRoute('app_recompense_admin_index');
        }

        return $this->render('recompense_admin/edit.html.twig', [
            'recompense' => $recompense,
            'form' => $form->createView(),
        ]);
    }

    // Supprimer une récompense (Delete)
    #[Route('/recompense/admin/{id}/delete', name: 'app_recompense_admin_delete', methods: ['POST'])]
    public function delete(Request $request, Recompense $recompense, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $recompense->getId(), $request->request->get('_token'))) {
            $entityManager->remove($recompense);
            $entityManager->flush();
            $this->addFlash('success', 'Récompense supprimée avec succès.');
        }

        return $this->redirectToRoute('app_recompense_admin_index');
    }
}
