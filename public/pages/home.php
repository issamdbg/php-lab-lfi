<?php
$pageTitle = 'Overview';
$activeNav = 'Home';
?>
<p class="eyebrow">Knowledge base · Overview</p>
<h1>Welcome to AtlasDocs</h1>
<p class="lead">AtlasDocs is the internal knowledge base for the Atlas Operations team. Runbooks, policies and release notes live here so every engineer can find the right answer in seconds.</p>

<div class="stat-grid">
    <div class="stat">
        <span class="stat__value">4</span>
        <span class="stat__label">Published documents</span>
    </div>
    <div class="stat">
        <span class="stat__value">v2.4.1</span>
        <span class="stat__label">Current release</span>
    </div>
    <div class="stat">
        <span class="stat__value">PHP 8</span>
        <span class="stat__label">Runtime</span>
    </div>
</div>

<h2>How it works</h2>
<p>Every article is a small PHP template stored under <code>pages/</code>. The viewer picks a template using the <code>page</code> query parameter, for example <code>index.php?page=getting-started</code>.</p>

<div class="callout">
    <strong>Tip</strong>
    <p>Bookmark the pages you use most: <a href="index.php?page=getting-started">Getting started</a>, <a href="index.php?page=security">Security</a> and <a href="index.php?page=changelog">Changelog</a>.</p>
</div>

<h2>Recently updated</h2>
<ul class="doc-list">
    <li><a href="index.php?page=security">Security &amp; data handling policy</a><span class="muted">Updated 2 days ago</span></li>
    <li><a href="index.php?page=changelog">Release notes — v2.4.1</a><span class="muted">Updated last week</span></li>
    <li><a href="index.php?page=getting-started">Getting started with AtlasDocs</a><span class="muted">Updated last month</span></li>
</ul>
