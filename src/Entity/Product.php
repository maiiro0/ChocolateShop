<?php

namespace App\Entity;

use App\Enum\ChocolateEnum;
use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Brand $brand = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    // Nom du fichier dans assets/images/produits/.
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    public function __construct(
        #[ORM\Column(length: 255)]
        private string $name,
        #[ORM\Column]
        private float $price,
        #[ORM\Column(length: 1000)]
        private string $note,
        #[ORM\Column(enumType: ChocolateEnum::class)]
        private ChocolateEnum $family,
        #[ORM\Column(length: 255)]
        private string $country,
        #[ORM\Column]
        private bool $best_seller,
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    public function setNote(string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getFamily(): ChocolateEnum
    {
        return $this->family;
    }

    public function setFamily(ChocolateEnum $family): static
    {
        $this->family = $family;

        return $this;
    }

    public function getcountry(): string
    {
        return $this->country;
    }

    public function setCountry(string $country): static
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
