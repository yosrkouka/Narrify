<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReplyAdminContollerController extends AbstractController{
    #[Route('/reply/admin/contoller', name: 'app_reply_admin_contoller')]
    public function index(): Response
    {
        return $this->render('reply_admin_contoller/index.html.twig', [
            'controller_name' => 'ReplyAdminContollerController',
        ]);
    }
}
