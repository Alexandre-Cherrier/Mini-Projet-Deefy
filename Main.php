<?php



/*require_once 'autoload.php';*/
require_once "Psr4ClassLoader.php";


$loader = new Psr4ClassLoader("iutnc\\deefy\\", "src/classes");
$loader->register(); 

use iutnc\deefy\audio\tracks\AlbumTrack;
use iutnc\deefy\audio\tracks\audioTrack;
use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\exception\InvalidPropertyNameException;
use iutnc\deefy\exception\InvalidPropertyValueException;
use iutnc\deefy\render\AlbumTrackRenderer;
use iutnc\deefy\render\PodcastRenderer;
use iutnc\deefy\render\Renderer;
use iutnc\deefy\audio\lists\AudioList;
use iutnc\deefy\action\{
    DefaultAction,
    AddPlaylistAction,
    AddPodcastTrackAction,
    DisplayPlaylistAction
};

use iutnc\deefy\dispatch\Dispatcher;

try {
$pistes = [];
$t = new AlbumTrack('YO', 'jojo', 3, $pistes);
$r = new AlbumTrackRenderer($t);

$p = new PodcastTrack("UneTuile", "audioPocast");
$pr = new PodcastRenderer($p);

echo $r->render(Renderer::COMPACT); // mode compact
echo $r->render(Renderer::LONG);    // mode long

echo $pr->render(Renderer::COMPACT); // podcast compact
echo $pr->render(Renderer::LONG); 

$d = new Dispatcher($_GET['action'] ?? 'default');
$d.run();

} catch (InvalidPropertyValueException $e){
    echo "Erreur propriété : " . $e->getMessage() . "<br>";

} catch (InvalidPropertyValueException $e){
     echo "Erreur valeur : " . $e->getMessage() . "<br>";

} catch (Exception $e) {
    echo "Autre erreur : " . $e->getMessage() . "<br>";
}

