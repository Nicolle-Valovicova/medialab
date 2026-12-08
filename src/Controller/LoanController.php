<?php

namespace App\Controller;

use App\Entity\Item;
use App\Entity\Loan;
use App\Entity\User;
use App\Form\LoanType;
use App\Form\RetourType;
use App\Repository\ItemRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;


final class LoanController extends AbstractController
{
    #[Route('/home/admin/loan/{id}', name: 'app_loan')]
    public function index(Request $request, EntityManagerInterface $entityManager, int $id): Response
    {
        $loan = new Loan();
        $loan->setItem($entityManager->find(Item::class, $id));
        $form = $this->createForm(LoanType:: class, $loan);
        $form->handleRequest($request);
        $user= $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            $form->getData();
            $loan->setUser($user);
            $entityManager->persist($loan);
            $entityManager->flush();

            return $this->redirectToRoute('app_home');
        }


        return $this->render('loan/index.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/home/admin/retour/{id}', name: 'app_retour')]
    public function retour(Request $request, EntityManagerInterface $entityManager, ItemRepository $itemRepository, int $id): Response
    {
        $lendedItem= $itemRepository->find($id);
        $loan = $entityManager->getRepository(Loan::class)->findActiveLoanByItem($lendedItem);
        
        $form = $this->createForm(RetourType:: class, $loan);
        $form->handleRequest($request);
        $user= $this->getUser();

        if ($form->isSubmitted() && $form->isValid()) {
            $form->getData();
            // $loan->setUser($user);
            $entityManager->persist($loan);
            $entityManager->flush();

            return $this->redirectToRoute('app_home');
        }


        return $this->render('loan/retour.html.twig', [
            'form' => $form,
            'lendedItem' => $lendedItem,
            
        ]);
    }
}
