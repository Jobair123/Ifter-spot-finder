<?php

namespace App\Entity;

use App\Repository\SpotRepository;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Entity(repositoryClass: SpotRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Spot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?float $locationLat = null;

    #[ORM\Column]
    private ?float $locationLng = null;

    #[ORM\Column(length: 50)]
    private ?string $type = null;

    #[ORM\Column(nullable: true)]
    private ?int $availableMeals = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isVerified = false;


    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    public function getLocationLat(): ?float
    {
        return $this->locationLat;
    }
    public function setLocationLat(float $locationLat): self
    {        $this->locationLat = $locationLat;
        return $this;
    }
    public function getLocationLng(): ?float
    {        return $this->locationLng;
    }   
    public function setLocationLng(float $locationLng): self
    {
        $this->locationLng = $locationLng;
        return $this;
    }
    public function getType(): ?string
    {        return $this->type;
    }           
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
    public function getAvailableMeals(): ?int
    {        return $this->availableMeals;
    }
    public function setAvailableMeals(?int $availableMeals): self
    {     $this->availableMeals = $availableMeals;
        return $this;       
    }
    

    public function isIsVerified(): bool
    {
        return $this->isVerified;
    }
    public function setIsVerified(bool $isVerified): self
    {        $this->isVerified = $isVerified;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }   
    public function setUpdatedAt(\DateTimeImmutable $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    } 
    
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $user = null;

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;
        return $this;
    }

}