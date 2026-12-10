<?= doctype('html5') ?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? htmlspecialchars($title) . ' — ' : '' ?><?= htmlspecialchars($site_name) ?></title>
    <meta name="description" content="Catalog of research studies on target locking, moving target selection, gaze interaction, and related human performance topics.">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="brand">
                <a href="<?= site_url() ?>">
                    <span class="logo-mark">◎</span>
                    <span class="logo-text"><?= htmlspecialchars($site_name) ?></span>
                </a>
                <p class="tagline"><?= htmlspecialchars($site_tagline) ?></p>
            </div>
            <nav class="main-nav">
                <a href="<?= site_url() ?>" class="<?= (uri_string() == '' || uri_string() == 'home' || uri_string() == 'home/index') ? 'active' : '' ?>">Home</a>
                <a href="<?= site_url('studies') ?>" class="<?= (strpos(uri_string(), 'studies') === 0) ? 'active' : '' ?>">Studies</a>
                <a href="<?= site_url('about') ?>" class="<?= (uri_string() == 'about' || uri_string() == 'home/about') ? 'active' : '' ?>">About</a>
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>Target Locking Studies — Educational catalog built with classic CodeIgniter-style architecture.</p>
            <p class="small">Data drawn from published HCI, ergonomics, aviation, and surgical research. For demonstration purposes.</p>
        </div>
    </footer>
</body>
</html>
