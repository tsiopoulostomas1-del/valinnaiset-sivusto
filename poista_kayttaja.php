<?php
require __DIR__ . '/inc/kirjautuminen.php';
require __DIR__ . '/inc/kayttajat.php';

vaadi_rooli(['paakayttaja']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kayttajat.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id === (int)$_SESSION['kayttaja_id']) {
    aseta_ilmoitus('Et voi poistaa omaa tunnustasi.');
} else {
    $kayttaja = hae_kayttaja($id);
    if ($kayttaja === null) {
        aseta_ilmoitus('Käyttäjää ei löytynyt. Se on ehkä jo poistettu.');
    } else {
        yhteys()->prepare('DELETE FROM kayttaja WHERE id = ?')->execute([$id]);
        aseta_ilmoitus('Käyttäjä ' . $kayttaja['nimi'] . ' poistettiin.');
    }
}

header('Location: kayttajat.php');
exit;
