<?php include("../backend/includes/base.php"); ?>

<main-element welcome>
    <h1 center>-- Lyrics --</h1>
</main-element>

<?php
$db = new PDO('sqlite:../backend/db/SnakeCitySite.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$results = $db->query('
    SELECT song_name, song_id_spotify, song_id_youtube, release_name, lyrics_formatted
    FROM songs
    WHERE inferior != 1 AND instrumental != 1
')->fetchAll(PDO::FETCH_ASSOC);
?>

<main-element>

<select id="colPicker">
  <option value="1">1 column</option>
  <option value="2">2 columns</option>
  <option value="3">3 columns</option>
  <option value="4" selected>4 columns</option>
  <option value="5">5 columns</option>
</select>

<select id="textAlignPicker">
  <option value="left">Left</option>
  <option value="center">Center</option>
</select>

<script>
  document.getElementById('colPicker').addEventListener('change', function() {
    const pct = `calc(${100 / this.value}% - 1em)`;
    document.querySelectorAll('.lyrics-child').forEach(el => {
      el.style.flexBasis = pct;
    });
  });
  document.getElementById('textAlignPicker').addEventListener('change', function() {
    document.querySelectorAll('.lyrics-child').forEach(el => {
      el.style.textAlign = this.value;
    });
  });
</script>

</main-element>

<div class="lyrics-parent">
<?php foreach ($results as $row): ?>

    <div class="lyrics-child">
        <h2 center><?= htmlspecialchars($row['song_name']) ?></h2>
        <h2 center style="color: gray"><?= htmlspecialchars($row['release_name']) ?></h2>
        <?php
        $lyrics = str_replace('|', "\n", $row['lyrics_formatted']); // Replace | with newline
        $lyrics = preg_replace('/\[[^\]]*\]/', "", $lyrics); // Remove bracketed content
        ?>
        <p><?= nl2br(htmlspecialchars($lyrics)) ?></p>
    </div>

<?php endforeach; ?>
</div>