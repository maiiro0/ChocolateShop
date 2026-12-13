<?php

namespace App\Entity;

use App\Enum\ChocolateEnum;
use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[UniqueEntity(fields: ['name'], message: 'Un produit porte déjà ce nom.')]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisis une marque.')]
    private ?Brand $brand = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisis une catégorie.')]
    private ?Category $category = null;

    // Nom du fichier dans assets/images/produits/.
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    public function __construct(
        #[ORM\Column(length: 255, unique: true)]
        #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
        #[Assert\Length(max: 255, maxMessage: 'Le nom est limité à 255 caractères.')]
        private ?string $name = null,

        #[ORM\Column]
        #[Assert\NotNull(message: 'Le prix est obligatoire.')]
        private ?float $price = null,

        // La colonne historique "note" contient la description des produits.
        #[ORM\Column(name: 'note', length: 1000)]
        #[Assert\NotBlank(message: 'Le contenu est obligatoire.')]
        #[Assert\Length(max: 1000, maxMessage: 'Le contenu est limité à 1 000 caractères.')]
        private ?string $content = null,

        #[ORM\Column(enumType: ChocolateEnum::class)]
        #[Assert\NotNull(message: 'Choisis une famille.')]
        private ?ChocolateEnum $family = null,

        #[ORM\Column(length: 255)]
        #[Assert\NotBlank(message: 'Choisis un pays.')]
        #[Assert\Country(message: 'Choisis un pays valide.')]
        private ?string $country = null,

        #[ORM\Column]
        private bool $best_seller = false,

        // Les produits créés avant le formulaire peuvent encore être sans note.
        #[ORM\Column(nullable: true)]
        #[Assert\NotNull(message: 'La note est obligatoire.')]
        private ?int $rating = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id ?? null;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    // Compatibilité avec les appels qui utilisent encore le nom historique du contenu.
    public function getNote(): ?string
    {
        return $this->getContent();
    }

    public function setNote(?string $note): static
    {
        return $this->setContent($note);
    }

    public function setContent(?string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): static
    {
        $this->rating = $rating;

        return $this;
    }

    public function getFamily(): ?ChocolateEnum
    {
        return $this->family;
    }

    public function setFamily(?ChocolateEnum $family): static
    {
        $this->family = $family;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): static
    {
        $this->country = $country;

        return $this;
    }

    public function isBestSeller(): bool
    {
        return $this->best_seller;
    }

    public function setBestSeller(bool $best_seller): static
    {
        $this->best_seller = $best_seller;

        return $this;
    }

    public function getBrand(): ?Brand
    {
        return $this->brand;
    }

    public function setBrand(?Brand $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }
}
