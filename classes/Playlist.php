<?php

class Playlist {
    private string $id;
    private string $nom;
    private string $description;
    private array $videos = [];
    private DateTime $dateCreation;

    public function __construct(string $id, string $nom, string $description) {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
        $this->dateCreation = new DateTime();
    }

    public function ajouterVideo(Video $video): void {
        foreach ($this->videos as $v) {
            if ($v->getTitre() === $video->getTitre()) {
                return;
            }
        }
        $this->videos[] = $video;
    }

    public function getNombreVideos(): int {
        return count($this->videos);
    }

    public function afficherDetails(): string {
        $liste = "--- Playlist : {$this->nom} ---\n";
        foreach ($this->videos as $video) {
            $liste .= "- " . $video->getTitre() . " (" . $video->getType() . ")\n";
        }
        return $liste;
    }
}