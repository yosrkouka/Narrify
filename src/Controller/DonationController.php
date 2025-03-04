<?php

namespace App\Controller;

use App\Entity\Donation;
use App\Entity\Event;
use App\Form\DonationType;
use App\Repository\DonationRepository;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/donation')]
final class DonationController extends AbstractController
{
    private $entityManager;
    private $eventRepository;

    public function __construct(EntityManagerInterface $entityManager, EventRepository $eventRepository)
    {
        $this->entityManager = $entityManager;
        $this->eventRepository = $eventRepository;
    }

    #[Route(name: 'app_donation_index', methods: ['GET'])]
    public function index(DonationRepository $donationRepository): Response
    {
        return $this->render('donation/index.html.twig', [
            'donations' => $donationRepository->findAll(),
        ]);
    }

    private function checkDonationLimit(Event $event, float $newDonationAmount): array
    {
        $totalDonations = 0;
        foreach ($event->getDonations() as $donation) {
            $totalDonations += $donation->getMontant();
        }

        $objectif = $event->getCollectObjectif();
        if ($totalDonations + $newDonationAmount > $objectif) {
            $remaining = max(0, $objectif - $totalDonations);
            
            // Trouver des événements similaires
            $similarEvents = $this->eventRepository->findBy(['typeEvenement' => $event->getTypeEvenement()]);
            
            $availableEvents = array_filter($similarEvents, function($evt) use ($event) {
                if ($evt->getId() === $event->getId()) {
                    return false;
                }
                $eventTotal = $this->getTotalDonations($evt);
                return $eventTotal < $evt->getCollectObjectif();
            });

            $message = "Désolé, votre don de {$newDonationAmount}€ ne peut pas être accepté. ";
            if ($remaining > 0) {
                $message .= "L'objectif de collecte de {$objectif}€ est presque atteint, il ne reste que {$remaining}€ à collecter. ";
            } else {
                $message .= "L'objectif de collecte de {$objectif}€ est déjà atteint. ";
            }
            
            if (!empty($availableEvents)) {
                $message .= "Voici d'autres événements similaires qui ont besoin de soutien :";
            } else {
                $message .= "Il n'y a pas d'autres événements similaires disponibles pour le moment.";
            }

            return [
                'success' => false,
                'message' => $message,
                'similarEvents' => array_map(function($evt) {
                    $remaining = $evt->getCollectObjectif() - $this->getTotalDonations($evt);
                    return [
                        'id' => $evt->getId(),
                        'titre' => $evt->getTitre(),
                        'typeEvenement' => $evt->getTypeEvenement(),
                        'objectif' => $evt->getCollectObjectif(),
                        'remaining' => $remaining
                    ];
                }, $availableEvents)
            ];
        }

        return ['success' => true];
    }

    private function getTotalDonations(Event $event): float
    {
        $total = 0;
        foreach ($event->getDonations() as $donation) {
            $total += $donation->getMontant();
        }
        return $total;
    }

