<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$ucenik = new Ucenik();
$greska = '';
$uspeh = '';
$izmena = null;

if (isset($_GET['obrisi'])) {
    if ($ucenik->delete((int)$_GET['obrisi'])) {
        $uspeh = 'Učenik je uspešno obrisan.';
    } else {
        $greska = 'Greška prilikom brisanja.';
    }
}

if (isset($_GET['izmeni'])) {
    $izmena = $ucenik->read((int)$_GET['izmeni']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $podaci = [
        'ime' => trim($_POST['ime'] ?? ''),
        'prezime' => trim($_POST['prezime'] ?? ''),
        'broj_indeksa' => trim($_POST['broj_indeksa'] ?? ''),
        'razred' => trim($_POST['razred'] ?? ''),
        'odeljenje' => trim($_POST['odeljenje'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telefon' => trim($_POST['telefon'] ?? ''),
    ];

    if (empty($podaci['ime']) || empty($podaci['prezime']) || empty($podaci['broj_indeksa']) || empty($podaci['razred']) || empty($podaci['odeljenje'])) {
        $greska = 'Molimo popunite sva obavezna polja.';
    } else {
        if (!empty($_POST['id'])) {
            if ($ucenik->update((int)$_POST['id'], $podaci)) {
                $uspeh = 'Učenik je uspešno ažuriran.';
                $izmena = null;
            } else {
                $greska = 'Greška prilikom ažuriranja.';
            }
        } else {
            if ($ucenik->create($podaci)) {
                $uspeh = 'Učenik je uspešno dodat.';
            } else {
                $greska = 'Greška prilikom dodavanja.';
            }
        }
    }
}

$sviUcenici = $ucenik->read();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-people"></i> Učenici</h2>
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
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="bi bi-<?= $izmena ? 'pencil' : 'plus-circle' ?>"></i>
            <?= $izmena ? 'Izmeni učenika' : 'Dodaj novog učenika' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="ucenici.php">
            <?php if ($izmena): ?>
                <input type="hidden" name="id" value="<?= $izmena['id'] ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="ime" class="form-label">Ime *</label>
                    <input type="text" class="form-control" id="ime" name="ime"
                           value="<?= htmlspecialchars($izmena['ime'] ?? '') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="prezime" class="form-label">Prezime *</label>
                    <input type="text" class="form-control" id="prezime" name="prezime"
                           value="<?= htmlspecialchars($izmena['prezime'] ?? '') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="broj_indeksa" class="form-label">Broj indeksa *</label>
                    <input type="text" class="form-control" id="broj_indeksa" name="broj_indeksa"
                           value="<?= htmlspecialchars($izmena['broj_indeksa'] ?? '') ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="razred" class="form-label">Razred *</label>
                    <input type="text" class="form-control" id="razred" name="razred"
                           value="<?= htmlspecialchars($izmena['razred'] ?? '') ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="odeljenje" class="form-label">Odeljenje *</label>
                    <input type="text" class="form-control" id="odeljenje" name="odeljenje"
                           value="<?= htmlspecialchars($izmena['odeljenje'] ?? '') ?>" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="<?= htmlspecialchars($izmena['email'] ?? '') ?>">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="telefon" class="form-label">Telefon</label>
                    <input type="text" class="form-control" id="telefon" name="telefon"
                           value="<?= htmlspecialchars($izmena['telefon'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-<?= $izmena ? 'check-lg' : 'plus-lg' ?>"></i>
                <?= $izmena ? 'Sačuvaj izmene' : 'Dodaj učenika' ?>
            </button>
            <?php if ($izmena): ?>
                <a href="ucenici.php" class="btn btn-secondary">Otkaži</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista učenika</h5>
    </div>
    <div class="card-body">
        <?php if (empty($sviUcenici)): ?>
            <p class="text-muted text-center">Nema učenika u bazi.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ime</th>
                            <th>Prezime</th>
                            <th>Broj indeksa</th>
                            <th>Razred</th>
                            <th>Odeljenje</th>
                            <th>Email</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sviUcenici as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['ime']) ?></td>
                                <td><?= htmlspecialchars($u['prezime']) ?></td>
                                <td><?= htmlspecialchars($u['broj_indeksa']) ?></td>
                                <td><?= htmlspecialchars($u['razred']) ?></td>
                                <td><?= htmlspecialchars($u['odeljenje']) ?></td>
                                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                <td>
                                    <a href="ucenici.php?izmeni=<?= $u['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="ucenici.php?obrisi=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-action"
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
