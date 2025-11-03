<?php
namespace iutnc\deefy\render;

/**
 * Classe de rendu pour les podcasts
 */
class PodcastRenderer extends AudioTrackRenderer {

    /**
     * Rend la piste de podcast au format compact
     */
    protected function renderCompact(): string {
        return "<div class='podcast-compact'>
            <strong>{$this->track->__getTitre()}</strong>
        </div>";
    }

    /**
     * Rend la piste de podcast au format long
     */
    protected function renderLong(): string {
        return "<div class='podcast-long'>
            <h2>{$this->track->__getTitre()}</h2>
            <p>Description : {$this->track->__getGenre()}</p>
            <p>Durée : {$this->track->__getDuree()} s</p>
        </div>";
    }
}