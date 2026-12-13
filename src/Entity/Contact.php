<?php

namespace App\Entity;

use App\Repository\ContactRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom est requis.')]
    #[Assert\Length(max: 255, maxMessage: 'Maximum 255 caractères.')]
    #[Assert\Regex('/^\p{L}+$/uD', message: 'Lettres uniquement.')]
    private ?string $lastName = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le prenom est requis.')]
    #[Assert\Length(max: 255, maxMessage: 'Maximum 255 caractères.')]
    #[Assert\Regex('/^\p{L}+$/uD', message: 'Lettres uniquement.')]
    private ?string $firstName = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Adresse e-mail invalide.')]
    #[Assert\Length(max: 255, maxMessage: 'Maximum 255 caractères.')]
    #[Assert\AtLeastOneOf(
        constraints: [
            new Assert\NotBlank(),
            new Assert\Expression(
                'this.getPhone() !== null and this.getPhone() !== ""'
            ),
        ],
        message: 'Indiquez votre e-mail ou votre téléphone.',
        includeInternalMessages: false
    )]
    private ?string $email = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Assert\Regex('/^[0-9]{1,10}$/D', message: '1 à 10 chiffres attendus.')]
    private ?string $phone = null;

    #[ORM\Column(length: 2000)]
    #[Assert\NotBlank(message: 'Le message est requis.')]
    #[Assert\Length(max: 1000, maxMessage: 'Maximum 1 000 caractères.')]
    private ?string $message = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }
}
