<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_redirect')]
    public function redirectUrl(): Response
    {
        if ($this->isGranted('ROLE_BEHEERDER')) {
           return $this->redirectToRoute('app_home');
        } else {
            return $this->redirectToRoute('app_profile');
        }
    }

    #[IsGranted('ROLE_BEHEERDER', message: 'You are not allowed to access the admin dashboard.')]
    #[Route('/home/admin', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[IsGranted('ROLE_STUDENT')]
    #[Route('/home/student', name: 'app_profile')]
    public function profile(): Response
    {
        return $this->render('home/profile.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
}
