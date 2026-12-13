<?php

namespace App\Controller;

use App\Entity\Slider;
use App\Form\SliderType;
use App\Repository\CategoryRepository;
use App\Repository\BrandRepository;
use App\Repository\ContactRepository;
use App\Repository\ProductRepository;
use App\Repository\SliderRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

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

    #[Route('/brands', name: 'brands', methods: ['GET'])]
    public function brands(BrandRepository $repository): Response
    {
        return $this->render('admin/brands.html.twig', [
            'brands' => $repository->findAll(),
        ]);
    }

    #[Route('/products', name: 'products', methods: ['GET'])]
    public function products(ProductRepository $repository): Response
    {
        return $this->render('admin/products.html.twig', [
            'products' => $repository->findAll(),
        ]);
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
