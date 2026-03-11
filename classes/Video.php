<?php
declare(strict_types=1);

namespace App\Classes;

abstract class Video
{

    protected string $id;
    protected string $titre;
    protected string $description;
    protected int $duree;              
    protected int $anneePublication;
    protected string $realisateur;
    protected string $genre;
    protected float $notation;          
    protected string $urlAffiche;
    protected \DateTime $dateAjout;

    
    public const GENRES = [
        'Action',
        'Comédie',
        'Drame',
        'Science-fiction',
        'Animation',
        'Documentaire',
    ];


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
        ?\DateTime $dateAjout = null
    ) {
        $this->setId($id);
        $this->setTitre($titre);
        $this->setDescription($description);
        $this->setDuree($duree);
        $this->setAnneePublication($anneePublication);
        $this->setRealisateur($realisateur);
        $this->setGenre($genre);
        $this->setNotation($notation);
        $this->setUrlAffiche($urlAffiche);
        $this->dateAjout = $dateAjout ?? new \DateTime();
    }

    
    abstract public function afficherDetails(): string;
    abstract public function getType(): string;

    public function getId(): string { return $this->id; }
    public function getTitre(): string { return $this->titre; }
    public function getDescription(): string { return $this->description; }
    public function getDuree(): int { return $this->duree; }
    public function getAnneePublication(): int { return $this->anneePublication; }
    public function getRealisateur(): string { return $this->realisateur; }
    public function getGenre(): string { return $this->genre; }
    public function getNotation(): float { return $this->notation; }
    public function getUrlAffiche(): string { return $this->urlAffiche; }
    public function getDateAjout(): \DateTime { return $this->dateAjout; }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id ne peut pas être vide');
        }
        $this->id = $id;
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

    public function setAnneePublication(int $anneePublication): void
    {
        if ($anneePublication < 1900 || $anneePublication > (int)date('Y') + 1) {
            throw new \InvalidArgumentException('Année de publication invalide');
        }
        $this->anneePublication = $anneePublication;
    }

    public function setRealisateur(string $realisateur): void
    {
        if (trim($realisateur) === '') {
            throw new \InvalidArgumentException('Réalisateur obligatoire');
        }
        $this->realisateur = $realisateur;
    }

    public function setGenre(string $genre): void
    {
        if (!in_array($genre, self::GENRES, true)) {
            throw new \InvalidArgumentException('Genre invalide');
        }
        $this->genre = $genre;
    }

    public function setNotation(float $notation): void
    {
        if ($notation < 0 || $notation > 5) {
            throw new \InvalidArgumentException('Notation doit être entre 0 et 5');
        }
        $this->notation = $notation;
    }

    public function setUrlAffiche(string $urlAffiche): void
    {
        if (trim($urlAffiche) === '') {
            throw new \InvalidArgumentException('URL affiche obligatoire');
        }
        $this->urlAffiche = $urlAffiche;
    }

    public function setDateAjout(\DateTime $dateAjout): void
    {
        $this->dateAjout = $dateAjout;
    }

    // Méthode concrète : formater la durée
    public function formaterDuree(): string
    {
        $heures = intdiv($this->duree, 60);
        $minutes = $this->duree % 60;

        if ($heures > 0) {
            return sprintf('%dh%02d', $heures, $minutes);
        }

        return sprintf('%dmin', $minutes);
    }
}
