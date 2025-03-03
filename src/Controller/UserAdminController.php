<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Dompdf\Dompdf;
use Dompdf\Options;

#[Route('/admin/user')]
final class UserAdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_user_index', methods: ['GET'])]
    public function index(Request $request, UserRepository $userRepository): Response
    {
        // Number of users per page
        $limit = 5;
    
        // Get current page from query parameters (default to 1 if not set)
        $page = max(1, (int) $request->query->get('page', 1));
    
        // Get the search query from the URL (if it exists)
        $searchQuery = $request->query->get('search', '');
    
        // Calculate the offset based on current page and limit
        $offset = ($page - 1) * $limit;
    
        // Build query for filtering and pagination
        $queryBuilder = $userRepository->createQueryBuilder('u')
            ->setMaxResults($limit)
            ->setFirstResult($offset);
    
        if ($searchQuery) {
            $queryBuilder->where('u.nom LIKE :search')
                ->orWhere('u.e_mail LIKE :search')
                ->orWhere('u.num_tel LIKE :search')
                ->setParameter('search', '%' . $searchQuery . '%');
        }
    
        // Fetch the users for the current page
        $users = $queryBuilder->getQuery()->getResult();
    
        // Get the total number of users after filtering
        $totalUsers = (clone $queryBuilder)->select('COUNT(u.id)')->getQuery()->getScalarResult();
        $totalUsersCount = $totalUsers[0][1] ?? 0; // Default to 0 if no results
    
        // Calculate the total number of pages
        $totalPages = ceil($totalUsersCount / $limit);
    
        // Log the search query and total users count
        error_log("Search Query: " . $searchQuery);
        error_log("Total Users Count: " . $totalUsersCount);
    
        // After calculating totalUsers and totalPages
        error_log("Total Users: " . $totalUsersCount);
        error_log("Total Pages: " . $totalPages);
        error_log("Current Page: " . $page);
    
        // Check if this is an AJAX request
        if ($request->isXmlHttpRequest()) {
            return $this->render('user_admin/index.html.twig', [
                'users' => $users,
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'searchQuery' => $searchQuery,
            ]);
        }
    
        // If not AJAX, return the full page
        return $this->render('user_admin/index.html.twig', [
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'searchQuery' => $searchQuery,
        ]);
    }

    #[Route('/new', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_admin_user_index');
        }

        return $this->render('user_admin/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_admin_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('user_admin/show.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_admin_user_index');
        }

        return $this->render('user_admin/edit.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $user->getId(), $request->request->get('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_admin_user_index');
    }

    #[Route('/download/pdf', name: 'app_admin_user_download_pdf', methods: ['GET'])]
    public function downloadPdf(UserRepository $userRepository): Response
    {
        // Fetch all users
        $users = $userRepository->findAll();

        // Initialize Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        // Generate HTML content
        $html = $this->renderView('user_admin/pdf.html.twig', [
            'users' => $users,
        ]);

        // Load HTML to Dompdf
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the PDF
        $dompdf->render();

        // Output the generated PDF to Browser
        return $dompdf->stream('users.pdf', [
            'Attachment' => true,
        ]);
    }

    #[Route('/download/pdf/{id}', name: 'app_admin_user_download_pdf', methods: ['GET'])]
    public function downloadUserPdf(User $user): Response
    {
        // Initialize Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        // Generate HTML content for the specific user
        $html = $this->renderView('user_admin/user_pdf.html.twig', [
            'user' => $user,
        ]);

        // Load HTML to Dompdf
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the PDF
        $dompdf->render();

        // Output the generated PDF to Browser
        return $dompdf->stream('user_' . $user->getId() . '.pdf', [
            'Attachment' => true,
        ]);
    }

    #[Route('/test', name: 'app_test', methods: ['GET'])]
    public function test(): Response
    {
        return new Response('Test successful!');
    }

    #[Route('/pdf/{id}', name: 'app_user_pdf', methods: ['GET'])]
    public function generatePdf(User $user): Response
    {
        // Configure Dompdf according to your needs
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->setIsRemoteEnabled(true);
        
        // Instantiate Dompdf with our options
        $dompdf = new Dompdf($pdfOptions);
        
        // Retrieve the HTML generated in our twig file
        $html = $this->renderView('user_admin/user_pdf.html.twig', [
            'user' => $user
        ]);
        
        // Load HTML to Dompdf
        $dompdf->loadHtml($html);
        
        // (Optional) Setup the paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF to Browser (inline view)
        return new Response(
            $dompdf->output(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="user_' . $user->getId() . '.pdf"'
            ]
        );
    }
}
