<section class="page-header">
    <h1><?= htmlspecialchars($category['name']) ?></h1>
    <p class="lead"><?= htmlspecialchars($category['description']) ?></p>
</section>

<aside class="filter-bar">
    <strong>Filter by category:</strong>
    <a href="<?= site_url('studies') ?>" class="filter-link">All</a>
    <?php foreach ($categories as $cat): ?>
        <a href="<?= site_url('studies/category/' . $cat['slug']) ?>" 
           class="filter-link <?= ($cat['slug'] === $category['slug']) ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
    <?php endforeach; ?>
</aside>

<div class="study-list">
    <?php if (empty($studies)): ?>
        <p>No studies in this category yet.</p>
    <?php else: ?>
        <?php foreach ($studies as $study): ?>
        <article class="study-item">
            <div class="study-meta">
                <span class="year"><?= (int)$study['year'] ?></span>
                <span class="venue"><?= htmlspecialchars($study['venue']) ?></span>
            </div>
            <h2><a href="<?= site_url('studies/view/' . $study['id']) ?>"><?= htmlspecialchars($study['title']) ?></a></h2>
            <p class="authors"><?= htmlspecialchars($study['authors']) ?></p>
            <p class="summary"><?= htmlspecialchars($study['summary']) ?></p>
            <a href="<?= site_url('studies/view/' . $study['id']) ?>" class="btn btn-small">View details</a>
        </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
