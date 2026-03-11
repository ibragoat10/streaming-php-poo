<?php

class Serie extends Video { 
    private int $nombreSaisons;
    private string $statut;
    private array $episodes = [];

    public function __construct(
        string $id, 
        string $titre, 
        int $dureeMoyenne, 
        float $notation, 
        string $genre, 
        int $annee, 
        string $urlAffiche,
        int $saisons
    ) {
        parent::__construct($id, $titre, $dureeMoyenne, $notation, $genre, $annee, $urlAffiche);
        $this->nombreSaisons = $saisons;
        $this->statut = "En cours";
    }

    public function ajouterEpisode(Episode $episode): void { $this->episodes[] = $episode; }

    public function getType(): string { return "Série TV"; }

    public function afficherDetails(): string { 
        return "📺 {$this->getType()} : {$this->titre} ({$this->anneePublication}) | {$this->nombreSaisons} Saisons";
    }
}