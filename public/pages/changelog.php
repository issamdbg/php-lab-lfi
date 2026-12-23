<?php
$pageTitle = 'Changelog';
$activeNav = 'Changelog';
?>
<p class="eyebrow">Knowledge base · Release notes</p>
<h1>Changelog</h1>
<p class="lead">Recent changes to AtlasDocs.</p>

<h2>v2.4.1 <span class="muted small">— current</span></h2>
<ul class="check-list">
    <li>Added a refreshed read-only article layout.</li>
    <li>Improved 404 handling for unknown documents.</li>
    <li>Moved runtime secrets to <code>storage/</code> outside the web root.</li>
    <li><em>Known issue:</em> page name sanitisation still relies on a single-pass replacement. A proper allow-list is planned for v2.5.</li>
</ul>

<h2>v2.4.0</h2>
<ul class="check-list">
    <li>Dynamic document routing through the <code>page</code> parameter.</li>
    <li>New sidebar navigation and breadcrumb path.</li>
</ul>

<h2>v2.3.2</h2>
<ul class="check-list">
    <li>Migrated templates to PHP 8 strict types.</li>
    <li>Removed legacy static HTML exports.</li>
</ul>

<div class="callout">
    <strong>Upgrade notes</strong>
    <p>Run <code>php scripts/reset.php</code> after upgrading to regenerate the per-instance flag.</p>
</div>
