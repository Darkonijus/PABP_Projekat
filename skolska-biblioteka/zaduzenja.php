<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$zaduzenje = new Zaduzenje();
$ucenik = new Ucenik();
$udzbenik = new Udzbenik();
$ucionica = new Ucionica();
$greska = '';
$uspeh = '';
$izmena = null;

if (isset($_GET['obrisi'])) {
    if ($zaduzenje->delete((int)$_GET['obrisi'])) {
        $uspeh = 'Zaduženje je uspešno obrisano.';
    } else {
        $greska = 'Greška prilikom brisanja.';
    }
}

if (isset($_GET['izmeni'])) {
    $izmena = $zaduzenje->read((int)$_GET['izmeni']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $podaci = [
        'ucenik_id' => (int)($_POST['ucenik_id'] ?? 0),
        'udzbenik_id' => (int)($_POST['udzbenik_id'] ?? 0),
        'ucionica_id' => (int)($_POST['ucionica_id'] ?? 0),
        'korisnik_id' => Sesija::getKorisnikId(),
        'datum_zaduzenja' => $_POST['datum_zaduzenja'] ?? date('Y-m-d'),
        'rok_vracanja' => $_POST['rok_vracanja'] ?? '',
        'napomena' => trim($_POST['napomena'] ?? ''),
    ];

    if (empty($podaci['ucenik_id']) || empty($podaci['udzbenik_id']) || empty($podaci['rok_vracanja'])) {
        $greska = 'Molimo popunite sva obavezna polja.';
    } else {
        if (!empty($_POST['id'])) {
            if ($zaduzenje->update((int)$_POST['id'], $podaci)) {
                $uspeh = 'Zaduženje je uspešno ažurirano.';
                $izmena = null;
            } else {
                $greska = 'Greška prilikom ažuriranja.';
            }
        } else {
            if ($zaduzenje->create($podaci)) {
                $uspeh = 'Zaduženje je uspešno kreirano.';
            } else {
                $greska = 'Greška prilikom kreiranja.';
            }
        }
    }
}

$svaZaduzenja = $zaduzenje->readSaDetaljima();
$sviUcenici = $ucenik->read();
$sviUdzbenici = $udzbenik->read();
$sveUcionice = $ucionica->read();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-clipboard-check"></i> Zaduženja</h2>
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
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">
            <i class="bi bi-<?= $izmena ? 'pencil' : 'plus-circle' ?>"></i>
            <?= $izmena ? 'Izmeni zaduženje' : 'Novo zaduženje' ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="zaduzenja.php">
            <?php if ($izmena): ?>
                <input type="hidden" name="id" value="<?= $izmena['id'] ?>">
            <?php endif; ?>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="ucenik_id" class="form-label">Učenik *</label>
                    <select class="form-select" id="ucenik_id" name="ucenik_id" required>
                        <option value="">-- Izaberite učenika --</option>
                        <?php foreach ($sviUcenici as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= ($izmena['ucenik_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['ime'] . ' ' . $u['prezime'] . ' (' . $u['broj_indeksa'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="udzbenik_id" class="form-label">Udžbenik *</label>
                    <select class="form-select" id="udzbenik_id" name="udzbenik_id" required>
                        <option value="">-- Izaberite udžbenik --</option>
                        <?php foreach ($sviUdzbenici as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= ($izmena['udzbenik_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['naslov'] . ' - ' . $u['autor']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ucionica_id" class="form-label">Učionica</label>
                    <select class="form-select" id="ucionica_id" name="ucionica_id">
                        <option value="">-- Opciono --</option>
                        <?php foreach ($sveUcionice as $u): ?>
                            <option value="<?= $u['id'] ?>" <?= ($izmena['ucionica_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['naziv']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="datum_zaduzenja" class="form-label">Datum zaduženja *</label>
                    <input type="date" class="form-control" id="datum_zaduzenja" name="datum_zaduzenja"
                           value="<?= htmlspecialchars($izmena['datum_zaduzenja'] ?? date('Y-m-d')) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="rok_vracanja" class="form-label">Rok vraćanja *</label>
                    <input type="date" class="form-control" id="rok_vracanja" name="rok_vracanja"
                           value="<?= htmlspecialchars($izmena['rok_vracanja'] ?? '') ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="napomena" class="form-label">Napomena</label>
                    <input type="text" class="form-control" id="napomena" name="napomena"
                           value="<?= htmlspecialchars($izmena['napomena'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-<?= $izmena ? 'check-lg' : 'plus-lg' ?>"></i>
                <?= $izmena ? 'Sačuvaj izmene' : 'Kreiraj zaduženje' ?>
            </button>
            <?php if ($izmena): ?>
                <a href="zaduzenja.php" class="btn btn-secondary">Otkaži</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Lista zaduženja</h5>
    </div>
    <div class="card-body">
        <?php if (empty($svaZaduzenja)): ?>
            <p class="text-muted text-center">Nema zaduženja u bazi.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Učenik</th>
                            <th>Udžbenik</th>
                            <th>Učionica</th>
                            <th>Datum zaduženja</th>
                            <th>Rok vraćanja</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($svaZaduzenja as $z): ?>
                            <tr>
                                <td><?= $z['id'] ?></td>
                                <td><?= htmlspecialchars(($z['ucenik_ime'] ?? '') . ' ' . ($z['ucenik_prezime'] ?? '')) ?></td>
                                <td><?= htmlspecialchars($z['udzbenik_naslov'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($z['ucionica_naziv'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($z['datum_zaduzenja']) ?></td>
                                <td><?= htmlspecialchars($z['rok_vracanja']) ?></td>
                                <td>
                                    <a href="zaduzenja.php?izmeni=<?= $z['id'] ?>" class="btn btn-warning btn-sm btn-action">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="zaduzenja.php?obrisi=<?= $z['id'] ?>" class="btn btn-danger btn-sm btn-action"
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
