<?php
declare(strict_types=1);

namespace App\Classes;

class Film extends Video
{
    private float $budget;
    private float $boxOffice;
    private string $langueOriginale;

    public function __construct(
        string $id,
        string $titre,
        string $description,
        int $duree,
        int $anneePublication,
        string $realisateur,
        string $genre,
        float $notation,
        string $urlAffiche,
        float $budget,
        float $boxOffice,
        string $langueOriginale,
        ?\DateTime $dateAjout = null
    ) {
        parent::__construct(
            $id,
            $titre,
            $description,
            $duree,
            $anneePublication,
            $realisateur,
            $genre,
            $notation,
            $urlAffiche,
            $dateAjout
        );

        $this->setBudget($budget);
        $this->setBoxOffice($boxOffice);
        $this->setLangueOriginale($langueOriginale);
    }

    public function getBudget(): float
    {
        return $this->budget;
    }

    public function setBudget(float $budget): void
    {
        if ($budget < 0) {
            throw new \InvalidArgumentException('Le budget ne peut pas être négatif');
        }
        $this->budget = $budget;
    }

    public function getBoxOffice(): float
    {
        return $this->boxOffice;
    }

    public function setBoxOffice(float $boxOffice): void
    {
        if ($boxOffice < 0) {
            throw new \InvalidArgumentException('Le box office ne peut pas être négatif');
        }
        $this->boxOffice = $boxOffice;
    }

    public function getLangueOriginale(): string
    {
        return $this->langueOriginale;
    }

    public function setLangueOriginale(string $langueOriginale): void
    {
        if (trim($langueOriginale) === '') {
            throw new \InvalidArgumentException('La langue originale est obligatoire');
        }
        $this->langueOriginale = $langueOriginale;
    }

    public function calculerRentabilite(): float
    {
        if ($this->budget <= 0) {
            return 0.0;
        }

        return ($this->boxOffice - $this->budget) / $this->budget * 100;
    }

    public function getType(): string
    {
        return 'Film';
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "[%s] %s (%d) - %s, %.1f/5, durée %s, rentabilité: %.1f%%",
            $this->getType(),
            $this->titre,
            $this->anneePublication,
            $this->realisateur,
            $this->notation,
            $this->formaterDuree(),
            $this->calculerRentabilite()
        );
    }
}
