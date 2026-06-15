<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$udzbenik = new Udzbenik();
$greska = '';
$uspeh = '';
$izmena = null;


if (isset($_GET['obrisi'])) {
    if ($udzbenik->delete((int)$_GET['obrisi'])) {
        $uspeh = 'Udžbenik je uspešno obrisan.';
    } else {
        $greska = 'Greška prilikom brisanja.';
    }
}

if (isset($_GET['izmeni'])) {
    $izmena = $udzbenik->read((int)$_GET['izmeni']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $podaci = [
        'naslov' => trim($_POST['naslov'] ?? ''),
        'autor' => trim($_POST['autor'] ?? ''),
        'isbn' => trim($_POST['isbn'] ?? ''),
        'izdavac' => trim($_POST['izdavac'] ?? ''),
        'godina_izdanja' => $_POST['godina_izdanja'] ?: null,
        'predmet' => trim($_POST['predmet'] ?? ''),
        'razred' => trim($_POST['razred'] ?? ''),
        'ukupan_broj' => (int)($_POST['ukupan_broj'] ?? 0),
        'dostupan_broj' => (int)($_POST['dostupan_broj'] ?? 0),
    ];

    if (empty($podaci['naslov']) || empty($podaci['autor']) || empty($podaci['predmet']) || empty($podaci['razred'])) {
        $greska = 'Molimo popunite sva obavezna polja.';
    } else {
        if (!empty($_POST['id'])) {
            if ($udzbenik->update((int)$_POST['id'], $podaci)) {
                $uspeh = 'Udžbenik je uspešno ažuriran.';
                $izmena = null;
            } else {
                $greska = 'Greška prilikom ažuriranja.';
            }
        } else {
            if ($udzbenik->create($podaci)) {
                $uspeh = 'Udžbenik je uspešno dodat.';
            } else {
                $greska = 'Greška prilikom dodavanja.';
            }
        }
    }
}

$sviUdzbenici = $udzbenik->read();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-journal-text"></i> Udžbenici</h2>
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
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">
            <i class="bi bi-<?= $izmena ? 'pencil' : 'plus-circle' ?>"></i>
            <?= $izmena ? 'Izmeni udžbenik' : 'Dodaj novi udžbenik' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="udzbenici.php">
            <?php if ($izmena): ?>
                <input type="hidden" name="id" value="<?= $izmena['id'] ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="naslov" class="form-label">Naslov *</label>
                    <input type="text" class="form-control" id="naslov" name="naslov"
                           value="<?= htmlspecialchars($izmena['naslov'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="autor" class="form-label">Autor *</label>
                    <input type="text" class="form-control" id="autor" name="autor"
                           value="<?= htmlspecialchars($izmena['autor'] ?? '') ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="text" class="form-control" id="isbn" name="isbn"
                           value="<?= htmlspecialchars($izmena['isbn'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="izdavac" class="form-label">Izdavač</label>
                    <input type="text" class="form-control" id="izdavac" name="izdavac"
                           value="<?= htmlspecialchars($izmena['izdavac'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="godina_izdanja" class="form-label">Godina izdanja</label>
                    <input type="number" class="form-control" id="godina_izdanja" name="godina_izdanja"
                           min="1900" max="2099" value="<?= htmlspecialchars($izmena['godina_izdanja'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="predmet" class="form-label">Predmet *</label>
                    <input type="text" class="form-control" id="predmet" name="predmet"
                           value="<?= htmlspecialchars($izmena['predmet'] ?? '') ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="razred" class="form-label">Razred *</label>
                    <input type="text" class="form-control" id="razred" name="razred"
                           value="<?= htmlspecialchars($izmena['razred'] ?? '') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ukupan_broj" class="form-label">Ukupan broj</label>
                    <input type="number" class="form-control" id="ukupan_broj" name="ukupan_broj" min="0"
                           value="<?= htmlspecialchars($izmena['ukupan_broj'] ?? '0') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="dostupan_broj" class="form-label">Dostupan broj</label>
                    <input type="number" class="form-control" id="dostupan_broj" name="dostupan_broj" min="0"
                           value="<?= htmlspecialchars($izmena['dostupan_broj'] ?? '0') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-<?= $izmena ? 'check-lg' : 'plus-lg' ?>"></i>
                <?= $izmena ? 'Sačuvaj izmene' : 'Dodaj udžbenik' ?>
            </button>
            <?php if ($izmena): ?>
                <a href="udzbenici.php" class="btn btn-secondary">Otkaži</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Tabela udžbenika -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista udžbenika</h5>
    </div>
    <div class="card-body">
        <?php if (empty($sviUdzbenici)): ?>
            <p class="text-muted text-center">Nema udžbenika u bazi.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Naslov</th>
                            <th>Autor</th>
                            <th>Predmet</th>
                            <th>Razred</th>
                            <th>Ukupno</th>
                            <th>Dostupno</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sviUdzbenici as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['naslov']) ?></td>
                                <td><?= htmlspecialchars($u['autor']) ?></td>
                                <td><?= htmlspecialchars($u['predmet']) ?></td>
                                <td><?= htmlspecialchars($u['razred']) ?></td>
                                <td><?= $u['ukupan_broj'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $u['dostupan_broj'] > 0 ? 'success' : 'danger' ?>">
                                        <?= $u['dostupan_broj'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="udzbenici.php?izmeni=<?= $u['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="udzbenici.php?obrisi=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-action"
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
