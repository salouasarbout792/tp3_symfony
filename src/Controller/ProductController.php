<?php

namespace App\Controller;
use App\Form\CartType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/', name: 'app_product')]
public function index(): Response
{
    $form = $this->createForm(CartType::class);

    return $this->render('product/index.html.twig', [
        'cartForm' => $form->createView(),
    ]);
}
}


