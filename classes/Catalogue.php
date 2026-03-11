<?php

class Catalogue {
    private array $contenus = [];
    public function ajouterContenu(Video $video): void {
        $this->contenus[] = $video;
    }

    public function listerTout(): string {
        $affichage = "--- CATALOGUE COMPLET ---\n";
        foreach ($this->contenus as $item) {
            $affichage .= $item->afficherDetails() . "\n";
        }
        return $affichage;
    }

    public function rechercherParGenre(string $genre): array {
        return array_filter($this->contenus, function($v) use ($genre) {
            return strtolower($v->getType()) === strtolower($genre); 
        });
    }
}