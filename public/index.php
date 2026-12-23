<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$requested = (string) ($_GET['page'] ?? 'home');

/*
 * VULNERABLE CODE — Aegis Lab 02
 * ------------------------------------------------------------------
 * The page name comes straight from the query string. A single-pass
 * str_replace() is used as "protection", then the result is appended to
 * the pages/ directory and passed to include().
 *
 *  - The filter is non-recursive: "....//" collapses into "../" once.
 *  - No allow-list and no realpath() confinement are applied.
 *  - include() renders a non-PHP file (storage/flag.php) as plain text.
 */
$filtered = str_replace(['../', '..\\'], '', $requested);
$template = __DIR__ . '/pages/' . $filtered . '.php';

$pageTitle = 'Knowledge Base';
$activeNav = '';
$content = '';
$status = 200;

if (is_file($template)) {
    ob_start();
    include $template;
    $content = (string) ob_get_clean();
} else {
    $status = 404;
    $content = '<div class="empty">'
        . '<p class="eyebrow">404</p>'
        . '<h2>Document not found</h2>'
        . '<p>The page you requested is not part of the knowledge base. '
        . 'Try the navigation on the left.</p>'
        . '</div>';
}

http_response_code($status);

$nav = [
    'Home' => 'index.php?page=home',
    'Getting started' => 'index.php?page=getting-started',
    'Security' => 'index.php?page=security',
    'Changelog' => 'index.php?page=changelog',
];

$sidebar = [
    ['home', 'Overview', 'Workspace home'],
    ['getting-started', 'Getting started', 'First steps'],
    ['security', 'Security', 'Access & data policy'],
    ['changelog', 'Changelog', 'Release notes'],
];

page_header($pageTitle, $nav, $activeNav);
?>
<div class="docs-layout">
    <aside class="doc-nav card" aria-label="Documents">
        <p class="eyebrow">Documents</p>
        <?php foreach ($sidebar as [$slug, $label, $desc]): ?>
            <a class="doc-nav__item<?= basename($filtered) === $slug ? ' is-active' : '' ?>" href="index.php?page=<?= e($slug) ?>">
                <span class="doc-nav__label"><?= e($label) ?></span>
                <span class="doc-nav__desc"><?= e($desc) ?></span>
            </a>
        <?php endforeach; ?>
        <div class="doc-nav__foot muted small">
            <span class="dot"></span> 4 documents · v2.4.1
        </div>
    </aside>

    <article class="card article">
        <div class="article__bar">
            <span class="muted small">atlasdocs / pages / <code><?= e($filtered) ?>.php</code></span>
            <span class="badge">read-only</span>
        </div>
        <div class="article__body">
            <?= $content ?>
        </div>
    </article>
</div>

<?php
render_lab_panel([
    'objective' => 'The flag is stored in a file outside the public web root '
        . '(<code>storage/flag.php</code>, relative to the application root). '
        . 'The documentation viewer loads pages from disk using your '
        . '<code>page</code> parameter. Make the application include the flag file and '
        . 'recover a valid <code>FLAG{lfi_…}</code> value.<br><br>'
        . '<em>Note: the naive filter removes one pass of <code>../</code>. '
        . 'Think about how that transformation can be defeated.</em>',
    'hints' => [
        'Open a document and look at the URL: <code>index.php?page=getting-started</code>. The page name is glued to <code>pages/</code> and <code>.php</code> before being included.',
        'The developer strips <code>../</code> with a single <code>str_replace()</code>. What happens to <code>....//</code> after one pass of that replacement?',
        'From <code>public/pages/</code> you need to climb two directories to reach the application root, then enter <code>storage/flag</code> — the <code>.php</code> suffix is appended for you: <code>....//....//storage/flag</code>.',
    ],
]);
page_footer();
