<?php
/**
 * templates/Pages/view.php
 * Expects $page with fields: title, body, published_at, created
 */
 ?>
<div class="page-view">
    <h1><?= h($page->title) ?></h1>
    
    <div class="page-content">
        <?= $page->content ?>
    </div>
    
    <?php if (!empty($page->created)): ?>
        <div class="page-meta">
            <small>Published on <?= h($page->created->format('F j, Y')) ?></small>
        </div>
    <?php endif; ?>
</div>