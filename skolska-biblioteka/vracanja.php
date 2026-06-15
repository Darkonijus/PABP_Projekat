<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$vracanje = new Vracanje();
$zaduzenje = new Zaduzenje();
$greska = '';
$uspeh = '';
$izmena = null;

if (isset($_GET['obrisi'])) {
    if ($vracanje->delete((int)$_GET['obrisi'])) {
        $uspeh = 'Vraćanje je uspešno obrisano.';
    } else {
        $greska = 'Greška prilikom brisanja.';
    }
}

if (isset($_GET['izmeni'])) {
    $izmena = $vracanje->read((int)$_GET['izmeni']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $podaci = [
        'zaduzenje_id' => (int)($_POST['zaduzenje_id'] ?? 0),
        'datum_vracanja' => $_POST['datum_vracanja'] ?? date('Y-m-d'),
        'stanje' => $_POST['stanje'] ?? 'dobro',
        'napomena' => trim($_POST['napomena'] ?? ''),
        'korisnik_id' => Sesija::getKorisnikId(),
    ];

    if (empty($podaci['zaduzenje_id']) || empty($podaci['datum_vracanja'])) {
        $greska = 'Molimo popunite sva obavezna polja.';
    } else {
        if (!empty($_POST['id'])) {
            if ($vracanje->update((int)$_POST['id'], $podaci)) {
                $uspeh = 'Vraćanje je uspešno ažurirano.';
                $izmena = null;
            } else {
                $greska = 'Greška prilikom ažuriranja.';
            }
        } else {
            if ($vracanje->create($podaci)) {
                $uspeh = 'Vraćanje je uspešno evidentirano.';
            } else {
                $greska = 'Greška prilikom evidentiranja.';
            }
        }
    }
}

$svaVracanja = $vracanje->readSaDetaljima();
$aktivnaZaduzenja = $zaduzenje->aktivnaZaduzenja();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-arrow-return-left"></i> Vraćanja</h2>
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
    <div class="card-header bg-info text-white">
        <h5 class="mb-0">
            <i class="bi bi-<?= $izmena ? 'pencil' : 'plus-circle' ?>"></i>
            <?= $izmena ? 'Izmeni vraćanje' : 'Evidentiraj vraćanje' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="vracanja.php">
            <?php if ($izmena): ?>
                <input type="hidden" name="id" value="<?= $izmena['id'] ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="zaduzenje_id" class="form-label">Zaduženje *</label>
                    <select class="form-select" id="zaduzenje_id" name="zaduzenje_id" required>
                        <option value="">-- Izaberite zaduženje --</option>
                        <?php foreach ($aktivnaZaduzenja as $z): ?>
                            <option value="<?= $z['id'] ?>" <?= ($izmena['zaduzenje_id'] ?? '') == $z['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($z['ucenik_ime'] . ' ' . $z['ucenik_prezime'] . ' - ' . $z['udzbenik_naslov']) ?>
                            </option>
                        <?php endforeach; ?>
                        <?php if ($izmena && $izmena['zaduzenje_id']): ?>
                            <option value="<?= $izmena['zaduzenje_id'] ?>" selected>
                                Zaduženje #<?= $izmena['zaduzenje_id'] ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="datum_vracanja" class="form-label">Datum vraćanja *</label>
                    <input type="date" class="form-control" id="datum_vracanja" name="datum_vracanja"
                           value="<?= htmlspecialchars($izmena['datum_vracanja'] ?? date('Y-m-d')) ?>" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label for="stanje" class="form-label">Stanje</label>
                    <select class="form-select" id="stanje" name="stanje">
                        <option value="dobro" <?= ($izmena['stanje'] ?? '') === 'dobro' ? 'selected' : '' ?>>Dobro</option>
                        <option value="osteceno" <?= ($izmena['stanje'] ?? '') === 'osteceno' ? 'selected' : '' ?>>Oštećeno</option>
                        <option value="izgubljeno" <?= ($izmena['stanje'] ?? '') === 'izgubljeno' ? 'selected' : '' ?>>Izgubljeno</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="napomena" class="form-label">Napomena</label>
                    <input type="text" class="form-control" id="napomena" name="napomena"
                           value="<?= htmlspecialchars($izmena['napomena'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-info text-white">
                <i class="bi bi-<?= $izmena ? 'check-lg' : 'plus-lg' ?>"></i>
                <?= $izmena ? 'Sačuvaj izmene' : 'Evidentiraj vraćanje' ?>
            </button>
            <?php if ($izmena): ?>
                <a href="vracanja.php" class="btn btn-secondary">Otkaži</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista vraćanja</h5>
    </div>
    <div class="card-body">
        <?php if (empty($svaVracanja)): ?>
            <p class="text-muted text-center">Nema evidentiranih vraćanja.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Učenik</th>
                            <th>Udžbenik</th>
                            <th>Datum zaduženja</th>
                            <th>Datum vraćanja</th>
                            <th>Stanje</th>
                            <th>Napomena</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($svaVracanja as $v): ?>
                            <tr>
                                <td><?= $v['id'] ?></td>
                                <td><?= htmlspecialchars(($v['ucenik_ime'] ?? '') . ' ' . ($v['ucenik_prezime'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($v['udzbenik_naslov'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($v['datum_zaduzenja'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($v['datum_vracanja']) ?></td>
                                <td>
                                    <?php
                                    $boja = match($v['stanje']) {
                                        'dobro' => 'success',
                                        'osteceno' => 'warning',
                                        'izgubljeno' => 'danger',
                                        default => 'secondary',
                                    };
                                    ?>
                                    <span class="badge bg-<?= $boja ?>"><?= htmlspecialchars($v['stanje']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($v['napomena'] ?? '-') ?></td>
                                <td>
                                    <a href="vracanja.php?izmeni=<?= $v['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="vracanja.php?obrisi=<?= $v['id'] ?>" class="btn btn-danger btn-sm btn-action"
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
