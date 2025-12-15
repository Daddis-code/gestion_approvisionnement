<?php

// src/Entity/Approvisionnement.php
#[ORM\Entity]
class Approvisionnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private string $reference;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $date;

    #[ORM\Column(type: 'integer')]
    private int $montantTotal;

    #[ORM\Column(length: 20)]
    private string $statut; // Reçu | En attente

    #[ORM\ManyToOne(inversedBy: 'approvisionnements')]
    #[ORM\JoinColumn(nullable: false)]
    private Fournisseur $fournisseur;

    #[ORM\OneToMany(mappedBy: 'approvisionnement', targetEntity: LigneApprovisionnement::class, cascade: ['persist'])]
    private Collection $lignes;

    public function __construct()
    {
        $this->lignes = new ArrayCollection();
    }

    public function getNombreArticles(): int
    {
        return $this->lignes->count();
    }
}
