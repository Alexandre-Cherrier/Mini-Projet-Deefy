<?php

namespace iutnc\deefy\audio\lists;



class Audiolist {

    private $nom ;
    private $nPiste; 
    private $dureeTotale;
    private $listeAudio = array();

    public function __construct($nom, $listeAudio){
        $this->nom = $nom;
       
        if (is_array($listeAudio)){
     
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
}



