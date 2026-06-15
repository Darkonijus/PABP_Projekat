<?php
require_once 'includes/header.php';
Sesija::zahtevajPrijavu();

$udzbenik = new Udzbenik();
$ucenik = new Ucenik();
$ucionica = new Ucionica();
$zaduzenje = new Zaduzenje();
$vracanje = new Vracanje();

$brojUdzbenika = $udzbenik->brojRedova();
$brojUcenika = $ucenik->brojRedova();
$brojUcionica = $ucionica->brojRedova();
$brojZaduzenja = $zaduzenje->brojRedova();
$aktivna = $zaduzenje->aktivnaZaduzenja();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-speedometer2"></i> Kontrolna tabla</h2>
        <p class="text-muted">Dobrodošli, <?= htmlspecialchars(Sesija::getKorisnikIme()) ?>!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="bi bi-journal-text display-4 text-primary"></i>
                <h3 class="mt-2"><?= $brojUdzbenika ?></h3>
                <p class="text-muted mb-0">Udžbenici</p>
                <a href="udzbenici.php" class="btn btn-outline-primary btn-sm mt-2">Pogledaj</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="bi bi-people display-4 text-success"></i>
                <h3 class="mt-2"><?= $brojUcenika ?></h3>
                <p class="text-muted mb-0">Učenici</p>
                <a href="ucenici.php" class="btn btn-outline-success btn-sm mt-2">Pogledaj</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="bi bi-building display-4 text-warning"></i>
                <h3 class="mt-2"><?= $brojUcionica ?></h3>
                <p class="text-muted mb-0">Učionice</p>
                <a href="ucionice.php" class="btn btn-outline-warning btn-sm mt-2">Pogledaj</a>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card border-danger">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-check display-4 text-danger"></i>
                <h3 class="mt-2"><?= $brojZaduzenja ?></h3>
                <p class="text-muted mb-0">Zaduženja</p>
                <a href="zaduzenja.php" class="btn btn-outline-danger btn-sm mt-2">Pogledaj</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Aktivna zaduženja (nisu vraćena)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($aktivna)): ?>
                    <p class="text-muted text-center">Nema aktivnih zaduženja.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Učenik</th>
                                    <th>Broj indeksa</th>
                                    <th>Udžbenik</th>
                                    <th>Datum zaduženja</th>
                                    <th>Rok vraćanja</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($aktivna as $z): ?>
                                    <?php $prekoracen = strtotime($z['rok_vracanja']) < time(); ?>
                                    <tr class="<?= $prekoracen ? 'table-danger' : '' ?>">
                                        <td><?= htmlspecialchars($z['ucenik_ime'] . ' ' . $z['ucenik_prezime']) ?></td>
                                        <td><?= htmlspecialchars($z['broj_indeksa']) ?></td>
                                        <td><?= htmlspecialchars($z['udzbenik_naslov']) ?></td>
                                        <td><?= htmlspecialchars($z['datum_zaduzenja']) ?></td>
                                        <td><?= htmlspecialchars($z['rok_vracanja']) ?></td>
                                        <td>
                                            <?php if ($prekoracen): ?>
                                                <span class="badge bg-danger">Prekoračen rok</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">U roku</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
