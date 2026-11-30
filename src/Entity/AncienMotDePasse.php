<?php

namespace App\Entity;

use App\Repository\AncienMotDePasseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AncienMotDePasseRepository::class)]
class AncienMotDePasse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $hash = null;

    #[ORM\Column]
    private ?\DateTime $dateChangement = null;

    #[ORM\ManyToOne(inversedBy: 'ancienMotDePasses')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHash(): ?string
    {
        return $this->hash;
    }

    public function setHash(string $hash): static
    {
        $this->hash = $hash;

        return $this;
    }

    public function getDateChangement(): ?\DateTime
    {
        return $this->dateChangement;
    }

    public function setDateChangement(\DateTime $dateChangement): static
    {
        $this->dateChangement = $dateChangement;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }
}
