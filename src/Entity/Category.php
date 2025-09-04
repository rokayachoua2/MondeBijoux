<?php
namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type:"integer")]
    private ?int $id = null;

    #[ORM\Column(type:"string", length:255)]
    private ?string $name = null;

    #[ORM\Column(type:"text", nullable:true)]
    private ?string $description = null;

    #[ORM\Column(type:"boolean")]
    private ?bool $status = true;

    #[ORM\Column(name:"created_at", type:"datetime")]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(name:"modified_at", type:"datetime", nullable:true)]
    private ?\DateTimeInterface $modifiedAt = null;

    #[ORM\Column(length:255, nullable:true)]
    private ?string $createdBy = null;

    #[ORM\Column(length:255, nullable:true)]
    private ?string $modifiedBy = null;

    #[ORM\Column(name:"deleted_at", type:"datetime", nullable:true)]
    private ?\DateTimeInterface $deletedAt = null;

    #[ORM\OneToMany(mappedBy:"category", targetEntity:Product::class, cascade:["persist"])]
    private Collection $products;

    public function __construct()
    {
        $this->createdAt = new \DateTime();
        $this->products = new ArrayCollection();
    }

    // --- Getters & Setters
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }
    public function isStatus(): ?bool { return $this->status; }
    public function setStatus(bool $status): self { $this->status = $status; return $this; }
    public function getCreatedAt(): ?\DateTimeInterface { return $this->createdAt; }
    public function setCreatedAt(\DateTimeInterface $createdAt): self { $this->createdAt = $createdAt; return $this; }
    public function getModifiedAt(): ?\DateTimeInterface { return $this->modifiedAt; }
    public function setModifiedAt(?\DateTimeInterface $modifiedAt): self { $this->modifiedAt = $modifiedAt; return $this; }
    public function getCreatedBy(): ?string { return $this->createdBy; }
    public function setCreatedBy(?string $createdBy): self { $this->createdBy = $createdBy; return $this; }
    public function getModifiedBy(): ?string { return $this->modifiedBy; }
    public function setModifiedBy(?string $modifiedBy): self { $this->modifiedBy = $modifiedBy; return $this; }
    public function getDeletedAt(): ?\DateTimeInterface { return $this->deletedAt; }
    public function setDeletedAt(?\DateTimeInterface $deletedAt): self { $this->deletedAt = $deletedAt; return $this; }
    public function isDeleted(): bool { return $this->deletedAt !== null; }

    public function getProducts(): Collection { return $this->products; }
    public function addProduct(Product $product): self { 
        if (!$this->products->contains($product)) {
            $this->products->add($product);
            $product->setCategory($this);
        }
        return $this;
    }
    public function removeProduct(Product $product): self {
        if ($this->products->removeElement($product)) {
            if ($product->getCategory() === $this) $product->setCategory(null);
        }
        return $this;
    }
}
