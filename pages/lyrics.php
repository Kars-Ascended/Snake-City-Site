<?php include("../backend/includes/base.php"); ?>

<main-element>
    <h1 center>-- Lyrics --</h1>
</main-element>

<?php
$db = new PDO('sqlite:../backend/db/SnakeCitySite.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$results = $db->query('
    SELECT song_name, song_id_spotify, song_id_youtube, release_name, lyrics
    FROM songs
    WHERE inferior != 1 AND instrumental != 1
')->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="lyrics-parent">
<?php foreach ($results as $row): ?>

    <div class="lyrics-child">
        <h2 center><?= htmlspecialchars($row['song_name']) ?></h2>
        <h2 center style="color: gray"><?= htmlspecialchars($row['release_name']) ?></h2>
        <?php
        $lyrics = str_replace('|', "\n", $row['lyrics']); // Replace | with newline
        $lyrics = preg_replace('/\[[^\]]*\]/', "", $lyrics); // Remove bracketed content
        ?>
        <p><?= nl2br(htmlspecialchars($lyrics)) ?></p>
    </div>

<?php endforeach; ?>
</div>