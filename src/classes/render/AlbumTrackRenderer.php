<?php
namespace iutnc\deefy\render;

/**
 * Classe de rendu pour les pistes d'album
 */
class AlbumTrackRenderer extends AudioTrackRenderer {
    /**
     * Rend la piste au format compact
     */
    protected function renderCompact(): string {
        return "<div class='track-compact'>
            <strong>{$this->track->__getNumepiste()}. {$this->track->__getTitre()}</strong>
        </div>";
    }

    /**
     * Rend la piste au format long
     */
    protected function renderLong(): string {
        return "<div class='track-long'>
            <h2>{$this->track->__getTitre()}</h2>
           
            <p>Artiste : {$this->track->__getArtiste()}</p>
            <p>Date : {$this->track->__getDate()}</p>
            <p>Genre : {$this->track->__getGenre()}</p>
            <p>Durée : {$this->track->__getDuree()} s</p>
        </div>";
    }
}