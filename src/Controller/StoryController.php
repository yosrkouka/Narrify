<?php

namespace App\Controller;

use App\Entity\Chapter;
use App\Entity\Story;
use App\Entity\User;
use App\Entity\Rating;
use App\Form\RatingType;
use App\Form\StoryType;
use App\Repository\ChapterRepository;
use App\Repository\RatingRepository;
use App\Repository\StoryRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\JsonResponse;


#[Route('/story')]
final class StoryController extends AbstractController
{
    private $entityManager;

    // Inject EntityManagerInterface for database operations
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }
    #[Route(name: 'app_story_index', methods: ['GET'])]
    public function index(StoryRepository $storyRepository): Response
    {
        return $this->render('story/index.html.twig', [
            'stories' => $storyRepository->findAll(),
        ]);
        
    }

    #[Route('/new', name: 'app_story_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager,ValidatorInterface $validator, ChapterRepository $chapterRepository, SessionInterface $session): Response
    {
        $story = new Story();
        $form = $this->createForm(StoryType::class, $story);
        $form->handleRequest($request);
        $errors = $validator->validate($story);
        
        if (count($errors) > 0) {
            // Si des erreurs existent
            return $this->render('story/new.html.twig', [
                'form' => $form,
                'errors' => $errors,
            ]);
        }
        if ($form->isSubmitted() && $form->isValid()) {
            $userId = $session->get('user_id');
            $user = $entityManager->getRepository(User::class)->find($userId);
            
                $story->setPublishDate(new \DateTime());
            
            $entityManager->persist($story);
            $entityManager->flush();
            if ($user) {
                // Set the story creator (user who created it)
                $story->setCreator($user);
                $entityManager->persist($story);
                $entityManager->flush();

                return $this->redirectToRoute('story_list');
            }
            return $this->redirectToRoute('home', [], Response::HTTP_SEE_OTHER);
        }
     else {
        dump($form->getErrors(true, false));  // Log errors if form is not valid
    }

        return $this->render('story/new.html.twig', [
            'story' => $story,
            'form' => $form,
            
        ]);
    }


    

    #[Route('/{id}/edit', name: 'app_story_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Story $story, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StoryType::class, $story);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('story_list');
        }

        return $this->render('story/edit.html.twig', [
            'story' => $story,
            'form' => $form,
        ]);
    }
    
  
    #[Route('/stories', name: 'story_list', priority: 5)]
    public function list(EntityManagerInterface $entityManager, SessionInterface $session): Response
    {
        // Retrieve user ID from the session
        $userId = $session->get('user_id');
        dump($userId); // This will immediately stop execution and show the result in the browser

    
        if (!$userId) {
            throw new \Exception("User ID not found in session.");
        }
    
        // Fetch the User entity using the retrieved ID
        $user = $entityManager->getRepository(User::class)->find($userId);
    
        if (!$user) {
            throw new \Exception("User not found.");
        }
    
        // Fetch stories created by the logged-in user
        $stories = $entityManager->getRepository(Story::class)->findBy(['creator' => $user]);
    
        return $this->render('story/list.html.twig', [
            'stories' => $stories,
        ]);
    }

    #[Route('/rate-story/{id}/{score}', name: 'rate_story', methods: ['GET'])]
    public function rateStory(
        Story $story, 
        int $score,
        EntityManagerInterface $em, 
        RatingRepository $ratingRepository,
        EntityManagerInterface $entityManager, 
        SessionInterface $session
    ): JsonResponse {
        $userId = $session->get('user_id');
        $user = $entityManager->getRepository(User::class)->find($userId);
    
        if (!$user) {
            return new JsonResponse(['error' => 'User not found'], 401);
        }
    
        // Check if the user has already rated this story
        $existingRating = $ratingRepository->findOneBy([
            'user' => $user,
            'story' => $story
        ]);
    
        if ($existingRating) {
            return new JsonResponse(['message' => 'Already rated'], 200);
        }
    
        // Create a new rating
        $rating = new Rating();
        $rating->setUser($user);
        $rating->setStory($story);
        $rating->setScore($score);
    
        $em->persist($rating);
        $em->flush();
    
        return new JsonResponse(['message' => 'Rating submitted successfully'], 200);
    }
    
    #[Route('/{id}', name: 'app_story_delete', methods: ['POST'])]
    public function delete(Request $request, Story $story, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$story->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($story);
            $entityManager->flush();
        }

        return $this->redirectToRoute('story_list');
    }
    
    #[Route('/search-stories', name: 'search_stories', methods: ['GET'])]
    public function searchStories(Request $request, StoryRepository $storyRepository): JsonResponse
    {
        $query = $request->query->get('q', '');

        if (!$query) {
            return new JsonResponse([]);
        }

        $stories = $storyRepository->createQueryBuilder('s')
            ->where('s.title LIKE :query')
            ->orWhere('s.description LIKE :query')
            ->orWhere('s.genre LIKE :query')
            ->setParameter('query', '%' . $query . '%')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult();

        $response = array_map(function($story) {
            return [
                'id' => $story->getId(),
                'title' => $story->getTitle(),
                'coverPhoto' => $story->getCoverPhoto(),
                'genre' => $story->getGenre(),
            ];
        }, $stories);

        return new JsonResponse($response);
    }
    #[Route('/{id}/like', name: 'story_like', methods: ['POST'])]
