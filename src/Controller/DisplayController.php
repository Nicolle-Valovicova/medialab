<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ItemRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DisplayController extends AbstractController
{
    #[Route('/display/{category}', name: 'app_display')]
    public function index(string $category, ItemRepository $itemRepository, CategoryRepository $categoryRepository): Response
    {
        $searchCategory = $categoryRepository->findOneBy(
            ['name' => $category]
        );
        $items = $itemRepository->findBy(
            ['category' => $searchCategory]
        );
        $categories = $categoryRepository->findAll();
        
        
        return $this->render('display/index.html.twig', [
            'items' => $items,
            'categories' => $categories,
        ]);
    }
}
