<?php
namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private ?int $id = null;

    #[ORM\Column(type:"string", length:255)]
    #[Assert\NotBlank(message: "Le nom ne doit pas être vide.")]
    #[Assert\Length(min: 3, minMessage: "Le nom doit contenir au moins 3 caractères.")]
    private ?string $name = null;

    #[ORM\Column(type:"text", nullable:true)]
    private ?string $description = null;

    #[ORM\Column(type:"decimal", precision:10, scale:2)]
    #[Assert\NotBlank(message: "Le prix est obligatoire.")]
    #[Assert\Type(type: "float", message: "Le prix doit être un nombre.")]
    #[Assert\Positive(message: "Le prix doit être positif.")]
    private ?float $price = null;

    #[ORM\Column(type:"integer")]
    #[Assert\NotBlank(message: "La quantité est obligatoire.")]
    #[Assert\Type(type: "integer", message: "La quantité doit être un entier.")]
    private ?int $quantity = null;

    #[ORM\Column(type:"boolean")]
    #[Assert\Type(type: "bool", message: "Le statut doit être vrai ou faux.")]
    private ?bool $status = true;

    #[ORM\Column(name:"created_at", type:"datetime")]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(name:"modified_at", type:"datetime", nullable:true)]
    private ?\DateTimeInterface $modifiedAt = null;

    #[ORM\Column(name:"deleted_at", type:"datetime", nullable:true)]
    private ?\DateTimeInterface $deletedAt = null;

    #[ORM\ManyToOne(targetEntity:Category::class, inversedBy:"products")]
    #[ORM\JoinColumn(nullable:false, onDelete:"CASCADE")]
    #[Assert\NotNull(message: "La catégorie est obligatoire.")]
    private ?Category $category = null;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
    }

    
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }
    public function getPrice(): ?float { return $this->price; }
    public function setPrice(float $price): self { $this->price = $price; return $this; }
    public function getQuantity(): ?int { return $this->quantity; }
    public function setQuantity(int $quantity): self { $this->quantity = $quantity; return $this; }
    public function isStatus(): ?bool { return $this->status; }
    public function setStatus(bool $status): self { $this->status = $status; return $this; }
    public function getCreatedAt(): ?\DateTimeInterface { return $this->createdAt; }
    public function setCreatedAt(\DateTimeInterface $createdAt): self { $this->createdAt = $createdAt; return $this; }
    public function getModifiedAt(): ?\DateTimeInterface { return $this->modifiedAt; }
    public function setModifiedAt(?\DateTimeInterface $modifiedAt): self { $this->modifiedAt = $modifiedAt; return $this; }
    public function getDeletedAt(): ?\DateTimeInterface { return $this->deletedAt; }
    public function setDeletedAt(?\DateTimeInterface $deletedAt): self { $this->deletedAt = $deletedAt; return $this; }
    public function isDeleted(): bool { return $this->deletedAt !== null; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): self { $this->category = $category; return $this; }
}
