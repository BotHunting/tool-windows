<?php
  if (!empty($_GET['q'])) {
    switch ($_GET['q']) {
      case 'info':
        phpinfo();
        exit;
      break;
    }
  }

  // ---------------------------------------------------------------
  // Project discovery
  // ---------------------------------------------------------------
  $rootDir   = __DIR__;
  $rootUrl   = rtrim($_SERVER['REQUEST_URI'], '/index.php');
  $rootUrl   = rtrim($rootUrl, '/');

  // Direktori yang di-skip (hidden, tooling, non-projek)
  $skipDirs = ['.', '..', 'node_modules', 'vendor', '.git', '.devin', '.vscode', '.github', '.agents', '.cursor'];

  // File entry point yang dicari, urut prioritas
  $entryCandidates = ['index.html', 'index.php', 'index.htm', 'default.php', 'default.html', 'app.html'];

  // Ekstensi / file yang menandakan sebuah folder adalah "project"
  $projectMarkers = [
    'package.json', 'README.md', 'readme.md', '.git', 'AGENTS.md', 'index.html', 'index.php',
  ];

  $projects = [];

  $dirs = scandir($rootDir);
  if ($dirs === false) {
    $dirs = [];
  }

  foreach ($dirs as $dir) {
    if (in_array($dir, $skipDirs, true)) {
      continue;
    }

    $fullPath = $rootDir . DIRECTORY_SEPARATOR . $dir;

    // Hanya ambil direktori (bukan file)
    if (!is_dir($fullPath)) {
      continue;
    }

    // Cek apakah folder ini layak disebut project
    $isProject = false;
    foreach ($projectMarkers as $marker) {
      if (file_exists($fullPath . DIRECTORY_SEPARATOR . $marker)) {
        $isProject = true;
        break;
      }
    }
    if (!$isProject) {
      continue;
    }

    // Cari entry point terbaik
    $entry = null;
    foreach ($entryCandidates as $candidate) {
      if (file_exists($fullPath . DIRECTORY_SEPARATOR . $candidate)) {
        $entry = $candidate;
        break;
      }
    }

    // Deteksi bahasa/teknologi utama dari file marker
    $tech = detectTech($fullPath);

    // Ambil deskripsi dari README (baris pertama non-header)
    $description = getReadmeSummary($fullPath);

    // Ambil tanggal modifikasi folder
    $mtime = filemtime($fullPath) ?: time();

    $projects[] = [
      'name'        => $dir,
      'path'        => $fullPath,
      'entry'       => $entry,
      'tech'        => $tech,
      'description' => $description,
      'mtime'       => $mtime,
    ];
  }

  // Urutkan: project dengan entry point dulu, lalu berdasarkan tanggal modifikasi terbaru
  usort($projects, function ($a, $b) {
    $ea = $a['entry'] ? 0 : 1;
    $eb = $b['entry'] ? 0 : 1;
    if ($ea !== $eb) {
      return $ea <=> $eb;
    }
    return $b['mtime'] <=> $a['mtime'];
  });

  function detectTech(string $path): string {
    $markers = [
      'package.json'     => 'Node.js',
      'composer.json'    => 'PHP',
      'requirements.txt' => 'Python',
      'Gemfile'          => 'Ruby',
      'go.mod'           => 'Go',
      'Cargo.toml'       => 'Rust',
      'pom.xml'          => 'Java',
      'build.gradle'     => 'Java',
      'pubspec.yaml'     => 'Flutter',
      '.git'             => 'Git',
    ];
    foreach ($markers as $file => $label) {
      if (file_exists($path . DIRECTORY_SEPARATOR . $file)) {
        return $label;
      }
    }
    // Cek flutter/ subdir
    if (is_dir($path . DIRECTORY_SEPARATOR . 'flutter')) {
      return 'Flutter';
    }
    // Cek script/ GAS
    if (is_dir($path . DIRECTORY_SEPARATOR . 'script')) {
      return 'GAS';
    }
    return 'Project';
  }

  function getReadmeSummary(string $path): string {
    foreach (['README.md', 'readme.md', 'README.txt'] as $file) {
      $p = $path . DIRECTORY_SEPARATOR . $file;
      if (file_exists($p) && is_readable($p)) {
        $content = @file_get_contents($p, false, null, 0, 4096);
        if ($content === false) {
          continue;
        }
        $lines = preg_split('/\r\n|\r|\n/', $content);
        foreach ($lines as $line) {
          $line = trim($line);
          if ($line === '' || $line[0] === '#' || $line[0] === '!' || $line[0] === '[') {
            continue;
          }
          // Buang badge markdown
          $line = preg_replace('/!\[[^\]]*\]\([^)]*\)/', '', $line);
          $line = preg_replace('/\[([^\]]*)\]\([^)]*\)/', '$1', $line);
          $line = trim($line);
          if ($line !== '') {
            // Batasi panjang
            if (mb_strlen($line) > 160) {
              $line = mb_substr($line, 0, 157) . '...';
            }
            return $line;
          }
        }
      }
    }
    return '';
  }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects — Laragon</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #0f1115;
      --bg-elev: #161a22;
      --bg-card: #1b202b;
      --border: #262d3a;
      --text: #e6e9ef;
      --text-dim: #8b93a7;
      --accent: #5b8cff;
      --accent-hover: #7ba1ff;
      --green: #3fb950;
      --orange: #d29922;
      --radius: 14px;
    }

    * { box-sizing: border-box; }

    html, body { height: 100%; }

    body {
      margin: 0;
      padding: 0;
      background: var(--bg);
      color: var(--text);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      font-weight: 400;
      -webkit-font-smoothing: antialiased;
    }

    /* Subtle grid background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
      background-size: 40px 40px;
      pointer-events: none;
      z-index: 0;
    }

    .wrap {
      position: relative;
      z-index: 1;
      max-width: 1200px;
      margin: 0 auto;
      padding: 48px 24px 80px;
    }

    header {
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
      margin-bottom: 32px;
    }

    .brand h1 {
      margin: 0;
      font-size: 32px;
      font-weight: 700;
      letter-spacing: -0.5px;
    }

    .brand h1 span {
      color: var(--accent);
    }

    .brand p {
      margin: 6px 0 0;
      color: var(--text-dim);
      font-size: 14px;
    }

    .meta {
      text-align: right;
      font-size: 12px;
      color: var(--text-dim);
      font-family: 'JetBrains Mono', monospace;
    }

    .meta a {
      color: var(--accent);
      text-decoration: none;
    }
    .meta a:hover { text-decoration: underline; }

    /* Toolbar */
    .toolbar {
      display: flex;
      gap: 12px;
      align-items: center;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .search {
      flex: 1;
      min-width: 220px;
      position: relative;
    }

    .search input {
      width: 100%;
      padding: 12px 16px 12px 40px;
      background: var(--bg-elev);
      border: 1px solid var(--border);
      border-radius: 10px;
      color: var(--text);
      font-size: 14px;
      font-family: inherit;
      outline: none;
      transition: border-color 0.15s, box-shadow 0.15s;
    }

    .search input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(91, 140, 255, 0.15);
    }

    .search input::placeholder { color: var(--text-dim); }

    .search svg {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      width: 16px;
      height: 16px;
      color: var(--text-dim);
      pointer-events: none;
    }

    .count {
      font-size: 13px;
      color: var(--text-dim);
      font-family: 'JetBrains Mono', monospace;
      white-space: nowrap;
    }

    /* Grid */
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 16px;
    }

    .card {
      display: flex;
      flex-direction: column;
      gap: 10px;
      padding: 20px;
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      text-decoration: none;
      color: var(--text);
      transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--accent), transparent);
      opacity: 0;
      transition: opacity 0.15s;
    }

    .card:hover {
      transform: translateY(-3px);
      border-color: var(--accent);
      box-shadow: 0 12px 32px rgba(0,0,0,0.35);
    }
    .card:hover::before { opacity: 1; }

    .card-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
    }

    .card-name {
      font-size: 17px;
      font-weight: 600;
      letter-spacing: -0.2px;
      word-break: break-word;
    }

    .badge {
      flex-shrink: 0;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 500;
      font-family: 'JetBrains Mono', monospace;
      background: rgba(91, 140, 255, 0.12);
      color: var(--accent-hover);
      border: 1px solid rgba(91, 140, 255, 0.25);
    }

    .card-desc {
      font-size: 13px;
      color: var(--text-dim);
      line-height: 1.5;
      min-height: 20px;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: display;
      overflow: hidden;
    }

    .card-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
      padding-top: 8px;
      border-top: 1px solid var(--border);
      font-size: 11px;
      color: var(--text-dim);
      font-family: 'JetBrains Mono', monospace;
    }

    .entry-tag {
      color: var(--green);
    }
    .no-entry {
      color: var(--orange);
    }

    .arrow {
      color: var(--accent);
      transition: transform 0.15s;
    }
    .card:hover .arrow { transform: translateX(3px); }

    .empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 64px 24px;
      color: var(--text-dim);
    }

    .empty h3 { margin: 0 0 8px; color: var(--text); font-weight: 600; }

    /* Responsive */
    @media (max-width: 640px) {
      .wrap { padding: 32px 16px 64px; }
      .brand h1 { font-size: 26px; }
      .meta { text-align: left; }
      header { flex-direction: column; align-items: flex-start; }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <div class="brand">
        <h1>Project<span>Hub</span></h1>
        <p><?php echo count($projects); ?> project ditemukan di <code style="font-family:'JetBrains Mono',monospace;font-size:13px;background:var(--bg-elev);padding:2px 6px;border-radius:4px;"><?php echo htmlspecialchars($rootDir); ?></code></p>
      </div>
      <div class="meta">
        <?php print($_SERVER['SERVER_SOFTWARE']); ?><br>
        PHP <?php print phpversion(); ?> ·
        <a href="/?q=info">phpinfo()</a>
      </div>
    </header>

    <div class="toolbar">
      <div class="search">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input type="text" id="search" placeholder="Cari project..." autocomplete="off" autofocus>
      </div>
      <div class="count" id="count"></div>
    </div>

    <div class="grid" id="grid">
      <?php foreach ($projects as $p):
        $href = $p['entry'] ? $rootUrl . '/' . rawurlencode($p['name']) . '/' . $p['entry'] : null;
        $dateStr = date('d M Y', $p['mtime']);
      ?>
        <?php if ($href): ?>
          <a class="card" href="<?php echo htmlspecialchars($href); ?>" data-name="<?php echo htmlspecialchars(strtolower($p['name'])); ?>" data-desc="<?php echo htmlspecialchars(strtolower($p['description'])); ?>">
        <?php else: ?>
          <div class="card" data-name="<?php echo htmlspecialchars(strtolower($p['name'])); ?>" data-desc="<?php echo htmlspecialchars(strtolower($p['description'])); ?>" style="cursor:default;">
        <?php endif; ?>

          <div class="card-head">
            <div class="card-name"><?php echo htmlspecialchars($p['name']); ?></div>
            <span class="badge"><?php echo htmlspecialchars($p['tech']); ?></span>
          </div>

          <div class="card-desc"><?php echo htmlspecialchars($p['description'] ?: '—'); ?></div>

          <div class="card-foot">
            <span>
              <?php if ($p['entry']): ?>
                <span class="entry-tag">● <?php echo htmlspecialchars($p['entry']); ?></span>
              <?php else: ?>
                <span class="no-entry">○ no entry</span>
              <?php endif; ?>
            </span>
            <span><?php echo $dateStr; ?></span>
          </div>

          <?php if ($href): ?>
            <div style="position:absolute;top:20px;right:20px;color:var(--accent);opacity:0;transition:opacity 0.15s;" class="arrow-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>
          <?php endif; ?>

        <?php if ($href): ?>
          </a>
        <?php else: ?>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>

      <div class="empty" id="empty" style="display:none;">
        <h3>Tidak ada project cocok</h3>
        <p>Coba kata kunci lain.</p>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const search = document.getElementById('search');
      const grid = document.getElementById('grid');
      const empty = document.getElementById('empty');
      const count = document.getElementById('count');
      const cards = Array.from(grid.querySelectorAll('.card'));
      const total = cards.length;

      function updateCount(visible) {
        count.textContent = visible + ' / ' + total + ' project';
      }

      updateCount(total);

      search.addEventListener('input', function () {
        const q = search.value.trim().toLowerCase();
        let visible = 0;

        cards.forEach(function (card) {
          const name = card.getAttribute('data-name') || '';
          const desc = card.getAttribute('data-desc') || '';
          const match = !q || name.includes(q) || desc.includes(q);
          card.style.display = match ? '' : 'none';
          if (match) visible++;
        });

        empty.style.display = visible === 0 ? 'block' : 'none';
        updateCount(visible);
      });
    })();
  </script>
</body>
</html>
