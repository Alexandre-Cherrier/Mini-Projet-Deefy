<?php
namespace iutnc\deefy\render;

/**
 * Interface de rendu
 */
interface Renderer {
    public const COMPACT = 1;
    public const LONG = 2;

    public function render(int $selector): string;
}