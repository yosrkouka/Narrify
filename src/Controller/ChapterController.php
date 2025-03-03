<?php

namespace App\Controller;

use App\Entity\Chapter;use App\Entity\Story;
use App\Form\ChapterType;
use App\Repository\ChapterRepository;use App\Repository\StoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Enigme;
use App\Repository\EnigmeRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/chapter')]
final class ChapterController extends AbstractController
{
    #[Route(name: 'app_chapter_index', methods: ['GET'])]
    public function index(ChapterRepository $chapterRepository): Response
    {
        return $this->render('chapter/index.html.twig', [
            'chapters' => $chapterRepository->findAll(),
        ]);
    }

    #[Route('/new/{id}', name: 'app_chapter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, int $id): Response
{
    $chapter = new Chapter();
    // Manually set the story entity
      $story = $entityManager->getRepository(Story::class)->find($id);
      $chapter->setStory($story);

    $form = $this->createForm(ChapterType::class, $chapter);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Get the content from the form
        $content = $chapter->getContent();

        // Define the path where to save the text file
        $fileName = 'chapter_' . uniqid() . '.txt';
        $filePath = $this->getParameter('kernel.project_dir') . '/public/uploads/' . $fileName;

        // Save the content as a text file
        file_put_contents($filePath, $content);

        // Set the file path in the Chapter entity (store the path in the 'content' column)
        $rawContent = $form->get('content')->getData();
        $allowedTags = '<p><br><strong><em><u><a><h1><h2><h3>'; // Allow these tags
        $cleanedContent = strip_tags($rawContent, $allowedTags); // Clean the content

        // Set the cleaned content
        $chapter->setContent($cleanedContent);

        // Persist the Chapter entity
        $entityManager->persist($chapter);
        $entityManager->flush();

        return $this->redirectToRoute('app_story_show', ['id' => $id], Response::HTTP_SEE_OTHER);
    }
    return $this->render('chapter/new.html.twig', [
        'chapter' => $chapter,
        'form' => $form,
        'idStory'=>$id

    ]);

}

    #[Route('/{id}', name: 'app_chapter_show', methods: ['GET'])]
    public function show(Chapter $chapter, ChapterRepository $chapterRepository, StoryRepository $storyRepository): Response
    {
        $lastChapter = $chapterRepository->findOneBy(
            ['story' => $chapter->getStory()],  
            ['tag' => 'DESC'] 
        );
        
        // Ensure to load the 'choices' properly with the 'leftJoin'
        $chapter = $chapterRepository->createQueryBuilder('c')
            ->leftJoin('c.choices', 'choice')
            ->addSelect('choice')
            ->where('c.id = :id')
            ->setParameter('id', $chapter->getId())
            ->getQuery()
            ->getOneOrNullResult();
        $story=$chapter->getStory();
        if (!$chapter) {
            throw $this->createNotFoundException('Chapter not found');
        }

        return $this->render('chapter/show.html.twig', [
            'chapter' => $chapter,
            'story' => $story,
            'lastChapter' =>$lastChapter
        ]);
    }

    #[Route('/{id}/edit', name: 'app_chapter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Chapter $chapter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ChapterType::class, $chapter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_chapter_show', ['id' => $chapter->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('chapter/edit.html.twig', [
            'chapter' => $chapter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_chapter_delete', methods: ['POST'])]
    public function delete(Request $request, Chapter $chapter, EntityManagerInterface $entityManager): Response
    {
        // Correctly handle CSRF token validation
        if ($this->isCsrfTokenValid('delete' . $chapter->getId(), $request->request->get('_token'))) {
            $entityManager->remove($chapter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_chapter_index', [], Response::HTTP_SEE_OTHER);
    }
    #[Route('/chapter/{id}/download', name: 'app_chapter_download', methods: ['GET'])]
public function download(Chapter $chapter): Response
{
    $content = $chapter->getContent();
    $filename = 'chapter_' . $chapter->getId() . '.txt';

    return new Response(
        $content,
        200,
        [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]
    );
}
#[Route('/{id}/view-content', name: 'app_chapter_view_content', methods: ['GET'])]
public function viewContent(Chapter $chapter): Response
{
    
    // Read the content from the stored file path
    $filePath = $chapter->getContent(); // Assuming this is the file path

    if (!file_exists($filePath)) {
        throw $this->createNotFoundException('File not found');
    }

    $content = file_get_contents($filePath);

    return $this->render('chapter/view_content.html.twig', [
        'content' => nl2br(htmlspecialchars($content)), // Preserve formatting
    ]);
}
private $entityManager;

    // Injection de EntityManagerInterface dans le constructeur
    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

 
}
