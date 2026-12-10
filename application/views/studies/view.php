<article class="study-detail">
    <div class="study-meta">
        <span class="badge"><?= htmlspecialchars(ucfirst($study['category_slug'])) ?></span>
        <span class="year"><?= (int)$study['year'] ?></span>
        <span class="venue"><?= htmlspecialchars($study['venue']) ?></span>
    </div>
    
    <h1><?= htmlspecialchars($study['title']) ?></h1>
    <p class="authors"><?= htmlspecialchars($study['authors']) ?></p>
    
    <section class="summary-block">
        <h2>Summary</h2>
        <p><?= htmlspecialchars($study['summary']) ?></p>
    </section>
    
    <?php if (!empty($study['key_findings'])): ?>
    <section class="findings-block">
        <h2>Key Findings</h2>
        <ul>
            <?php foreach ($study['key_findings'] as $finding): ?>
                <li><?= htmlspecialchars($finding) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>
    
    <p class="back-link">
        <a href="<?= site_url('studies') ?>">← Back to all studies</a>
        &nbsp;|&nbsp;
        <a href="<?= site_url('studies/category/' . $study['category_slug']) ?>">More in <?= htmlspecialchars(ucfirst($study['category_slug'])) ?></a>
    </p>
</article>

<?php if (!empty($related)): ?>
<section class="related-studies">
    <h2>Related Studies</h2>
    <div class="card-grid">
        <?php foreach ($related as $rel): ?>
        <article class="card">
            <div class="card-meta">
                <span class="year"><?= (int)$rel['year'] ?></span>
            </div>
            <h3><a href="<?= site_url('studies/view/' . $rel['id']) ?>"><?= htmlspecialchars($rel['title']) ?></a></h3>
            <p class="authors"><?= htmlspecialchars($rel['authors']) ?></p>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
