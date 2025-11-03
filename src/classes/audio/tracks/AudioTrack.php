<?php
namespace iutnc\deefy\audio\tracks;

class audioTrack {

    private $titre;
    private $date;
    private $genre;
    private $duree ;
    private $nomfaudio;


    public function __construct($titre, $nomfaudio) {
        $this->titre = $titre;
        $this->nomfaudio = $nomfaudio;
    }

    /**
     * Convertit l'objet en chaîne JSON
     */
    public function __toString(): string {
        return json_encode(get_object_vars($this));
    }

    /**
     * Getters
     */
    public function __getTitre() {
        return $this->titre;
    }

    public function __getDate() {
        return $this->date;
    }

    public function __getGenre() {
        return $this->genre;
    }

    public function __getDuree() {
        return $this->duree;
    }

    public function __getNomfaudio() {
        return $this->nomfaudio;
    }

    /**
     * Getter générique
     */
    public function __get($titre) {
        if (!property_exists($this, $titre)) {
            throw new InvalidPropertyNameException("Propriété inconnue : $name");
        }
        return $this->$titre;
    }

    /**
     * Setters
     */
    public function setDuree($duree) {
        if ($duree < 0) {
            throw new InvalidPropertyValueException("La durée ne peut pas être négative !");
        }
        $this->duree = $duree;
    }
    
    public function setGenre($genre) {
        $this->genre = $genre;
    }
}