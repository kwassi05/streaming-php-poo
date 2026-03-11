<?php
declare(strict_types=1);

namespace App\Classes;

class Episode
{
    private int $numero;
    private string $titre;
    private string $description;
    private int $duree;
    private \DateTime $dateDiffusion;

    public function __construct(
        int $numero,
        string $titre,
        string $description,
        int $duree,
        \DateTime $dateDiffusion
    ) {
        $this->setNumero($numero);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setDateDiffusion($dateDiffusion);
    }

    public function getNumero(): int { return $this->numero; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): string { return $this->description; }
    public function getDuree(): int { return $this->duree; }
    public function getDateDiffusion(): \DateTime { return $this->dateDiffusion; }

    public function setNumero(int $numero): void
    {
        if ($numero <= 0) {
            throw new \InvalidArgumentException('Le numéro doit être > 0');
        }
        $this->numero = $numero;
    }

    public function setTitre(string $titre): void
    {
        if (trim($titre) === '') {
            throw new \InvalidArgumentException('Titre obligatoire');
        }
        $this->titre = $titre;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setDuree(int $duree): void
    {
        if ($duree <= 0) {
            throw new \InvalidArgumentException('Durée doit être positive');
        }
        $this->duree = $duree;
    }

    public function setDateDiffusion(\DateTime $dateDiffusion): void
    {
        $this->dateDiffusion = $dateDiffusion;
    }

    public function formaterDuree(): string
    {
        return sprintf('%dmin', $this->duree);
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "Épisode %d: %s (%s)",
            $this->numero,
            $this->titre,
            $this->formaterDuree()
        );
    }
}
