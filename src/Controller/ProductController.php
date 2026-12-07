<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'app_products')]
    public function index(Request $request, ProductRepository $productRepository): Response
    {
        $prixMax = $request->query->getString('price');
        $categorie = $request->query->getString('category');
        $marque = $request->query->getString('brand');

        // La liste complète fournit les options des menus, même quand un filtre est actif.
        $tousLesProduits = $productRepository->findForCatalog();

        // Un champ vide devient null pour que le repository ignore ce filtre.
        $produitsFiltres = $productRepository->findForCatalog(
            maxPrice: $prixMax === '' ? null : (float) $prixMax,
            category: $categorie === '' ? null : $categorie,
            brand: $marque === '' ? null : $marque,
        );

        return $this->render('product/index.html.twig', [
            'products' => $produitsFiltres,
            'categories' => array_unique(array_column($tousLesProduits, 'category')),
            'brands' => array_unique(array_column($tousLesProduits, 'brand')),
            // Twig utilise ces valeurs pour garder les filtres sélectionnés après le rechargement.
            'prixMax' => $prixMax,
            'categorie' => $categorie,
            'marque' => $marque,
        ]);
    }

    #[Route('/product/{slug}', name: 'app_product')]
    public function show(Request $request, ProductRepository $productRepository): Response
    {
        $slug = $request->attributes->getString('slug');
        $product = $productRepository->findOneBy(['slug' => $slug]);
        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }
}
