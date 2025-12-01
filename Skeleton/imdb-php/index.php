<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>IMDB 2 – Discover Top Movies and TV Shows</title>
    <meta name="description" content="Browse trending movies and TV shows on IMDB 2. Find details, ratings, and more about your favorite titles.">
    <meta name="author" content="IMDB 2">
    <link rel="canonical" href="https://localhost/index.php">

    <!-- Open Graph for social sharing -->
    <meta property="og:title" content="IMDB 2 – Discover Top Movies and TV Shows">
    <meta property="og:description" content="Explore trending films, series, and entertainment content.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://localhost/index.php">
    <meta property="og:image" content="https://localhost/images/featured.jpg">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">
</head>

<body>
<main role="main" class="container-fluid">
    <?php include_once 'navigation.php'; ?>
    <?php include_once 'database.php'; ?>

    <?php if (!isset($_GET["search-term"])): ?>
        <h1 class="visually-hidden">IMDB 2 - Discover Popular Movies & TV Shows</h1>

        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-wrap="true">
            <div class="carousel-indicators">
                <?php for ($i = 0; $i < 8; $i++): ?>
                    <li data-target="#carouselExampleIndicators" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active"' : '' ?>></li>
                <?php endfor; ?>
            </div>

            <!--Images-->
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-pause="hover">
                    <a href="title_details.php?id=tt1262426"><img src="images/wicked.jpg" class="d-block w-100" alt="Wicked Movie Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt11126994"><img src="images/arcane.jpg" class="d-block w-100" alt="Arcane Series Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt0397442"><img src="images/gossipgirl.jpg" class="d-block w-100" alt="Gossip Girl Show Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt1630029"><img src="images/avatar.jpeg" class="d-block w=100"  alt="Avatar Movie Poster">
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php"><img src="images/nimona.jpeg" class="d-block w-100" alt="Nimona Movie Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt30985097"><img src="images/barbie.jpg" class="d-block w-100" alt="Barbie Movie Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt3566726"><img src="images/janethevirgin.jpg" class="d-block w-100" alt="Jane the Virgin Show Poster"></a>
                </div>
                <div class="carousel-item" data-bs-pause="hover">
                    <a href="title_details.php?id=tt15398776"><img src="images/oppenheimer.jpeg" class="d-block w-100" alt="Oppenheimer Movie Poster"></a>
                </div>
            </div>

            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </a>
        </div>
    <?php endif; ?>

    <!--Search form-->
    <form method="get" action="big_search.php" class="row align-middle align-items-center py-2">
        <div class="offset-2 col-7 search">
            <input id="search-input" class="form-control" type="text" name="search-term" placeholder="Search for a Film, Series, People..." />
        </div>
        <div class="col-2 d-grid">
            <button type="submit" class="btn btn-warning">Search</button>
        </div>
    </form>


    </div>
    <div class="row copyright">
        <footer>
            <p>&copy; 2025 NSLL. All rights reserved.</p>
        </footer>
    </div>

</main>

<!-- JS scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script src="js/bootstrap.js"></script>
<script src="js/home.js"></script>
</body>
</html>