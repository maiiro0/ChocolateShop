<?php

namespace App\Tests\Entity;

use App\DataFixtures\AppFixtures;
use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Enum\ChocolateEnum;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use PHPUnit\Framework\Attributes\WithEnvironmentVariable;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

// Les tests utilisent une base SQLite en mémoire, indépendante de la base locale.
#[WithEnvironmentVariable('DATABASE_URL', 'sqlite:///:memory:')]
final class ProductTest extends WebTestCase
{
    public function testProductCanBeReadImmediatelyAfterCreation(): void
    {
        $product = new Product('Tablette', 4.50, '70 % de cacao', ChocolateEnum::NOIR, 'France', false);

        self::assertSame('Tablette', $product->getName());
        self::assertSame(4.50, $product->getPrice());
        self::assertSame('70 % de cacao', $product->getNote());
        self::assertSame(ChocolateEnum::NOIR, $product->getFamily());
        self::assertSame('France', $product->getCountry());
        self::assertFalse($product->isBestSeller());
        self::assertNull($product->getId());
    }

    public function testHomePageDisplaysTheProductCarouselAndTestimonials(): void
    {
        $client = $this->createCatalogClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-product-carousel]');
        self::assertSelectorTextContains(
            'section[aria-labelledby="best-sellers-title"]',
            'Tablette Noir Intense',
        );
        self::assertCount(
            12,
            $client->getCrawler()->filter('[data-product-carousel] [data-carousel-slide]'),
        );
        self::assertSelectorTextContains(
            '[data-product-carousel] [data-carousel-slide]:last-child',
            'Assortiment de fête',
        );
        self::assertCount(
            3,
            $client->getCrawler()->filter('[aria-labelledby="testimonials-title"] figure'),
        );
    }

    public function testProductPageDisplaysTheFullCatalogue(): void
    {
        $client = $this->createCatalogClient();
        $client->request('GET', '/product');

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(12, '#product-list article');
        self::assertSelectorTextContains('#product-list [data-carousel-slide]:first-child article', 'Tablette Noir Intense');
        self::assertSelectorTextContains('#product-list [data-carousel-slide]:last-child article', 'Assortiment de fête');
    }

    public function testCatalogueFiltersUseThePriceStoredInTheDatabase(): void
    {
        $client = $this->createCatalogClient();
        $manager = static::getContainer()->get(EntityManagerInterface::class);
        $product = $manager->getRepository(Product::class)->findOneBy(['name' => 'Tablette Noir Intense']);
        self::assertNotNull($product);

        // Le nouveau prix doit faire apparaître ce produit sous le plafond de 4,50 €.
        $product->setPrice(4.25);
        $manager->flush();

        $client->request('GET', '/product?price=4.50&category=Tablettes&brand=Maison%20Cacao');

        self::assertResponseIsSuccessful();
        self::assertSelectorCount(1, '#product-list article');
        self::assertSelectorTextContains('#product-list article', 'Tablette Noir Intense');
        self::assertSelectorTextContains('#product-list article', '4.25 €');
    }

    private function createCatalogClient(): KernelBrowser
    {
        $client = static::createClient();
        $manager = static::getContainer()->get(EntityManagerInterface::class);

        // Prépare les tables du catalogue et les remplit avec les fixtures du projet.
        $manager->getConfiguration()->setUseSchemaEditorApi(true);
        (new SchemaTool($manager))->createSchema([
            $manager->getClassMetadata(Brand::class),
            $manager->getClassMetadata(Category::class),
            $manager->getClassMetadata(Product::class),
        ]);
        (new AppFixtures())->load($manager);

        return $client;
    }
}
