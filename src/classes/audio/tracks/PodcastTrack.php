<?php


namespace iutnc\deefy\audio\tracks;





class PodcastTrack extends AudioTrack {



  
     private $auteur;


     public function __construct($titre, $nomfaudio) {
        
        parent::__construct($titre, $nomfaudio);
       
    }

     public function ajouterPiste($piste) {
     
        if (!in_array($piste, $this->listeAudio, true)) {
            $this->listeAudio[] = $piste;
            $this->nPiste++;
            $this->dureeTotale += $piste->__getDuree();
        }
    }

    public function supprimerPiste($indice) {
        if (isset($this->listeAudio[$indice])) {
            $this->dureeTotale -= $this->listeAudio[$indice]->__getDuree();
            array_splice($this->listeAudio, $indice, 1);
            $this->nPiste--;
        }
    }

     public function ajouterListePistes(array $pistes) {
        foreach ($pistes as $piste) {
            $this->ajouterPiste($piste);
        }
    }

    public function getAuteur() {
        return $this->auteur;
    }
    
    public function setAuteur($auteur) {
        $this->auteur = $auteur;
    }


    
}