<?php
namespace iutnc\deefy\audio\tracks;

class AlbumTrack extends AudioTrack {

    private $artiste;
    private $numepiste;
    private $dateSortie;
    private $pistes;

    public function __construct($titre, $nomfaudio, $numepiste,  array $pistes) {
        parent::__construct($titre, $nomfaudio);
        $this->numepiste = $numepiste;
    
        $this->pistes = $pistes;
    }

    /**
     * Setters
     */
    public function setArtiste($artiste) {
        $this->artiste = $artiste;
    }

    public function setDateSortie($dateSortie) {
        $this->dateSortie = $dateSortie;
    }

    /**
     * Getters
     */
    public function __getArtiste() {
        return $this->artiste;
    }

    public function __getAlbum() {
        return $this->album;
    }   

    public function __getNumepiste() {
        return $this->numepiste;
    }
}