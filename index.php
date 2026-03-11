<?php
declare(strict_types=1);

use App\Classes\Film;
use App\Classes\Serie;
use App\Classes\Episode;
use App\Classes\Utilisateur;

require __DIR__ . '/autoload.php';

echo "=== TEST SYSTEME DE STREAMING ===\n\n";

$film1 = new Film(
    'F1',
    'Inception',
    'Rêves partagés et vols de secrets.',
    148,
    2010,
    'Christopher Nolan',
    'Science-fiction',
    4.8,
    'inception.jpg',
    160000000,
    830000000,
    'anglais'
);

$film2 = new Film(
    'F2',
    'Interstellar',
    'Voyage spatial à travers les dimensions.',
    169,
    2014,
    'Christopher Nolan',
    'Science-fiction',
    4.7,
    'interstellar.jpg',
    165000000,
    700000000,
    'anglais'
);

$serie = new Serie(
    'S1',
    'Breaking Bad',
    'Un prof de chimie devient fabricant de meth.',
    45,
    2008,
    'Vince Gilligan',
    'Drame',
    4.9,
    'breakingbad.jpg',
    5,
    'Terminée'
);


$ep1 = new Episode(
    1,
    'Pilot',
    'Présentation de Walter White.',
    58,
    new DateTime('2008-01-20')
);

$ep2 = new Episode(
    2,
    'Cat\'s in the Bag...',
    'Les conséquences du pilot.',
    48,
    new DateTime('2008-01-27')
);

$serie->ajouterEpisode($ep1);
$serie->ajouterEpisode($ep2);


echo "=== FILMS ===\n";
echo $film1->afficherDetails() . "\n";
echo $film2->afficherDetails() . "\n\n";

echo "=== SERIE ===\n";
echo $serie->afficherDetails() . "\n\n";

echo "Episodes de la série :\n";
echo $serie->listerEpisodes() . "\n\n";


$user = new Utilisateur(
    'U1',
    'Alice Dupont',
    'alice@example.com',
    true
);

echo "=== PROFIL UTILISATEUR ===\n";
echo $user->afficherProfil() . "\n\n";

$user->ajouterHistorique($film1);
$user->ajouterHistorique($serie);
$user->ajouterHistorique($film2);
$user->ajouterHistorique($film1); 

echo "=== HISTORIQUE (limite 10) ===\n";
echo $user->afficherHistorique(10) . "\n\n";

$playlistWeekend = $user->creerPlaylist('À regarder ce week-end');
$playlistWeekend->ajouterVideo($film1);
$playlistWeekend->ajouterVideo($serie);
$playlistWeekend->ajouterVideo($film2);
$playlistWeekend->ajouterVideo($film1);

echo "=== PLAYLISTS UTILISATEUR ===\n";
foreach ($user->getPlaylists() as $pl) {
    echo $pl->afficherDetails() . "\n";
}

echo "\n=== FIN DES TESTS ===\n";
