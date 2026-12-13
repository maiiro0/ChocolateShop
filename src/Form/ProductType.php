<?php

namespace App\Form;

use App\Entity\Brand;
use App\Entity\Category;
use App\Entity\Product;
use App\Enum\ChocolateEnum;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom',
                'attr' => ['maxlength' => 255],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Contenu',
                'attr' => ['maxlength' => 1000, 'rows' => 4],
            ])
            ->add('price', NumberType::class, [
                'label' => 'Prix (€)',
                'html5' => true,
                'scale' => 2,
                'attr' => ['step' => '0.01'],
                'invalid_message' => 'Saisis un prix valide.',
            ])
            ->add('rating', IntegerType::class, [
                'label' => 'Note',
                'required' => true,
                'invalid_message' => 'La note doit être un nombre entier.',
            ])
            ->add('family', EnumType::class, [
                'label' => 'Famille',
                'class' => ChocolateEnum::class,
                'placeholder' => 'Choisir une famille',
                'invalid_message' => 'Choisis une famille valide.',
            ])
            ->add('brand', EntityType::class, [
                'label' => 'Marque',
                'class' => Brand::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir une marque',
                'invalid_message' => 'Choisis une marque existante.',
            ])
            ->add('category', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir une catégorie',
                'invalid_message' => 'Choisis une catégorie existante.',
            ])
            ->add('country', CountryType::class, [
                'label' => 'Pays',
                'choice_translation_locale' => 'fr',
                'placeholder' => 'Choisir un pays',
                'invalid_message' => 'Choisis un pays valide.',
            ])
            ->add('bestSeller', CheckboxType::class, [
                'label' => 'Best Seller',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Product::class]);
    }
}
