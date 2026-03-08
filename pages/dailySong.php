<?php include("../backend/includes/base.php"); ?>

<main-element welcome>
    <h1 center>-- Daily Song --</h1>
</main-element>

<?php
    // Load database and fetch daily song
    $dbPath = __DIR__ . '/../backend/db/SnakeCitySite.db';
    $db = new SQLite3($dbPath);
    $today = date('yyyy-m-d');
    mt_srand(crc32($today)); // seed using todays date for random song
    $count = $db->querySingle("SELECT COUNT(*) FROM songs");
    $offset = mt_rand(0, $count - 1);
    $result = $db->query("
        SELECT song_name, song_id_spotify, song_id_youtube, release_name
        FROM songs 
        LIMIT 1 OFFSET $offset
    ");
    // CANT REMOVE INFERIOR AND INSTRUMENTAL YET CAUSE OFFSET
    $track = $result->fetchArray(SQLITE3_ASSOC);
    $db->close();

    // Set variables
    if ($track) {
        // css does not like ? and ' so I removed it from the filename.
        $cover = '../assets/SnakeCity/covers/' . htmlspecialchars(str_replace(["'", '?'], '', $track['release_name'])) . '.jpg';
        $spotifyId = $track['song_id_spotify'];
        $youtubeId = $track['song_id_youtube'];
    }
?>

<main-element>
    <?php if ($track): ?>
        <div id="daily">
            <div class="daily-bg" style="background-image: url('<?= $cover ?>');"></div>
            <img src="<?= $cover ?>" alt="Album Cover" class="daily-cover">
            <div class="daily-info">
                <h2 class="daily-title"><?= htmlspecialchars($track['song_name']) ?></h2>
                <p class="daily-album"><?= htmlspecialchars($track['release_name']) ?></p>
            </div>
            <div class="daily-embeds">
                <?php if ($spotifyId): ?>
                    <a href="https://open.spotify.com/track/<?= $spotifyId ?>" target="_blank">Spotify</a>
                    <iframe src="https://open.spotify.com/embed/track/<?= $spotifyId ?>"
                        width="300" height="80" frameborder="0"
                        allowtransparency="true" allow="encrypted-media">
                    </iframe>
                <?php else: ?>
                    <p>No Spotify link available.</p>
                <?php endif; ?>
                <?php if ($youtubeId): ?>
                    <a href="<?= $youtubeId ?>" target="_blank">Youtube</a>
                    <iframe src="https://www.youtube.com/embed/<?= $youtubeId ?>"
                        width="300" height="170" frameborder="0">
                    </iframe>
                <?php else: ?>
                    <p>No YouTube link available.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <p class="error">No track found</p>
    <?php endif; ?>
</main-element>