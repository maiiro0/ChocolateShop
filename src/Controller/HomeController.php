<?php

namespace App\Controller;

use App\Entity\Slider;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ProductRepository $productRepository): Response
    {
        $sliderOne = (new Slider())
            ->setMessage('À découvrir')
            ->setTitle('Nouveautés chocolatées')
            ->setContent('Une sélection de chocolats à savourer et à partager.')
            ->setButtonLink('/product')
            ->setButtonText('Découvrir la collection');

        $sliderTwo = (new Slider())
            ->setMessage('Nos incontournables')
            ->setTitle('Les meilleures douceurs')
            ->setContent('Découvrez les tablettes et bonbons préférés de nos clients.')
            ->setButtonLink('/product')
            ->setButtonText('Voir les best sellers');

        $sliderThree = (new Slider())
            ->setMessage('Offrez du plaisir')
            ->setTitle('Coffrets gourmands')
            ->setContent('Des assortiments raffinés pour toutes les occasions.')
            ->setButtonLink($this->generateUrl('app_products'))
            ->setButtonText('Voir le catalogue');

        return $this->render('home/index.html.twig', [
            // Le repository sélectionne en base les produits marqués pour le carrousel.
            'bestSellers' => $productRepository->findForCatalog(bestSellersOnly: true),
        ]);
    }
}
