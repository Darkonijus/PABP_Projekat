<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand i { margin-right: 8px; }
        .card { margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .table th { background-color: #e9ecef; }
        .btn-action { margin-right: 5px; }
    </style>
</head>
<body>

<?php if (Sesija::jePrijavljen()): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-book"></i><?= APP_NAME ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-house"></i> Početna</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="udzbenici.php"><i class="bi bi-journal-text"></i> Udžbenici</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ucenici.php"><i class="bi bi-people"></i> Učenici</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ucionice.php"><i class="bi bi-building"></i> Učionice</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="zaduzenja.php"><i class="bi bi-clipboard-check"></i> Zaduženja</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="vracanja.php"><i class="bi bi-arrow-return-left"></i> Vraćanja</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link text-light">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars(Sesija::getKorisnikIme()) ?>
                        (<?= htmlspecialchars(Sesija::getKorisnikUloga()) ?>)
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="odjava.php"><i class="bi bi-box-arrow-right"></i> Odjava</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<div class="container">
