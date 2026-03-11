<?php
declare(strict_types=1);

namespace App\Classes;

class Playlist
{
    private string $id;
    private string $nom;
    private string $description;
    private string $createurId;
    private \DateTime $dateCreation;

    /** @var Video[] */
    private array $videos = [];

    public function __construct(
        string $id,
        string $nom,
        string $description,
        string $createurId,
        ?\DateTime $dateCreation = null
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setDescription($description);
        $this->setCreateurId($createurId);
        $this->dateCreation = $dateCreation ?? new \DateTime();
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDescription(): string { return $this->description; }
    public function getCreateurId(): string { return $this->createurId; }
    public function getDateCreation(): \DateTime { return $this->dateCreation; }
    public function getVideos(): array { return $this->videos; }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id playlist vide');
        }
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        if (trim($nom) === '') {
            throw new \InvalidArgumentException('Nom playlist obligatoire');
        }
        $this->nom = $nom;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setCreateurId(string $createurId): void
    {
        if (trim($createurId) === '') {
            throw new \InvalidArgumentException('Créateur id obligatoire');
        }
        $this->createurId = $createurId;
    }

    public function ajouterVideo(Video $video): void
    {
        foreach ($this->videos as $v) {
            if ($v->getId() === $video->getId()) {
                // empêche les doublons
                return;
            }
        }
        $this->videos[] = $video;
    }

    public function supprimerVideo(string $videoId): bool
    {
        foreach ($this->videos as $index => $v) {
            if ($v->getId() === $videoId) {
                unset($this->videos[$index]);
                $this->videos = array_values($this->videos);
                return true;
            }
        }
        return false;
    }

    public function getNombreVideos(): int
    {
        return count($this->videos);
    }

    public function getDureeTotale(): int
    {
        $total = 0;
        foreach ($this->videos as $v) {
            $total += $v->getDuree();
        }
        return $total;
    }

    public function afficherDetails(): string
    {
        return sprintf(
            "Playlist '%s' (%d vidéos, %d min)",
            $this->nom,
            $this->getNombreVideos(),
            $this->getDureeTotale()
        );
    }
}
