<?php
namespace App\Controller;

use App\Entity\User;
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
    
        // Get the total number of users for pagination
        $totalUsers = count($userRepository->findAll());
    
        // Calculate the total number of pages
        $totalPages = ceil($totalUsers / $limit);
    
        // Check if this is an AJAX request
        if ($request->isXmlHttpRequest()) {
            return $this->render('user_admin/index.html.twig', [
                'users' => $users,
                'currentPage' => $page,
                'totalPages' => $totalPages,
                'searchQuery' => $searchQuery, // Return the search query too
            ]);
        }
    
        // If not AJAX, return the full page
        return $this->render('user_admin/index.html.twig', [
            'users' => $userRepository->findAll(),
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'searchQuery' => $searchQuery, // Return the search query for the initial load
        ]);
    }

     

    #[Route('/new', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Your logic for creating a new user
        return $this->redirectToRoute('app_admin_user_index');
    }

    #[Route('/download/pdf', name: 'app_admin_user_download_pdf', methods: ['GET'])]
    public function downloadPdf(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        $html = $this->renderView('user_admin/pdf.html.twig', ['users' => $users]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('users.pdf', ['Attachment' => true]);
    }

    #[Route('/download/pdf/{id}', name: 'app_admin_user_download_pdf', methods: ['GET'])]
    public function downloadUserPdf(User $user): Response
    {
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $dompdf = new Dompdf($options);

        $html = $this->renderView('user_admin/user_pdf.html.twig', ['user' => $user]);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream('user_' . $user->getId() . '.pdf', ['Attachment' => true]);
    }

    #[Route('/test', name: 'app_test', methods: ['GET'])]
    public function test(): Response
    {
        return new Response('Test successful!');
    }

    #[Route('/pdf/{id}', name: 'app_user_pdf', methods: ['GET'])]
    public function generatePdf(User $user): Response
    {
        $pdfOptions = new Options();
        $pdfOptions->set('defaultFont', 'Arial');
        $pdfOptions->setIsRemoteEnabled(true);
        
        $dompdf = new Dompdf($pdfOptions);
        $html = $this->renderView('user_admin/user_pdf.html.twig', ['user' => $user]);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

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
