<?php

namespace App\DTOs\Produit;

class UpdateProduitDTO
{
    public function __construct(
        public readonly ?string $nom = null,
        public readonly ?float $prix = null,
        public readonly ?int $quantite = null
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'nom' => $this->nom,
            'prix' => $this->prix,
            'quantite' => $this->quantite
        ], fn ($value) => $value !== null);
    }
public function update(int $id, UpdateProduitDTO $dto): Produit
{
    $produit = $this->getById($id);
    $produit->update($dto->toArray());

    return $produit->refresh();
}
}