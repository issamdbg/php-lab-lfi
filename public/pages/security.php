<?php
$pageTitle = 'Security';
$activeNav = 'Security';
?>
<p class="eyebrow">Knowledge base · Security</p>
<h1>Security &amp; data handling</h1>
<p class="lead">How the Atlas Operations team classifies, stores and shares information.</p>

<h2>Data classification</h2>
<table class="data">
    <thead>
        <tr><th>Class</th><th>Examples</th><th>Handling</th></tr>
    </thead>
    <tbody>
        <tr><td><span class="badge">Public</span></td><td>Release notes, onboarding guides</td><td>Open to everyone</td></tr>
        <tr><td><span class="badge">Internal</span></td><td>Runbooks, architecture docs</td><td>Employees only</td></tr>
        <tr><td><span class="badge badge--accent">Restricted</span></td><td>Runtime secrets, flags</td><td>Storage directory only — never under <code>public/</code></td></tr>
    </tbody>
</table>

<h2>Storage layout</h2>
<p>Runtime files are written outside the document root so they can never be requested directly over HTTP:</p>
<pre><code>php-lab-lfi/
├── public/          ← web root (only this directory is served)
└── storage/         ← generated at runtime, not web-accessible
    └── flag.php     ← the per-instance lab flag</code></pre>

<h2>Incident reporting</h2>
<p>Report suspected exposure of restricted data to the security team immediately. Include the URL, timestamp and any data you observed.</p>

<div class="callout callout--warn">
    <strong>Reminder</strong>
    <p>This application is deliberately vulnerable for training. It must only be run locally on <code>127.0.0.1</code>.</p>
</div>
