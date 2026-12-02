<?php
require __DIR__ . '/inc/kirjautuminen.php';
require __DIR__ . '/inc/kayttajat.php';

vaadi_rooli(['paakayttaja']);

$rooli = $_GET['rooli'] ?? '';
if (!is_string($rooli) || !isset(ROOLIT[$rooli])) {
    $rooli = '';
}

$kayttajat = $rooli === '' ? hae_kayttajat() : hae_kayttajat_roolilla($rooli);

$otsikko = 'Käyttäjien ylläpito';
require __DIR__ . '/osat/ylaosa.php';
?>
<h1>Käyttäjien ylläpito</h1>

<p><a href="kayttaja.php">Lisää käyttäjä</a></p>

<form method="get" class="suodatin">
  <label for="rooli">Näytä</label>
  <select id="rooli" name="rooli">
    <option value="">Kaikki roolit</option>
    <?php foreach (ROOLIT as $tunnus => $nimi): ?>
      <option value="<?= htmlspecialchars($tunnus) ?>" <?= $rooli === $tunnus ? 'selected' : '' ?>><?= htmlspecialchars($nimi) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Suodata</button>
</form>

<?php if ($kayttajat === []): ?>
  <p>Ei käyttäjiä.</p>
<?php else: ?>
  <div class="taulukko-kehys">
    <table class="taulukko">
      <thead>
        <tr>
          <th>Nimi</th>
          <th>Sähköposti</th>
          <th>Rooli</th>
          <th>Ryhmä</th>
          <th>Toiminnot</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($kayttajat as $kayttaja): ?>
          <tr>
            <td><?= htmlspecialchars($kayttaja['nimi']) ?></td>
            <td><?= htmlspecialchars($kayttaja['sahkoposti']) ?></td>
            <td><?= ROOLIT[$kayttaja['rooli']] ?></td>
            <td><?= htmlspecialchars($kayttaja['ryhma'] ?? '') ?></td>
            <td class="toiminnot">
              <a href="kayttaja.php?id=<?= (int)$kayttaja['id'] ?>">Muokkaa</a>
              <?php if ((int)$kayttaja['id'] !== $_SESSION['kayttaja_id']): ?>
                <form method="post" action="poista_kayttaja.php"
                      onsubmit="return confirm('Poistetaanko tämä käyttäjä?');">
                  <input type="hidden" name="id" value="<?= (int)$kayttaja['id'] ?>">
                  <button type="submit" class="painike-linkki">Poista</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
<?php require __DIR__ . '/osat/alaosa.php'; ?>
