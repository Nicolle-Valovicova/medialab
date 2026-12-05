<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\ItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Attribute\CurrentUser;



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
    public function profile(#[CurrentUser] User $user, ItemRepository $itemRepository): Response
    {
        $userName = $user->getUserIdentifier();
        $words = explode(" ", $userName);
        $acronym = "";

        foreach ($words as $w) {
            $acronym .= mb_substr($w, 0, 1);
        }

        $items = $itemRepository->findAll();


        return $this->render('home/profile.html.twig', [
            'controller_name' => 'HomeController',
            'characters' => $acronym,
            'items' => $items,
        ]);
    }
}
