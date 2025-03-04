<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EvenementType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/evenement')]
class EvenementController extends AbstractController
{
    #[Route('/list', name: 'app_evenement_index', methods: ['GET'])]
    public function index(EventRepository $eventRepository): Response
    {
        return $this->render('evenement/index.html.twig', [
            'evenements' => $eventRepository->findAllOrderedByDate(),
        ]);
    }

    #[Route('/new', name: 'app_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $evenement = new Event();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($evenement);
            $entityManager->flush();

            $this->addFlash('success', 'L\'événement a été créé avec succès.');
            return $this->redirectToRoute('app_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('evenement/new.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evenement_show', methods: ['GET'])]
    public function show(Event $evenement): Response
    {
        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $evenement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            
            $this->addFlash('success', 'L\'événement a été modifié avec succès.');
            return $this->redirectToRoute('app_evenement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_evenement_delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$event->getId(), $request->getPayload()->getString('_token'))) {
            try {
                // First, remove all related donations
                foreach ($event->getDonations() as $donation) {
                    $entityManager->remove($donation);
                }
                
                // Then remove the event
                $entityManager->remove($event);
                $entityManager->flush();
                
                $this->addFlash('success', 'L\'événement a été supprimé avec succès.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Impossible de supprimer l\'événement.');
            }
        }

        return $this->redirectToRoute('app_evenement_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/donations', name: 'app_evenement_donations', methods: ['GET'])]
    public function showDonations(Event $evenement): Response
    {
        return $this->render('evenement/donations.html.twig', [
            'evenement' => $evenement,
            'donations' => $evenement->getDonations()
        ]);
    }

    #[Route('/{id}/top-donateurs', name: 'app_evenement_top_donateurs', methods: ['GET'])]
    public function getTopDonateurs(Event $event): Response
    {
        $donations = $event->getDonations()
            ->toArray();
        
        // Trier les donations par montant décroissant
        usort($donations, function($a, $b) {
            return $b->getMontant() - $a->getMontant();
        });
        
        // Prendre les 5 premiers
        $topDonations = array_slice($donations, 0, 5);
        
        return $this->render('evenement/_top_donateurs.html.twig', [
            'donations' => $topDonations,
            'event' => $event
        ]);
    }
}
