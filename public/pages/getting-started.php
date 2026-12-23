<?php
$pageTitle = 'Getting started';
$activeNav = 'Getting started';
?>
<p class="eyebrow">Knowledge base · Getting started</p>
<h1>Getting started</h1>
<p class="lead">Everything you need to publish and maintain documentation in AtlasDocs.</p>

<h2>1. Browse the library</h2>
<p>Use the sidebar to open a document. Each document lives as its own PHP template in <code>pages/</code>, so teams can version content alongside code.</p>

<h2>2. Page routing</h2>
<p>The viewer resolves the <code>page</code> parameter relative to <code>pages/</code>:</p>
<pre><code>index.php?page=getting-started   →   pages/getting-started.php</code></pre>
<p>Unknown pages return a friendly 404 while keeping the navigation intact.</p>

<h2>3. Writing guidelines</h2>
<ul class="check-list">
    <li>Keep one topic per page and start with a one-sentence summary.</li>
    <li>Prefer concrete commands and examples over abstract descriptions.</li>
    <li>Link related documents instead of duplicating content.</li>
    <li>Never store credentials or secrets in documentation pages.</li>
</ul>

<div class="callout">
    <strong>Maintainer note</strong>
    <p>Secrets belong in the <code>storage/</code> directory outside the public web root, never under <code>public/</code>. The operations bot writes runtime secrets there automatically.</p>
</div>

<h2>4. Review process</h2>
<p>Every change is reviewed by a second engineer and deployed through the standard pipeline. Contact <code>#atlas-docs</code> for access requests.</p>
