<?php



/*require_once 'autoload.php';*/
require_once "Psr4ClassLoader.php";

//exemple d'utilisation : http://localhost/td/Mini-Projet-Deefy/main.php?action=add-playlist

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
use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\repository\DeefyRepository;
use iutn\deefy\action\DisplayPlaylist;
use iutn\deefy\auth\Authz;


use iutnc\deefy\dispatch\Dispatcher;
session_start();
 
try { 
    
        if(!isset($_SESSION['playlists'])){
        DeefyRepository::setConfig('db.config.ini');
        $r = DeefyRepository::getInstance();
        $r->getAllPlaylists();}
    
$d = new Dispatcher($_GET['action'] ?? 'default');
$d->run();

} catch (InvalidPropertyNameException $e){
    echo "Erreur Nom : " . $e->getMessage() . "<br>";

} catch (InvalidPropertyValueException $e){
    echo "Erreur Valeur : " . $e->getMessage() . "<br>";
} catch (AuthnException $e){
    echo "Erreur d'Authentification" . $e->getMessage() . "<br>" ;
} catch (AuthzException $e){
    echo "Erreur d'Autorisation" . $e->getMessage() . "<br>" ;
} catch (Exception $e) {
    echo "Autre erreur : " . $e->getMessage() . "<br>";
}

