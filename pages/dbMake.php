<?php include("../backend/includes/base.php"); ?>

<main-element>
    <?php
    $excelFile = __DIR__ . '/../backend/db/SnakeCitySite DB.xlsx';
    $dbFile    = __DIR__ . '/../backend/db/SnakeCitySite.db';

    if (isset($_GET['convert'])) {
        // make sure the database folder is writable by the web server/user
        $dbDir = dirname($dbFile);
        if (!is_dir($dbDir) || !is_writable($dbDir)) {
            echo 'Error: directory ' . htmlspecialchars($dbDir) . ' is not writable.';
            exit;
        }

        // if a previous database exists, try to remove or fix permissions
        if (file_exists($dbFile)) {
            if (!is_writable($dbFile)) {
                @chmod($dbFile, 0666);
            }
            @unlink($dbFile); // start fresh - prevents readonly issues
        }

        $py = <<<PYTHON
    import sys, re, pandas as pd, sqlite3

    xlsx, db = sys.argv[1], sys.argv[2]
    sheets = pd.read_excel(xlsx, sheet_name=None)
    conn = sqlite3.connect(db)

    for name, df in sheets.items():
        df.columns = [re.sub(r'\W+', '_', c.strip()).lower().strip('_') for c in df.columns]
        table = re.sub(r'\W+', '_', name.strip()).lower().strip('_')
        df.to_sql(table, conn, if_exists='replace', index=False)

    conn.close()
    PYTHON;

        $pyFile = sys_get_temp_dir() . '/xl_convert.py';
        file_put_contents($pyFile, $py);

        $cmd    = 'python3 ' . escapeshellarg($pyFile) . ' ' . escapeshellarg($excelFile) . ' ' . escapeshellarg($dbFile) . ' 2>&1';
        $output = shell_exec($cmd);

        if (file_exists($dbFile) && filesize($dbFile) > 0) {
            echo 'Done! Database written to: ' . $dbFile;
        } else {
            echo 'Error:<br><pre>' . htmlspecialchars($output) . '</pre>';
        }
    } else {
        echo '<a href="?convert=1">Convert Excel to SQLite</a>';
    }
    ?>
</main-element>