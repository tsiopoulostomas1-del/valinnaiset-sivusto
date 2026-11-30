<?php
require __DIR__ . '/inc/kirjautuminen.php';
require __DIR__ . '/inc/kayttajat.php';

vaadi_rooli(['paakayttaja']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$tiedot = ['sahkoposti' => '', 'nimi' => '', 'rooli' => 'opiskelija', 'ryhma' => ''];

if ($id !== null) {
    $tiedot = hae_kayttaja($id);
    if ($tiedot === null) {
        http_response_code(404);
        $otsikko = 'Ei löydy';
        require __DIR__ . '/osat/ylaosa.php';
        echo '<h1>Käyttäjää ei löydy</h1><p><a href="kayttajat.php">Takaisin listaan</a></p>';
        require __DIR__ . '/osat/alaosa.php';
        exit;
    }
}

$virheet = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$tiedot, $virheet] = lue_kayttaja_lomake($_POST, $id, $_SESSION['kayttaja_id']);

    if ($virheet === []) {
        tallenna_kayttaja($id, $tiedot);
        aseta_ilmoitus('Käyttäjä ' . $tiedot['nimi'] . ' tallennettiin.');
        header('Location: kayttajat.php');
        exit;
    }
}

$otsikko = $id === null ? 'Lisää käyttäjä' : 'Muokkaa käyttäjää';
require __DIR__ . '/osat/ylaosa.php';
?>
<h1><?= htmlspecialchars($otsikko) ?></h1>

<?php if ($virheet !== []): ?>
  <p class="virhe" role="alert">Tarkista merkityt kentät.</p>
<?php endif; ?>

<form method="post" class="kortti lomake">
  <label for="sahkoposti">Sähköposti</label>
  <input type="email" id="sahkoposti" name="sahkoposti" required maxlength="190"
         autocomplete="off" value="<?= htmlspecialchars($tiedot['sahkoposti']) ?>">
  <?php if (isset($virheet['sahkoposti'])): ?>
    <p class="kentan-virhe"><?= htmlspecialchars($virheet['sahkoposti']) ?></p>
  <?php endif; ?>

  <label for="nimi">Nimi</label>
  <input type="text" id="nimi" name="nimi" required maxlength="100"
         autocomplete="off" value="<?= htmlspecialchars($tiedot['nimi']) ?>">
  <?php if (isset($virheet['nimi'])): ?>
    <p class="kentan-virhe"><?= htmlspecialchars($virheet['nimi']) ?></p>
  <?php endif; ?>

  <label for="rooli">Rooli</label>
  <select id="rooli" name="rooli">
    <?php foreach (ROOLIT as $tunnus => $nimi): ?>
      <option value="<?= htmlspecialchars($tunnus) ?>" <?= $tiedot['rooli'] === $tunnus ? 'selected' : '' ?>><?= htmlspecialchars($nimi) ?></option>
    <?php endforeach; ?>
  </select>
  <?php if (isset($virheet['rooli'])): ?>
    <p class="kentan-virhe"><?= htmlspecialchars($virheet['rooli']) ?></p>
  <?php endif; ?>

  <label for="ryhma">Ryhmä (vain opiskelijalle)</label>
  <input type="text" id="ryhma" name="ryhma" maxlength="20"
         autocomplete="off" value="<?= htmlspecialchars($tiedot['ryhma'] ?? '') ?>">
  <?php if (isset($virheet['ryhma'])): ?>
    <p class="kentan-virhe"><?= htmlspecialchars($virheet['ryhma']) ?></p>
  <?php endif; ?>

  <label for="salasana"><?= $id === null ? 'Salasana' : 'Uusi salasana' ?></label>
  <input type="password" id="salasana" name="salasana" autocomplete="new-password">
  <p class="kentan-ohje">
    <?= $id === null
        ? 'Vähintään 8 merkkiä. Jos jätät tyhjäksi, käyttäjä ei voi kirjautua salasanalla.'
        : 'Jätä tyhjäksi, jos salasana ei muutu.' ?>
  </p>
  <?php if (isset($virheet['salasana'])): ?>
    <p class="kentan-virhe"><?= htmlspecialchars($virheet['salasana']) ?></p>
  <?php endif; ?>

  <button type="submit">Tallenna</button>
  <a href="kayttajat.php">Peruuta</a>
</form>
<?php require __DIR__ . '/osat/alaosa.php'; ?>
