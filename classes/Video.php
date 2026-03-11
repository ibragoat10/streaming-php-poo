<?php

abstract class Video {
    protected string $id;
    protected string $titre;
    protected string $description;
    protected int $duree;
    protected int $anneePublication; 
    protected string $realisateur;
    protected string $genre;
    protected float $notation;
    protected string $urlAffiche;
    protected DateTime $dateAjout;

    public const GENRES = ['Action', 'Comédie', 'Drame', 'Sci-Fi', 'Horreur', 'Thriller'];

    public function __construct(string $id, string $titre, int $duree, float $notation, string $genre, int $annee, string $urlAffiche) {
        $this->id = $id;
        $this->titre = $titre;
        $this->duree = $duree;
        $this->setNotation($notation);
        $this->genre = $genre;
        $this->anneePublication = $annee;
        $this->urlAffiche = $urlAffiche;
        $this->dateAjout = new DateTime();
    }

    public function setNotation(float $note): void {
        if ($note < 0 || $note > 5) {
            throw new Exception("La notation doit être comprise entre 0 et 5.");
        }
        $this->notation = $note;
    }

    public function formaterDuree(): string { 
        $heures = floor($this->duree / 60);
        $minutes = $this->duree % 60;
        return $heures . "h" . ($minutes > 0 ? str_pad($minutes, 2, "0", STR_PAD_LEFT) : "");
    }

    public function getTitre(): string { return $this->titre; }
    public function getNotation(): float { return $this->notation; }
    public function getUrlAffiche(): string { return $this->urlAffiche; }
    public function getAnnee(): int { return $this->anneePublication; }

    abstract public function afficherDetails(): string;
    abstract public function getType(): string;
}