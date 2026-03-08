<?php include("../backend/includes/base.php"); ?>

<main-element welcome>
    <h1 center>-- Songs --</h1>
</main-element>

<?php
$db = new PDO('sqlite:../backend/db/SnakeCitySite.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$results = $db->query('SELECT song_sequence, song_name, song_duration, song_id_spotify, song_id_youtube, instrumental, inferior, remix, snakecity_song, features, release_name FROM songs')->fetchAll(PDO::FETCH_ASSOC);
$columns = !empty($results) ? array_keys($results[0]) : [];
?>

<style>
  table { border-collapse: collapse; width: 100%; }
  th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  th { background: #f4f4f4; }
  .hidden { display: none; }
  #controls { margin-bottom: 12px; }
  .search-row input { width: 100%; box-sizing: border-box; }
</style>
</head>
<body>

<div id="controls">
  <strong>Show/Hide Columns:</strong><br>
  <?php foreach ($columns as $i => $col): ?>
    <label>
      <input type="checkbox" class="col-toggle" data-col="<?= $i ?>" checked>
      <?= htmlspecialchars($col) ?>
    </label>
  <?php endforeach; ?>
</div>

<table id="data-table">
  <thead>
    <tr>
      <?php foreach ($columns as $i => $col): ?>
        <th class="col-<?= $i ?>"><?= htmlspecialchars($col) ?></th>
      <?php endforeach; ?>
    </tr>
    <tr class="search-row">
      <?php foreach ($columns as $i => $col): ?>
        <th class="col-<?= $i ?>">
          <input type="text" placeholder="Search..." data-col="<?= $i ?>">
        </th>
      <?php endforeach; ?>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($results as $row): ?>
      <tr>
        <?php foreach (array_values($row) as $i => $val): ?>
          <td class="col-<?= $i ?>"><?= htmlspecialchars($val ?? '') ?></td>
        <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<script>
// Column toggle
document.querySelectorAll('.col-toggle').forEach(cb => {
  cb.addEventListener('change', function() {
    const col = this.dataset.col;
    document.querySelectorAll(`.col-${col}`).forEach(el => {
      el.classList.toggle('hidden', !this.checked);
    });
  });
});

// Per-column search
document.querySelectorAll('.search-row input').forEach(input => {
  input.addEventListener('input', filterTable);
});

function filterTable() {
  const filters = {};
  document.querySelectorAll('.search-row input').forEach(input => {
    filters[input.dataset.col] = input.value.toLowerCase();
  });

  document.querySelectorAll('#data-table tbody tr').forEach(row => {
    const cells = row.querySelectorAll('td');
    const visible = Object.entries(filters).every(([col, term]) => {
      if (!term) return true;
      return cells[col]?.textContent.toLowerCase().includes(term);
    });
    row.style.display = visible ? '' : 'none';
  });
}
</script>

<main-element>test</main-element>