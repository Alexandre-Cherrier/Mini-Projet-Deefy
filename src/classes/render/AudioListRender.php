<?php
namespace iutnc\deefy\render;

class AudioListRender implements Renderer {

    private $audioList;

    public function __construct($audioList) {
        $this->audioList = $audioList;
    }

    public function render(int $selector = null): string {
        $output = "<div class='audiolist'>\n";
        $output .= "<h2>" . htmlspecialchars($this->audioList->getNom()) . "</h2>\n";

        foreach ($this->audioList->getListeAudio() as $track) {
            if ($track instanceof AlbumTrack) {
                $renderer = new AlbumTrackRenderer($track);
            } elseif ($track instanceof PodcastTrack) {
                $renderer = new PodcastRenderer($track);
            } else {
                continue;
            }
            $output .= $renderer->render(Renderer::COMPACT) . "\n";
        }

        $nbPistes = $this->audioList->getNPiste();
        $dureeTotale = $this->audioList->getDureeTotale(); // <-- forcer float

        $output .= "<p>Nombre de pistes : " . $nbPistes . "</p>\n"; 
        $output .= "<p>Durée totale : " . $dureeTotale . " s</p>\n";
        $output .= "</div>";

        return $output;
    }
}