    #[Route('/{id}', name: 'app_donation_show', methods: ['GET'])]
    public function show(Donation $donation): Response
    {
        return $this->render('donation/show.html.twig', [
            'donation' => $donation,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_donation_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Donation $donation, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_donation_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('donation/edit.html.twig', [
            'donation' => $donation,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_donation_delete', methods: ['POST'])]
    public function delete(Request $request, Donation $donation, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$donation->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($donation);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_donation_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/new-modal/{eventId}', name: 'app_donation_new_modal', methods: ['GET', 'POST'])]
    public function newModal(
        Request $request, 
        EntityManagerInterface $entityManager,
        int $eventId
    ): Response {
        $event = $entityManager->getRepository(Event::class)->find($eventId);
        if (!$event) {
            throw $this->createNotFoundException('Événement non trouvé');
        }

        $donation = new Donation();
        $donation->setDateDon(new \DateTime());
        $donation->setEvent($event);
        
        $form = $this->createForm(DonationType::class, $donation, [
            'action' => $this->generateUrl('app_donation_new_ajax', ['eventId' => $eventId]),
            'attr' => ['id' => 'donation-modal-form']
        ]);

        return $this->render('donation/_form_modal.html.twig', [
            'form' => $form,
            'event' => $event
        ]);
    }

    #[Route('/new-ajax/{eventId}', name: 'app_donation_new_ajax', methods: ['POST'])]
    public function newAjax(Request $request, int $eventId): Response
    {
        $event = $this->eventRepository->find($eventId);
        if (!$event) {
            return $this->json([
                'success' => false,
                'message' => 'Événement non trouvé.'
            ]);
        }

        $donation = new Donation();
        $donation->setDateDon(new \DateTime());
        $donation->setEvent($event);
        
        $form = $this->createForm(DonationType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $check = $this->checkDonationLimit($event, $donation->getMontant());
            
            if (!$check['success']) {
                return $this->json($check);
            }

            $this->entityManager->persist($donation);
            $this->entityManager->flush();

            return $this->json([
                'success' => true,
                'message' => 'Merci pour votre don !'
            ]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Le formulaire contient des erreurs.'
        ]);
    }

    #[Route('/donation/{id}', name: 'app_donation_create', methods: ['POST'])]
    public function createDonation(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        $amount = $request->request->get('amount');
        
        if (!is_numeric($amount) || $amount <= 0) {
            $this->addFlash('error', 'Le montant du don doit être un nombre positif.');
            return $this->redirectToRoute('app_evenement_show', ['id' => $event->getId()]);
        }

        // Create new donation
        $donation = new Donation();
        $donation->setMontant(floatval($amount));
        $donation->setDateDon(new \DateTime());
        $donation->setTypeDon('direct');
        $donation->setEvent($event);
        
        $entityManager->persist($donation);
        $entityManager->flush();

        $this->addFlash('success', 'Merci pour votre don !');
        return $this->redirectToRoute('app_evenement_show', ['id' => $event->getId()]);
    }

    #[Route('/donation/charge/{eventId}', name: 'app_donation_charge', methods: ['POST'])]
    public function charge(Request $request, EntityManagerInterface $entityManager, int $eventId): Response
    {
        $event = $this->eventRepository->find($eventId);
        if (!$event) {
            return $this->json(['success' => false, 'message' => 'Événement non trouvé.']);
        }

        $amount = $request->request->get('amount');
        $token = $request->request->get('stripeToken');

        // Validate the amount
        if (!is_numeric($amount) || $amount <= 0) {
            return $this->json(['success' => false, 'message' => 'Le montant du don doit être un nombre positif.']);
        }

        // Create a new donation
        $donation = new Donation();
        $donation->setMontant(floatval($amount));
        $donation->setDateDon(new \DateTime());
        $donation->setTypeDon('stripe'); // Update type to 'stripe'
        $donation->setEvent($event); // Associate the donation with the event

        // Process the payment with Stripe
        \Stripe\Stripe::setApiKey('sk_test_51QyKMrRsJkqv4O4PJ6WZmj5ASIWDDWsStI1BK9QblCf3TpkwkX1PLLy04LjfORphyejHYjLBH5A3FljHbpydhIMv00qJNrF8lS');

        try {
            $charge = \Stripe\Charge::create([
                'amount' => $amount * 100, // Amount in cents
                'currency' => 'eur',
                'source' => $token,
                'description' => 'Donation',
            ]);

            // Save the donation to the database
            $entityManager->persist($donation);
            $entityManager->flush();

            // Redirect to the index page after successful donation
            return $this->redirectToRoute('app_evenement_index'); // Adjust the route name as necessary
        } catch (\Exception $e) {
            return $this->json(['success' => false, 'message' => 'Erreur lors du traitement du paiement: ' . $e->getMessage()]);
        }
    }

    //back//
}
