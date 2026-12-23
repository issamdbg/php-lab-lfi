<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

$submitted = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitted = trim((string) ($_POST['flag'] ?? ''));

    if (Flag::verify($submitted)) {
        $result = ['ok' => true, 'message' => 'Correct flag — challenge solved. Well done!'];
    } else {
        $result = ['ok' => false, 'message' => 'Incorrect flag. Keep digging — the expected flag is generated dynamically for this instance.'];
    }
}

page_header('Submit flag', ['Home' => 'index.php?page=home'], '');
?>
<section class="narrow">
    <div class="card">
        <div class="card__head">
            <div>
                <p class="eyebrow">Flag verification</p>
                <h1 class="card__title">Submit your flag</h1>
            </div>
            <span class="lab-chip">AEGIS LAB · <?= e(LAB_CODE) ?> · LFI</span>
        </div>
        <div class="card__body">
            <?php if ($result !== null): ?>
                <div class="alert <?= $result['ok'] ? 'alert--ok' : 'alert--err' ?>" role="status">
                    <strong><?= $result['ok'] ? 'Accepted' : 'Rejected' ?>.</strong>
                    <?= e($result['message']) ?>
                </div>
            <?php endif; ?>

            <form class="stack" method="post" action="submit.php">
                <div class="field">
                    <label for="flag">Flag</label>
                    <input class="input" id="flag" name="flag" type="text" value="<?= e($submitted) ?>"
                           placeholder="FLAG{lfi_...}" autocomplete="off" spellcheck="false" required autofocus>
                </div>
                <div class="form-actions">
                    <button class="btn btn--primary" type="submit">Verify flag</button>
                    <a class="btn btn--ghost" href="index.php?page=home">Back to AtlasDocs</a>
                </div>
            </form>
        </div>
    </div>
</section>
<?php
page_footer();
