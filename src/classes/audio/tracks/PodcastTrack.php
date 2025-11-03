<?php
namespace iutnc\deefy\audio\tracks;

class PodcastTrack extends AudioTrack {

    private $auteur;

    public function __construct($titre, $nomfaudio) {
        parent::__construct($titre, $nomfaudio);
    }

    /**
     * Ajoute une piste au podcast
     */
    public function ajouterPiste($piste) {
        if (!in_array($piste, $this->listeAudio, true)) {
            $this->listeAudio[] = $piste;
            $this->nPiste++;
            $this->dureeTotale += $piste->__getDuree();
        }
    }

    /**
     * Supprime une piste du podcast par son indice
     */
    public function supprimerPiste($indice) {
        if (isset($this->listeAudio[$indice])) {
            $this->dureeTotale -= $this->listeAudio[$indice]->__getDuree();
            array_splice($this->listeAudio, $indice, 1);
            $this->nPiste--;
        }
    }

    /**
     * Ajoute plusieurs pistes au podcast
     */
    public function ajouterListePistes(array $pistes) {
        foreach ($pistes as $piste) {
            $this->ajouterPiste($piste);
        }
    }

    /**
     * Getters
     */
    public function getAuteur() {
        return $this->auteur;
    }
    
    /**
     * Setters
     */
    public function setAuteur($auteur) {
        $this->auteur = $auteur;
    }
}