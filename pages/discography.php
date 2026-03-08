<?php include("../backend/includes/base.php"); ?>

<main-element welcome>
    <h1 center>-- Discography --</h1>
</main-element>

<?php
$dbPath = __DIR__ . '/../backend/db/SnakeCitySite.db';
$db = new SQLite3($dbPath);
$result = $db->query("
    SELECT release_name, release_type, release_id_spotify, release_id_youtube, release_date
    FROM releases
");

$releases = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $releases[] = $row;
}
$db->close();
?>

<main-element>
    <div class="discography">
        <?php foreach ($releases as $release): ?>
            <div class="release">
                <p><strong>Name:</strong> <?= htmlspecialchars($release['release_name']) ?></p>
                <p><strong>Type:</strong> <?= htmlspecialchars($release['release_type']) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($release['release_date']) ?></p>
                <p><strong>Spotify ID:</strong> <?= htmlspecialchars($release['release_id_spotify']) ?></p>
                <p><strong>YouTube ID:</strong> <?= htmlspecialchars($release['release_id_youtube']) ?></p>
                <img class="bg" src="/../assets/SnakeCity/covers/<?= htmlspecialchars(str_replace(["'", '?'], '', $release['release_name'])) ?>.jpg">            </div>
        <?php endforeach; ?>
    </div>
</main-element>