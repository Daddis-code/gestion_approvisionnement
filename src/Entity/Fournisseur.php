<?php
// src/Entity/Fournisseur.php
#[ORM\Entity]
class Fournisseur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private string $nom;

    #[ORM\OneToMany(mappedBy: 'fournisseur', targetEntity: Approvisionnement::class)]
    private Collection $approvisionnements;
}
