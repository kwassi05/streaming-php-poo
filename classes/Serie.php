<?php
declare(strict_types=1);

namespace App\Classes;

class Serie extends Video
{
    private int $nombreSaisons;
    private string $statut; 
    /** @var Episode[] */
    private array $episodes = [];

    private const STATUTS_AUTORISES = ['En cours', 'Terminée', 'Annulée'];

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
        int $nombreSaisons,
        string $statut,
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

        $this->setNombreSaisons($nombreSaisons);
        $this->setStatut($statut);
    }

    public function getNombreSaisons(): int
    {
        return $this->nombreSaisons;
    }

    public function setNombreSaisons(int $nombreSaisons): void
    {
        if ($nombreSaisons <= 0) {
            throw new \InvalidArgumentException('Le nombre de saisons doit être > 0');
        }
        $this->nombreSaisons = $nombreSaisons;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        if (!in_array($statut, self::STATUTS_AUTORISES, true)) {
            throw new \InvalidArgumentException('Statut invalide');
        }
        $this->statut = $statut;
    }

    public function ajouterEpisode(Episode $episode): void
    {
        foreach ($this->episodes as $ep) {
            if ($ep->getNumero() === $episode->getNumero()) {
                throw new \RuntimeException('Un épisode avec ce numéro existe déjà');
            }
        }
        $this->episodes[] = $episode;
    }

    public function supprimerEpisode(int $numero): bool
    {
        foreach ($this->episodes as $index => $ep) {
            if ($ep->getNumero() === $numero) {
                unset($this->episodes[$index]);
                $this->episodes = array_values($this->episodes);
                return true;
            }
        }
        return false;
    }

    /**
     * @return Episode[]
     */
    public function getEpisodes(): array
    {
        return $this->episodes;
    }

    public function getNombreEpisodes(): int
    {
        return count($this->episodes);
    }

    public function getDureeTotale(): int
    {
        $total = 0;
        foreach ($this->episodes as $ep) {
            $total += $ep->getDuree();
        }
        return $total;
    }

    public function listerEpisodes(): string
    {
        if (empty($this->episodes)) {
            return "Aucun épisode disponible";
        }

        $lines = [];
        foreach ($this->episodes as $ep) {
            $lines[] = $ep->afficherDetails();
        }

        return implode("\n", $lines);
    }

    public function getType(): string
    {
        return 'Serie';
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "[%s] %s (%d) - %s, %.1f/5, saisons: %d, épisodes: %d, statut: %s",
            $this->getType(),
            $this->titre,
            $this->anneePublication,
            $this->realisateur,
            $this->notation,
            $this->nombreSaisons,
            $this->getNombreEpisodes(),
            $this->statut
        );
    }
}
