<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class LoginController extends AbstractController
{
    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(Request $request, EntityManagerInterface $entityManager, SessionInterface $session): Response
    {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('e_mail');
            $password = $request->request->get('pwd');

            $user = $entityManager->getRepository(User::class)->findOneBy(['e_mail' => $email]);

            if ($user && $user->getMdp() === $password) {
                if ($user && $user->getMdp() === $password) {
                    $session->set('user_id', $user->getId()); // ✅ Store user ID instead of email
                    return $this->redirectToRoute('home');
                }
                 // Store session
                return $this->redirectToRoute('home');
            } else {
                return new Response("Invalid credentials");
            }
        }

        return $this->render('login/index.html.twig');
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(SessionInterface $session): Response
    {
        $session->clear();
        return $this->redirectToRoute('app_login');
    }
}

