<?php
require_once 'config.php';

$greska = '';
$uspeh = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ime = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';
    $potvrda = $_POST['potvrda_lozinke'] ?? '';

    if (empty($ime) || empty($prezime) || empty($email) || empty($lozinka)) {
        $greska = 'Molimo popunite sva obavezna polja.';
    } elseif ($lozinka !== $potvrda) {
        $greska = 'Lozinke se ne poklapaju.';
    } elseif (strlen($lozinka) < 6) {
        $greska = 'Lozinka mora imati najmanje 6 karaktera.';
    } else {
        $korisnik = new Korisnik();
        if ($korisnik->emailPostoji($email)) {
            $greska = 'Korisnik sa ovim emailom već postoji.';
        } else {
            $rezultat = $korisnik->create([
                'ime' => $ime,
                'prezime' => $prezime,
                'email' => $email,
                'lozinka' => $lozinka,
            ]);
            if ($rezultat) {
                $uspeh = 'Registracija uspešna! Možete se prijaviti.';
            } else {
                $greska = 'Greška prilikom registracije. Pokušajte ponovo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus display-1 text-primary"></i>
                        <h3 class="mt-2">Registracija</h3>
                        <p class="text-muted">Kreirajte novi nalog</p>
                    </div>

                    <?php if ($greska): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($greska) ?></div>
                    <?php endif; ?>
                    <?php if ($uspeh): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($uspeh) ?>
                            <a href="login.php">Prijavite se ovde.</a>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="registracija.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ime" class="form-label">Ime *</label>
                                <input type="text" class="form-control" id="ime" name="ime"
                                       value="<?= htmlspecialchars($ime ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prezime" class="form-label">Prezime *</label>
                                <input type="text" class="form-control" id="prezime" name="prezime"
                                       value="<?= htmlspecialchars($prezime ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email adresa *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($email ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="lozinka" class="form-label">Lozinka *</label>
                            <input type="password" class="form-control" id="lozinka" name="lozinka"
                                   minlength="6" required>
                            <div class="form-text">Minimalno 6 karaktera</div>
                        </div>
                        <div class="mb-3">
                            <label for="potvrda_lozinke" class="form-label">Potvrda lozinke *</label>
                            <input type="password" class="form-control" id="potvrda_lozinke"
                                   name="potvrda_lozinke" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-person-plus"></i> Registruj se
                        </button>
                    </form>
                    <hr>
                    <p class="text-center mb-0">
                        Već imate nalog? <a href="login.php">Prijavite se</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
