<section class="hero">
    <h1>Target Locking Studies</h1>
    <p class="lead">
        Exploring how humans and systems lock onto targets — from moving cursors and gaze interaction 
        to expert surgeons and combat pilots.
    </p>
    <p>
        <a href="<?= site_url('studies') ?>" class="btn btn-primary">Browse All Studies</a>
        <a href="<?= site_url('about') ?>" class="btn btn-secondary">About this project</a>
    </p>
</section>

<section class="stats-bar">
    <div class="stat">
        <span class="stat-number"><?= (int)$stats['total_studies'] ?></span>
        <span class="stat-label">Studies</span>
    </div>
    <div class="stat">
        <span class="stat-number"><?= (int)$stats['total_categories'] ?></span>
        <span class="stat-label">Categories</span>
    </div>
    <div class="stat">
        <span class="stat-number"><?= (int)$stats['featured_count'] ?></span>
        <span class="stat-label">Featured</span>
    </div>
</section>

<section class="featured">
    <h2>Featured Research</h2>
    <div class="card-grid">
        <?php foreach ($featured_studies as $study): ?>
        <article class="card">
            <div class="card-meta">
                <span class="badge"><?= htmlspecialchars(ucfirst($study['category_slug'])) ?></span>
                <span class="year"><?= (int)$study['year'] ?></span>
            </div>
            <h3><a href="<?= site_url('studies/view/' . $study['id']) ?>"><?= htmlspecialchars($study['title']) ?></a></h3>
            <p class="authors"><?= htmlspecialchars($study['authors']) ?></p>
            <p class="summary"><?= htmlspecialchars(strlen($study['summary']) > 160 ? substr($study['summary'], 0, 157) . '…' : $study['summary']) ?></p>
            <a href="<?= site_url('studies/view/' . $study['id']) ?>" class="card-link">Read more →</a>
        </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="categories">
    <h2>Research Categories</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
        <a href="<?= site_url('studies/category/' . $cat['slug']) ?>" class="category-card">
            <h3><?= htmlspecialchars($cat['name']) ?></h3>
            <p><?= htmlspecialchars($cat['description']) ?></p>
        </a>
        <?php endforeach; ?>
    </div>
</section>
