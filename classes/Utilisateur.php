<?php

class Utilisateur {
    private string $id;
    private string $nom;
    private string $email;
    private bool $abonnementActif;
    private array $historique = [];
    private array $playlists = [];

    public function __construct(string $id, string $nom, string $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->abonnementActif = true;
    }

    public function ajouterHistorique(Video $video): void {
        foreach ($this->historique as $v) {
            if ($v->getTitre() === $video->getTitre()) return;
        }
        $this->historique[] = $video;
    }

    public function creerPlaylist(string $nom, string $description): Playlist {
        $nouvellePlaylist = new Playlist(uniqid(), $nom, $description);
        $this->playlists[] = $nouvellePlaylist;
        return $nouvellePlaylist;
    }

    public function afficherProfil(): string {
        $statut = $this->abonnementActif ? "Actif" : "Inactif";
        return "👤 Profil de {$this->nom} ({$this->email}) | Abonnement : {$statut}";
    }
}