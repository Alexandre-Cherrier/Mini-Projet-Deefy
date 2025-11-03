<?php
namespace iutnc\deefy\audio\lists;

/**
 * Classe représentant une liste audio (playlist ou podcast)
 */
class AudioList {

    private $nom ;
    private $nPiste; 
    private $dureeTotale;
    private $listeAudio = array();

    public function __construct($nom, $listeAudio){
        $this->nom = $nom;
        /**
         * Initialisation de la liste des audios, du nombre de pistes et de la durée totale
         */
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
    
    /**
     * Getters
     */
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

   /**
    * Ajoute un audio à la liste
    */
    public function addAudio($audio): void {
        $this->listeAudio[] = $audio;
        $this->nPiste++;
        $this->dureeTotale += $audio->__getDuree();
    }
}