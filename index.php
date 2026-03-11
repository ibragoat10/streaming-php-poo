<?php
require_once 'autoload.php';

try {
    $monNetflix = new Catalogue();

    $film1 = new Film("F1", "Inception", 148, 4.8, "Sci-Fi", 2010, "https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_.jpg", 160000000, 836800000, "Anglais");
    $film2 = new Film("F2", "The Dark Knight", 152, 4.9, "Action", 2008, "https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_.jpg", 185000000, 1005000000, "Anglais");
    
    $monNetflix->ajouterContenu($film1);
    $monNetflix->ajouterContenu($film2);

    $serie1 = new Serie("S1", "Stranger Things", 50, 4.5, "Sci-Fi", 2016, "https://www.close-upmag.com/wp-content/uploads/2017/10/stranger-things-pano.jpg", 4);
    $serie1->ajouterEpisode(new Episode(1, "Le Disparu", 48));
    $serie1->ajouterEpisode(new Episode(2, "La Barjote", 52));
    
    $monNetflix->ajouterContenu($serie1);
    $user = new Utilisateur("U1", "Jean", "jean@email.com");
    
} catch (Exception $e) {
    $erreur = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>StreamPHP | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #111; color: #fff; }
        .navbar { background-color: #000; border-bottom: 2px solid #e50914; }
        .video-card { background-color: #222; border: none; transition: 0.3s; }
        .video-card:hover { transform: scale(1.03); box-shadow: 0 0 15px rgba(229,9,20,0.5); }
        .poster-img { height: 300px; object-fit: cover; }
        .badge-type { background-color: #e50914; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger">STREAM PHP</a>
        <span class="text-light small"><?= isset($user) ? $user->afficherProfil() : "" ?></span>
    </div>
</nav>

<div class="container">
    <h3 class="mb-4">🎬 Catalogue Vidéo</h3>
    
    <div class="row g-4">
        <?php foreach ([$film1, $film2, $serie1] as $item): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card video-card h-100 text-white">
                    <img src="<?= $item->getUrlAffiche() ?>" class="card-img-top poster-img" alt="Poster">
                    <div class="card-body">
                        <span class="badge badge-type mb-2"><?= $item->getType() ?></span>
                        <h5 class="card-title fw-bold"><?= $item->getTitre() ?></h5>
                        <p class="text-secondary small mb-0"><?= $item->getAnnee() ?> • <?= $item->formaterDuree() ?></p>
                        <div class="mt-2 text-warning">★ <?= $item->getNotation() ?>/5</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>