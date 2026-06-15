<?php
require_once 'config.php';

$greska = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';

    if (empty($email) || empty($lozinka)) {
        $greska = 'Molimo popunite sva polja.';
    } else {
        $korisnik = new Korisnik();
        $rezultat = $korisnik->prijava($email, $lozinka);

        if ($rezultat) {
            Sesija::postaviKorisnika($rezultat);
            header('Location: index.php');
            exit;
        } else {
            $greska = 'Pogrešan email ili lozinka.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; min-height: 100vh; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-book display-1 text-primary"></i>
                        <h3 class="mt-2"><?= APP_NAME ?></h3>
                        <p class="text-muted">Prijavite se na sistem</p>
                    </div>

                    <?php if ($greska): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($greska) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="login.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email adresa</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                       value="<?= htmlspecialchars($email ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="lozinka" class="form-label">Lozinka</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="lozinka" name="lozinka" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Prijavi se
                        </button>
                    </form>
                    <hr>
                    <p class="text-center mb-0">
                        Nemate nalog? <a href="registracija.php">Registrujte se</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
