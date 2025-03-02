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
use App\Service\NotificationService;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/admin', name: 'admin_')]
final class AdminController extends AbstractController
{ 
    private NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    #[Route('/', name: 'dashboard')]
    public function index(StoryRepository $storyRepository, EnigmeRepository $enigmeRepository): Response
    {
        $stories = $storyRepository->findAll();
        $enigmes = $enigmeRepository->findAll();

        return $this->render('admin/dashboard.html.twig', [
            'stories' => $stories,
            'enigmes' => $enigmes
        ]);
    }

    #[Route('/send', name: 'send_notification', methods: ['POST'])]
    public function sendNotification(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['message']) || empty($data['message'])) {
            return new JsonResponse(['error' => 'Message is required'], 400);
        }

        $this->notificationService->sendNotification($data['message']);

        return new JsonResponse(['success' => 'Notification sent successfully']);
    }
}
