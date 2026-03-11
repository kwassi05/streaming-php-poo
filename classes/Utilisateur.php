<?php
declare(strict_types=1);

namespace App\Classes;

class Utilisateur
{
    private string $id;
    private string $nom;
    private string $email;
    private \DateTime $dateInscription;
    private bool $abonnementActif;

    /** @var Video[] */
    private array $historique = [];

    /** @var Playlist[] */
    private array $playlists = [];

    public function __construct(
        string $id,
        string $nom,
        string $email,
        bool $abonnementActif = true,
        ?\DateTime $dateInscription = null
    ) {
        $this->setId($id);
        $this->setNom($nom);
        $this->setEmail($email);
        $this->abonnementActif = $abonnementActif;
        $this->dateInscription = $dateInscription ?? new \DateTime();
    }

    public function getId(): string { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getEmail(): string { return $this->email; }
    public function getDateInscription(): \DateTime { return $this->dateInscription; }
    public function isAbonnementActif(): bool { return $this->abonnementActif; }
    public function getHistorique(): array { return $this->historique; }
    public function getPlaylists(): array { return $this->playlists; }

    public function setId(string $id): void
    {
        if ($id === '') {
            throw new \InvalidArgumentException('Id utilisateur vide');
        }
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        if (trim($nom) === '') {
            throw new \InvalidArgumentException('Nom obligatoire');
        }
        $this->nom = $nom;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Email invalide');
        }
        $this->email = $email;
    }

    public function setAbonnementActif(bool $actif): void
    {
        $this->abonnementActif = $actif;
    }

    public function ajouterHistorique(Video $video): void
    {
        foreach ($this->historique as $v) {
            if ($v->getId() === $video->getId()) {
                // empêche les doublons
                return;
            }
        }
        // on ajoute au début pour avoir les plus récents d’abord
        array_unshift($this->historique, $video);
    }

    public function creerPlaylist(string $nom): Playlist
    {
        $playlistId = uniqid('pl_', true);
        $playlist = new Playlist(
            $playlistId,
            $nom,
            "Playlist de {$this->nom}",
            $this->id
        );
        $this->playlists[] = $playlist;

        return $playlist;
    }

    public function afficherProfil(): string
    {
        return sprintf(
            "Utilisateur %s (%s), inscrit le %s, abonnement: %s, playlists: %d",
            $this->nom,
            $this->email,
            $this->dateInscription->format('Y-m-d'),
            $this->abonnementActif ? 'actif' : 'inactif',
            count($this->playlists)
        );
    }

    public function afficherHistorique(int $limit = 10): string
    {
        if (empty($this->historique)) {
            return "Aucune vidéo dans l'historique";
        }

        $videos = array_slice($this->historique, 0, $limit);
        $lines = [];
        foreach ($videos as $video) {
            $lines[] = $video->afficherDetails();
        }

        return implode("\n", $lines);
    }
}
