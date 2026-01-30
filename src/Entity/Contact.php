<?php

namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;



    #[ORM\Column(length: 255)]
    #[Assert\NotNull(
        message: "Le champ Nom ne doit pas être vide"
    )]
    #[Assert\Length(
        min: 2,
        max: 255,
        minMessage: 'La longueur de votre nom doit être minimum de 2 caractères',
        maxMessage: 'La longueur de votre nom doit être maximum de 255 caractères',
    )]
    #[Assert\Regex(
        pattern: '/^[a-zA-ZÀ-ÿ\s\-\']+$/u',
        message: 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes'
    )]
    private ?string $nom = null;



    #[ORM\Column(length: 255)]
    #[Assert\NotNull(
        message: "Le champ email ne doit pas être vide"
    )]
    #[Assert\Unique]
    #[Assert\Regex(
        pattern: '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
        message: 'L\'adresse email "{{ value }}" n\'est pas valide'
    )]
    private ?string $email = null;



    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(
        min: 10,
        max: 20,
        minMessage: "Le numéro de téléphone est trop court.",
        maxMessage: "Le numéro de téléphone est trop long."
    )]
    #[Assert\Regex(
        pattern: '/^0[1-9](\d{2}){4}$/',
        message: 'Le numéro de téléphone doit être au format français (10 chiffres commençant par 0)'
    )]
    private ?string $telephone = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(
        min: 10,
        max: 20,
        minMessage: "Le numéro de téléphone est trop court.",
        maxMessage: "Le numéro de téléphone est trop long."
    )]
    private ?string $adresse = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }
}
