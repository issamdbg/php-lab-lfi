# Remediation — Aegis Lab 02 · Local File Inclusion

This document explains the root cause, shows the vulnerable-vs-fixed code, and lists the controls and regression tests that prevent the bug from returning.

---

## 1. Root cause

`public/index.php` passes attacker-controlled input to `include()`:

```php
$filtered = str_replace(['../', '..\\'], '', $requested);
$template = __DIR__ . '/pages/' . $filtered . '.php';
include $template;
```

| Failure | Consequence |
|---|---|
| Blacklist instead of allow-list | Unknown payloads are accepted unless they literally match `../` or `..\` |
| Single-pass replacement | `....//` → `../`; nested and encoded variants survive |
| No canonicalisation | The resolved path is never compared against the pages directory |
| Secrets adjacent to include paths | `storage/flag.php` becomes reachable via traversal |

The vulnerability is **not** that the flag lacks PHP tags — it is that user input controls which file the interpreter loads.

---

## 2. Vulnerable vs fixed code

### Vulnerable (`public/index.php`)

```php
$requested = (string) ($_GET['page'] ?? 'home');

// VULNERABLE: non-recursive blacklist + unconfined include()
$filtered = str_replace(['../', '..\\'], '', $requested);
$template = __DIR__ . '/pages/' . $filtered . '.php';

if (is_file($template)) {
    ob_start();
    include $template;
    $content = (string) ob_get_clean();
} else {
    http_response_code(404);
    $content = '<div class="empty">Document not found</div>';
}
```

### Fixed — Option A: server-side allow-list (recommended)

```php
$pages = [
    'home'            => 'Overview',
    'getting-started' => 'Getting started',
    'security'        => 'Security',
    'changelog'       => 'Changelog',
];

$slug = (string) ($_GET['page'] ?? 'home');
$template = null;

if (isset($pages[$slug])) {
    $template = __DIR__ . '/pages/' . $slug . '.php';
}

if ($template === null || !is_file($template)) {
    http_response_code(404);
    $content = '<div class="empty">Document not found</div>';
} else {
    ob_start();
    include $template;
    $content = (string) ob_get_clean();
}
```

Why it works:

- Only four hardcoded slugs can ever reach `include()`.
- The file path is built exclusively from server-side data; the request parameter is used only as an **array key**.
- New pages require a code change and review — the allow-list cannot be "bypassed" with encoding tricks.

### Fixed — Option B: canonical confinement (when dynamic filenames are unavoidable)

```php
$pagesDir = realpath(__DIR__ . '/pages');
$candidate = __DIR__ . '/pages/' . basename((string) ($_GET['page'] ?? 'home')) . '.php';
$resolved = realpath($candidate);

if ($pagesDir === false || $resolved === false
    || !str_starts_with($resolved, $pagesDir . DIRECTORY_SEPARATOR)
    || !is_file($resolved)) {
    http_response_code(404);
    exit('Document not found');
}

include $resolved;
```

Why it works:

- `basename()` discards every directory component and null byte.
- `realpath()` resolves `..`, symlinks, and mixed separators to a canonical absolute path.
- The prefix check ensures the final file is inside `pages/`.

> **Note:** `realpath()` returns `false` for files that do not exist, so the existence check is folded into the same guard. Use a trailing directory separator in the prefix comparison to avoid sibling-prefix confusion (`pages-evil/` vs `pages/`).

---

## 3. Defence in depth

Even with a correct include guard, apply layered controls:

1. **Keep secrets out of loadable code paths.** No credentials or flags inside `pages/` or under the document root. Environment variables or a secrets manager are better than files next to templates.
2. **Never pair user input with `include`/`require`.** If templating is needed, use a logic-less template engine with auto-escaping (Twig, Blade) and fixed template names.
3. **PHP runtime hardening** (`php.ini`):
   ```ini
   allow_url_include = Off
   allow_url_fopen = Off
   open_basedir = "/app/public:/app/src:/app/storage"
   display_errors = Off
   log_errors = On
   ```
   `open_basedir` limits the blast radius if another include bug appears; it is a mitigation, not a substitute for fixing the code.
4. **Least privilege.** The web worker should run as an unprivileged user and only be able to read the files it needs.
5. **WAF / input validation at the edge** can drop obvious traversal payloads, but must never be the only defence (encodings and parser differences bypass signature rules).
6. **Logging & alerting.** Log the raw `page` parameter for any request that returns 404 or contains `.`/`/`/`%2e`/`%2f`/`php://`. Alert on clusters of such requests from one source.

---

## 4. Regression tests to keep

Add these cases to the automated suite (`tests/e2e.py` already covers the first two indirectly):

| Request | Expected |
|---|---|
| `GET /?page=home` | `200`, Overview rendered |
| `GET /?page=....//....//storage/flag` | `404`, no `FLAG{` in body |
| `GET /?page=..%2F..%2Fstorage%2Fflag` | `404`, no flag |
| `GET /?page=..\\..\\storage\\flag` | `404`, no flag |
| `GET /?page=php://filter/convert.base64-encode/resource=../storage/flag` | `404`, no flag |
| `GET /?page=/etc/passwd` | `404`, no `root:` in body |
| `GET /?page=home%00` | `404` |

If symlinks are allowed inside `pages/`, add a test ensuring a symlink pointing outside the directory is rejected by the `realpath()` guard.

---

## 5. Verification checklist

- [ ] No request parameter reaches `include`, `require`, `file_get_contents`, `readfile`, or `fopen` without an allow-list or canonical-path check.
- [ ] `php -l` passes on every source file and the E2E suite passes.
- [ ] `allow_url_include=Off`, `display_errors=Off`, and `open_basedir` are set in the production `php.ini`.
- [ ] Runtime secrets live outside the web root and outside template directories.
- [ ] Container runs as non-root (`USER www-data`) and binds to `127.0.0.1` on the host.
- [ ] Access logs and 404 spikes containing traversal patterns trigger an alert.

---

## 6. References

- OWASP — *Path Traversal* and *File Inclusion* prevention cheat sheets
- OWASP Top 10:2021 — A01 Broken Access Control, A03 Injection
- CWE-98, CWE-22, CWE-23
- PHP Manual — `realpath()`, `basename()`, `open_basedir`, `allow_url_include`
