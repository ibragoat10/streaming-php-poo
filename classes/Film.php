<?php

class Film extends Video {
    private float $budget;
    private float $boxOffice;
    private string $langueOriginale;

    public function __construct(
        string $id, 
        string $titre, 
        int $duree, 
        float $notation, 
        string $genre,
        int $annee,
        string $urlAffiche,
        float $budget,
        float $boxOffice,
        string $langueOriginale
    ) {
        parent::__construct($id, $titre, $duree, $notation, $genre, $annee, $urlAffiche);
        
        $this->budget = $budget;
        $this->boxOffice = $boxOffice;
        $this->langueOriginale = $langueOriginale;
    }

    public function calculerRentabilite(): float {
        return $this->budget <= 0 ? 0 : (($this->boxOffice - $this->budget) / $this->budget) * 100;
    }

    public function getType(): string { return "Film"; }

    public function afficherDetails(): string {
        return "🎬 {$this->getType()} : {$this->titre} ({$this->anneePublication}) " .
               "| Durée : {$this->formaterDuree()} | Note : {$this->notation}/5";
    }
}