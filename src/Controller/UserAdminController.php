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
            'users' => $users,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'searchQuery' => $searchQuery, // Return the search query for the initial load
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
}
