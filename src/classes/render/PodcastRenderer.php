<?php
namespace iutnc\deefy\render;




class PodcastRenderer extends AudioTrackRenderer {

    protected function renderCompact(): string {
        return "<div class='podcast-compact'>
            <strong>{$this->track->__getTitre()}</strong>
        </div>";
    }

    protected function renderLong(): string {
        return "<div class='podcast-long'>
            <h2>{$this->track->__getTitre()}</h2>
            <p>Description : {$this->track->__getGenre()}</p>
            <p>Durée : {$this->track->__getDuree()} s</p>
        </div>";
    }
}