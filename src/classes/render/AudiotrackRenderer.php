<?php
namespace iutnc\deefy\render;

/**
 * Classe abstraite de rendu pour les pistes audio
 */
abstract class AudioTrackRenderer implements Renderer {

    protected $track;

    public function __construct($track) {
        $this->track = $track;
    }

    // Patron "template de méthode"
    public function render(int $selector): string {
        switch ($selector) {
            case self::COMPACT:
                return $this->renderCompact();
            case self::LONG:
                return $this->renderLong();
            default:
                return "<p>Mode d'affichage inconnu.</p>";
        }
    }

    public function __getTrack() {
        return $this->track;
    }

    // Méthodes à spécialiser dans les sous-classes
    abstract protected function renderCompact(): string;
    abstract protected function renderLong(): string;
}