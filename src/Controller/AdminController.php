<?php

namespace App\Controller;

use App\Entity\Brand;
use App\Entity\Product;
use App\Entity\Slider;
use App\Entity\Category;
use App\Form\BrandType;
use App\Form\CategoryType;
use App\Form\ProductType;
use App\Form\SliderType;
use App\Repository\BrandRepository;
use App\Repository\CategoryRepository;
use App\Repository\ContactRepository;
use App\Repository\ProductRepository;
use App\Repository\SliderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin_')]
final class AdminController extends AbstractController
{
    #[Route('', name: 'home', methods: ['GET'])]
    public function home(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    #[Route('/categories', name: 'categories', methods: ['GET'])]
    public function categories(CategoryRepository $repository): Response
    {
        return $this->render('admin/categories.html.twig', [
            'categories' => $repository->findAll(),
        ]);
    }

    #[Route('/categories/add', name: 'category_add', methods: ['GET', 'POST'])]
    public function addCategory(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->categoryForm($request, new Category(), $entityManager);
    }

    #[Route('/categories/{id}/edit', name: 'category_edit', methods: ['GET', 'POST'])]
    public function editCategory(
        Request $request,
        Category $category,
        EntityManagerInterface $entityManager
    ): Response {
        return $this->categoryForm($request, $category, $entityManager);
    }

    private function categoryForm(
        Request $request,
        Category $category,
        EntityManagerInterface $entityManager
    ): Response {
        $isNew = null === $category->getId();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $entityManager->persist($category);
            }
            $entityManager->flush();

            return $this->redirectToRoute('admin_categories');
        }

        return $this->render('admin/category_form.html.twig', [
            'form' => $form,
            'title' => $isNew ? 'Ajouter une catégorie' : 'Modifier une catégorie',
        ]);
    }

    #[Route('/categories/{id}/delete', name: 'category_delete', methods: ['POST'])]
    public function deleteCategory(
        Request $request,
        Category $category,
        CategoryRepository $categoryRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_category_'.$category->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton de suppression invalide.');
        }

        if ($categoryRepository->hasProducts($category)) {
            $this->addFlash('error', 'Cette catégorie ne peut pas être supprimée car elle contient des produits.');

            return $this->redirectToRoute('admin_categories');
        }

        $entityManager->remove($category);
        $entityManager->flush();
        $this->addFlash('success', 'La catégorie a été supprimée.');

        return $this->redirectToRoute('admin_categories');
    }

    #[Route('/brands', name: 'brands', methods: ['GET'])]
    public function brands(BrandRepository $repository): Response
    {
        return $this->render('admin/brands.html.twig', [
            'brands' => $repository->findAll(),
        ]);
    }

    #[Route('/brands/add', name: 'brand_add', methods: ['GET', 'POST'])]
    public function addBrand(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->brandForm($request, (new Brand())->setName(''), $entityManager);
    }

    #[Route('/brands/{id}/edit', name: 'brand_edit', methods: ['GET', 'POST'])]
    public function editBrand(
        Request $request,
        Brand $brand,
        EntityManagerInterface $entityManager
    ): Response {
        return $this->brandForm($request, $brand, $entityManager);
    }

    private function brandForm(
        Request $request,
        Brand $brand,
        EntityManagerInterface $entityManager
    ): Response {
        $isNew = null === $brand->getId();
        $form = $this->createForm(BrandType::class, $brand);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $entityManager->persist($brand);
            }
            $entityManager->flush();

            return $this->redirectToRoute('admin_brands');
        }

        return $this->render('admin/brand_form.html.twig', [
            'form' => $form,
            'title' => $isNew ? 'Ajouter une marque' : 'Modifier une marque',
        ]);
    }

    #[Route('/brands/{id}/delete', name: 'brand_delete', methods: ['POST'])]
    public function deleteBrand(
        Request $request,
        Brand $brand,
        BrandRepository $brandRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'delete_brand_'.$brand->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton de suppression invalide.');
        }

        if ($brandRepository->hasProducts($brand)) {
            $this->addFlash('error', 'Cette marque ne peut pas être supprimée car elle contient des produits.');

            return $this->redirectToRoute('admin_brands');
        }

        $entityManager->remove($brand);
        $entityManager->flush();
        $this->addFlash('success', 'La marque a été supprimée.');

        return $this->redirectToRoute('admin_brands');
    }

    #[Route('/products', name: 'products', methods: ['GET'])]
    public function products(ProductRepository $repository): Response
    {
        return $this->render('admin/products.html.twig', [
            'products' => $repository->findAll(),
        ]);
    }

    #[Route('/products/add', name: 'product_add', methods: ['GET', 'POST'])]
    public function addProduct(Request $request, EntityManagerInterface $entityManager): Response
    {
        return $this->productForm($request, new Product(), $entityManager);
    }

    #[Route('/products/{id}/edit', name: 'product_edit', methods: ['GET', 'POST'])]
    public function editProduct(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        return $this->productForm($request, $product, $entityManager);
    }

    private function productForm(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        $isNew = null === $product->getId();
        $form = $this->createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($isNew) {
                $entityManager->persist($product);
            }
            $entityManager->flush();

            return $this->redirectToRoute('admin_products');
        }

        return $this->render('admin/product_form.html.twig', [
            'form' => $form,
            'title' => $isNew ? 'Ajouter un produit' : 'Modifier un produit',
        ]);
    }

    #[Route('/products/{id}/delete', name: 'product_delete', methods: ['POST'])]
    public function deleteProduct(Request $request, Product $product, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('delete_product_'.$product->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton de suppression invalide.');
        }

        $entityManager->remove($product);
        $entityManager->flush();

        return $this->redirectToRoute('admin_products');
    }

    #[Route('/contacts', name: 'contacts', methods: ['GET'])]
    public function contacts(ContactRepository $repository): Response
    {
        return $this->render('admin/contacts.html.twig', [
            'contacts' => $repository->findAll(),
        ]);
    }

    #[Route('/sliders', name: 'sliders', methods: ['GET'])]
    public function sliders(SliderRepository $repository): Response
    {
        return $this->render('admin/sliders.html.twig', [
            'sliders' => $repository->findAll(),
        ]);
    }
    #[Route('sliders/add', name:'slider_add', methods: ['GET', 'POST'])]
    public function addSlider(Request $request, EntityManagerInterface $entityManager): Response {
        $slider = new Slider();

        $form = $this->createForm(SliderType::class, $slider);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($slider);
            $entityManager->flush();

            return $this->redirectToRoute('admin_sliders');
        }

        return $this->render('admin/slider_form.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('slider/{id}/edit', name:'slider_edit', methods: ['GET', 'POST'])]
    public function editSlider(Request $request, Slider $slider, EntityManagerInterface $entityManager): Response {
        $form = $this->createForm(SliderType::class, $slider);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('admin_sliders');
        }

        return $this->render('admin/slider_form.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/sliders/{id}/delete', name: 'slider_delete', methods: ['POST'])]
    public function deleteSlider(
        Request $request,
        Slider $slider,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete'.$slider->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($slider);
            $entityManager->flush();
        }

        return $this->redirectToRoute('admin_sliders');
    }



}
