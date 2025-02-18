<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\StoryRepository;
use App\Entity\Story;  // <-- Add this line
use Doctrine\ORM\EntityManagerInterface; 
final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(StoryRepository $storyRepository): Response
    {
        $stories = $storyRepository->findLatestStories(3);
        $latestStories = $storyRepository->findLatestStories(6);
        $topViewedStories = $storyRepository->findLatestStories(5);

        return $this->render('index.html.twig', [
            'stories' => $stories,
            'latest_stories' => $latestStories,
            'top_viewed_stories' => $topViewedStories,
        ]);
        
    
      
    }
    #[Route('/back', name: 'app_back')]
    public function back(): Response
    {
        return $this->render('base2.html.twig', [
            'controller_name' => 'backController',
        ]);
    }
}