public function likeStory(Story $story, EntityManagerInterface $em, Request $request, SessionInterface $session,UserRepository $userRepository): JsonResponse
{
    $userId = $session->get('user_id');
    $user = $userRepository->find($userId);
    
    if (!$user) {
        return new JsonResponse(['error' => 'User not logged in'], 403);
    }

    $session = $request->getSession();
    $likedStories = $session->get('liked_stories', []);
    $dislikedStories = $session->get('disliked_stories', []);

    if (in_array($story->getId(), $likedStories)) {
        // Undo like
        $story->setLikes($story->getLikes() - 1);
        $likedStories = array_diff($likedStories, [$story->getId()]);
    } else {
        // Remove dislike if exists
        if (in_array($story->getId(), $dislikedStories)) {
            $story->setDislikes($story->getDislikes() - 1);
            $dislikedStories = array_diff($dislikedStories, [$story->getId()]);
        }

        // Add like
        $story->setLikes($story->getLikes() + 1);
        $likedStories[] = $story->getId();
    }

    $session->set('liked_stories', $likedStories);
    $session->set('disliked_stories', $dislikedStories);
    $em->flush();

    return new JsonResponse([
        'likes' => $story->getLikes(),
        'dislikes' => $story->getDislikes(),
    ]);
}

#[Route('/{id}/dislike', name: 'story_dislike', methods: ['POST'])]
public function dislikeStory(Story $story, EntityManagerInterface $em, Request $request,SessionInterface $session,UserRepository $userRepository): JsonResponse
{
    $userId = $session->get('user_id');
    $user = $userRepository->find($userId);
    
    if (!$user) {
        return new JsonResponse(['error' => 'User not logged in'], 403);
    }

    $session = $request->getSession();
    $likedStories = $session->get('liked_stories', []);
    $dislikedStories = $session->get('disliked_stories', []);

    if (in_array($story->getId(), $dislikedStories)) {
        // Undo dislike
        $story->setDislikes($story->getDislikes() - 1);
        $dislikedStories = array_diff($dislikedStories, [$story->getId()]);
    } else {
        // Remove like if exists
        if (in_array($story->getId(), $likedStories)) {
            $story->setLikes($story->getLikes() - 1);
            $likedStories = array_diff($likedStories, [$story->getId()]);
        }

        // Add dislike
        $story->setDislikes($story->getDislikes() + 1);
        $dislikedStories[] = $story->getId();
    }

    $session->set('liked_stories', $likedStories);
    $session->set('disliked_stories', $dislikedStories);
    $em->flush();

    return new JsonResponse([
        'likes' => $story->getLikes(),
        'dislikes' => $story->getDislikes(),
    ]);
}


    #[Route('/{id}', name: 'app_story_show', methods: ['GET'])]
    public function show(
        Story $story, 
        ChapterRepository $chapterRepository, 
        RatingRepository $ratingRepository, 
        Request $request,
        SessionInterface $session,
        EntityManagerInterface $entityManager
    ): Response {
        // Get the first chapter based on the 'tag' column (ascending order)
        $firstChapter = $chapterRepository->findOneBy(
            ['story' => $story], 
            ['tag' => 'ASC']
        );
        $userId = $session->get('user_id');
        $user = $entityManager->getRepository(User::class)->find($userId);

        // Get all chapters for the story
        $chapters = $chapterRepository->findBy(['story' => $story]);

        // Calculate the average rating for the story
        $averageRating = $ratingRepository->getAverageRating($story);

        // Render the story view with the necessary data
        return $this->render('story/show.html.twig', [
            'story' => $story,
            'firstChapter' => $firstChapter,
            'chapters' => $chapters,
            'averageRating' => $averageRating
        ]);
    }

}
