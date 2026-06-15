<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$ucionica = new Ucionica();
$greska = '';
$uspeh = '';
$izmena = null;

if (isset($_GET['obrisi'])) {
    if ($ucionica->delete((int)$_GET['obrisi'])) {
        $uspeh = 'Učionica je uspešno obrisana.';
    } else {
        $greska = 'Greška prilikom brisanja.';
    }
}

if (isset($_GET['izmeni'])) {
    $izmena = $ucionica->read((int)$_GET['izmeni']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $podaci = [
        'naziv' => trim($_POST['naziv'] ?? ''),
        'sprat' => (int)($_POST['sprat'] ?? 0),
        'kapacitet' => (int)($_POST['kapacitet'] ?? 30),
        'tip' => $_POST['tip'] ?? 'ucionica',
        'opis' => trim($_POST['opis'] ?? ''),
    ];

    if (empty($podaci['naziv'])) {
        $greska = 'Molimo unesite naziv učionice.';
    } else {
        if (!empty($_POST['id'])) {
            if ($ucionica->update((int)$_POST['id'], $podaci)) {
                $uspeh = 'Učionica je uspešno ažurirana.';
                $izmena = null;
            } else {
                $greska = 'Greška prilikom ažuriranja.';
            }
        } else {
            if ($ucionica->create($podaci)) {
                $uspeh = 'Učionica je uspešno dodata.';
            } else {
                $greska = 'Greška prilikom dodavanja.';
            }
        }
    }
}

$sveUcionice = $ucionica->read();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-building"></i> Učionice</h2>
    </div>
</div>

<?php if ($greska): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= htmlspecialchars($greska) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($uspeh): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($uspeh) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">
            <i class="bi bi-<?= $izmena ? 'pencil' : 'plus-circle' ?>"></i>
            <?= $izmena ? 'Izmeni učionicu' : 'Dodaj novu učionicu' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="ucionice.php">
            <?php if ($izmena): ?>
                <input type="hidden" name="id" value="<?= $izmena['id'] ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="naziv" class="form-label">Naziv *</label>
                    <input type="text" class="form-control" id="naziv" name="naziv"
                           value="<?= htmlspecialchars($izmena['naziv'] ?? '') ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="sprat" class="form-label">Sprat</label>
                    <input type="number" class="form-control" id="sprat" name="sprat"
                           value="<?= htmlspecialchars($izmena['sprat'] ?? '0') ?>">
                </div>
                <div class="col-md-2 mb-3">
                    <label for="kapacitet" class="form-label">Kapacitet</label>
                    <input type="number" class="form-control" id="kapacitet" name="kapacitet" min="1"
                           value="<?= htmlspecialchars($izmena['kapacitet'] ?? '30') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="tip" class="form-label">Tip</label>
                    <select class="form-select" id="tip" name="tip">
                        <option value="ucionica" <?= ($izmena['tip'] ?? '') === 'ucionica' ? 'selected' : '' ?>>Učionica</option>
                        <option value="kabinet" <?= ($izmena['tip'] ?? '') === 'kabinet' ? 'selected' : '' ?>>Kabinet</option>
                        <option value="laboratorija" <?= ($izmena['tip'] ?? '') === 'laboratorija' ? 'selected' : '' ?>>Laboratorija</option>
                        <option value="sala" <?= ($izmena['tip'] ?? '') === 'sala' ? 'selected' : '' ?>>Sala</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="opis" class="form-label">Opis</label>
                <textarea class="form-control" id="opis" name="opis" rows="2"><?= htmlspecialchars($izmena['opis'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-<?= $izmena ? 'check-lg' : 'plus-lg' ?>"></i>
                <?= $izmena ? 'Sačuvaj izmene' : 'Dodaj učionicu' ?>
            </button>
            <?php if ($izmena): ?>
                <a href="ucionice.php" class="btn btn-secondary">Otkaži</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista učionica</h5>
    </div>
    <div class="card-body">
        <?php if (empty($sveUcionice)): ?>
            <p class="text-muted text-center">Nema učionica u bazi.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Naziv</th>
                            <th>Sprat</th>
                            <th>Kapacitet</th>
                            <th>Tip</th>
                            <th>Opis</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sveUcionice as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['naziv']) ?></td>
                                <td><?= $u['sprat'] ?></td>
                                <td><?= $u['kapacitet'] ?></td>
                                <td><span class="badge bg-info"><?= htmlspecialchars($u['tip']) ?></span></td>
                                <td><?= htmlspecialchars($u['opis'] ?? '-') ?></td>
                                <td>
                                    <a href="ucionice.php?izmeni=<?= $u['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="ucionice.php?obrisi=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-action"
                                       onclick="return confirm('Da li ste sigurni?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
