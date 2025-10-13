<?php

namespace iutnc\deefy\audio\lists;



class Audiolist {

    private $nom ;
    private $nPiste; 
    private $dureeTotale;
    private $listeAudio = array();

    public function __construct($nom, $listeAudio){
        $this->nom = $nom;
        
        $nb = 0;
        if(is_array($listeAudio) && ($listeAudio !== null)){
            
            foreach ($listeAudio as $audio){
                $this->addAudio($audio);
                $nb++;
                $this->dureeTotale += $audio->__getDuree();
            }
            $this->nPiste = $nb;
        } else{
            $this->nPiste = 0;
            $this->dureeTotale = 0;
   
        }
    }
    public function getNom(): string {
        return $this->nom;
    }

    public function getNPiste(): int {
        return $this->nPiste;
    }

    public function getDureeTotale(): int {
        return $this->dureeTotale;
    }

    public function getListeAudio(): array {
        return $this->listeAudio;
    }

   
    public function addAudio($audio): void {
        $this->listeAudio[] = $audio;
        $this->nPiste++;
        $this->dureeTotale += $audio->__getDuree();
    }
}




