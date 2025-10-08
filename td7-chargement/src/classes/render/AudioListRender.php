<?php
namespace iutnc\deefy\render;



class AudioListRenderer implements Renderer {

    private $audioList;

    public function __construct($audioList) {
        $this->audioList = $audioList;
    }

    // Le sélecteur n'est pas utilisé ici
    public function render(int $selector = null): string {
        $output = "<div class='audiolist'>\n";
        $output .= "<h2>" . htmlspecialchars($this->audioList->getNom()) . "</h2>\n";
        foreach ($this->audioList->getListeAudio() as $track) {
            if ($track instanceof AlbumTrack) {
                $renderer = new AlbumTrackRenderer($track);
            } elseif ($track instanceof PodcastTrack) {
                $renderer = new PodcastRenderer($track);
            } else {
                continue; // ignore les types inconnus
            }
            $output .= $renderer->render(Renderer::COMPACT) . "\n";
        }
        $output .= "<p>Nombre de pistes : " . $this->audioList->getNPiste() . "</p>\n";
        $output .= "<p>Durée totale : " . $this->audioList->getDureeTotale() . " s</p>\n";
        $output .= "</div>";
        return $output;
    }
}