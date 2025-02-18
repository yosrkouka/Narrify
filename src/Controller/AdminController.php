<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\StoryRepository;

#[Route('/admin', name: 'admin_')]
final class AdminController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(StoryRepository $storyRepository): Response
    {
        $stories = $storyRepository->findAll(); // Récupération des histoires si besoin

        return $this->render('admin/dashboard.html.twig', [
            'stories' => $stories, // Passer les histoires à Twig
        ]);
    }
}

