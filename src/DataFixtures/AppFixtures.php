<?php

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Enum\ChocolateEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    // Produits de démonstration, dans l’ordre où ils apparaissent dans le catalogue.
    private const array PRODUCTS = [
        ['Tablette Noir Intense', 5.50, 'Maison Cacao', 'Tablettes', 'TabletteNoir.svg', ChocolateEnum::NOIR],
        ['Pralinés de Montagne', 12.90, 'Chocolaterie des Alpes', 'Bonbons', 'CoffretPralines.svg', ChocolateEnum::LAIT],
        ['Coffret Découverte', 24.00, 'Douceur de Paris', 'Coffrets', 'CoffretPralines.svg', ChocolateEnum::NOIR],
        ['Tablette au Lait', 4.80, 'Maison Cacao', 'Tablettes', 'TabletteNoir.svg', ChocolateEnum::LAIT],
        ['Ganaches Assorties', 16.50, 'Douceur de Paris', 'Bonbons', 'TruffesCacao.svg', ChocolateEnum::NOIR],
        ['Coffret des Alpes', 29.90, 'Chocolaterie des Alpes', 'Coffrets', 'CoffretPralines.svg', ChocolateEnum::LAIT],
        ['Éclats de noisette', 6.20, 'Maison Cacao', 'Tablettes', 'EclatsNoisette.svg', ChocolateEnum::LAIT],
        ['Truffes au cacao', 14.90, 'Douceur de Paris', 'Bonbons', 'TruffesCacao.svg', ChocolateEnum::NOIR],
        ['Palets noirs', 9.50, 'Chocolaterie des Alpes', 'Bonbons', 'TabletteNoir.svg', ChocolateEnum::NOIR],
        ['Coffret Pralinés maison', 22.50, 'Maison Cacao', 'Coffrets', 'CoffretPralines.svg', ChocolateEnum::LAIT],
        ['Tablette Origine Pérou', 7.00, 'Douceur de Paris', 'Tablettes', 'EclatsNoisette.svg', ChocolateEnum::NOIR],
        ['Assortiment de fête', 32.00, 'Chocolaterie des Alpes', 'Coffrets', 'TruffesCacao.svg', ChocolateEnum::NOIR],
    ];

    public function load(ObjectManager $manager): void
    {
        $brands = [];
        $categories = [];

        foreach (self::PRODUCTS as [$name, $price, $brandName, $categoryName, $image, $family]) {
            // Les produits d’une même marque ou catégorie partagent la même entité.
            $brand = $brands[$brandName] ??= (new Brand())->setName($brandName);
            $category = $categories[$categoryName] ??= (new Category())->setName($categoryName);
            $manager->persist($brand);
            $manager->persist($category);

            // Le dernier argument sélectionne les 12 produits de démo pour le carrousel d’accueil.
            $product = (new Product($name, $price, 'Produit de démonstration', $family, 'Non renseigné', true))
                ->setBrand($brand)
                ->setCategory($category)
                ->setImage($image);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
