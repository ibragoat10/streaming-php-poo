<?php

class Episode {
    private int $numero;
    private string $titre;
    private string $description;
    private int $duree;
    private DateTime $dateDiffusion;

    public function __construct(int $numero, string $titre, int $duree) {
        $this->numero = $numero;
        $this->titre = $titre;
        $this->setDuree($duree);
        $this->dateDiffusion = new DateTime();
    }

    public function setDuree(int $duree): void {
        if ($duree <= 0) {
            throw new Exception("La durée de l'épisode doit être supérieure à 0.");
        }
        $this->duree = $duree;
    }

    public function afficherDetails(): string {
        return "Épisode {$this->numero}: {$this->titre} ({$this->duree}min)";
    }

    public function getDuree(): int { return $this->duree; }
    public function getNumero(): int { return $this->numero; }
}