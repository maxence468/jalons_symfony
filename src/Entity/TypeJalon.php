<?php

namespace App\Entity;

use App\Repository\TypeJalonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeJalonRepository::class)]
class TypeJalon
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $code = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    /**
     * @var Collection<int, Jalon>
     */
    #[ORM\OneToMany(targetEntity: Jalon::class, mappedBy: 'typeJalon')]
    private Collection $jalons;

    public function __construct()
    {
        $this->jalons = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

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

    /**
     * @return Collection<int, Jalon>
     */
    public function getJalons(): Collection
    {
        return $this->jalons;
    }

    public function addJalon(Jalon $jalon): static
    {
        if (!$this->jalons->contains($jalon)) {
            $this->jalons->add($jalon);
            $jalon->setTypeJalon($this);
        }

        return $this;
    }

    public function removeJalon(Jalon $jalon): static
    {
        if ($this->jalons->removeElement($jalon)) {
            // set the owning side to null (unless already changed)
            if ($jalon->getTypeJalon() === $this) {
                $jalon->setTypeJalon(null);
            }
        }

        return $this;
    }
}
