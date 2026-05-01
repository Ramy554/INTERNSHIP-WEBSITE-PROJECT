<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Offres</title>
    <link rel="stylesheet" href="../assets/candidatures/stylel.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .carousel-container {
            position: relative;
            width: 90%;
            margin: auto;
            overflow: hidden;
        }

        .offres-slider {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            padding: 20px 10px;
        }

        .offres-slider::-webkit-scrollbar {
            display: none;
        }

        .offre-card {
            flex: 0 0 250px;
            height: 300px;
            background-color: #444;
            color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            padding: 1rem;
            cursor: pointer;
            z-index: 10;
            font-size: 1.5rem;
        }

        .arrow-left {
            left: 0;
        }

        .arrow-right {
            right: 0;
        }
    </style>
</head>
<body>
    <div id="navbar-container"></div>

    <h1>Nos Offres</h1>

    <div class="carousel-container">
        <button class="carousel-arrow arrow-left">&#10094;</button>
        <div id="offres-carousel" class="offres-slider"></div>
        <button class="carousel-arrow arrow-right">&#10095;</button>
    </div>

    <script>
        $(document).ready(function () {
            $("#navbar-container").load("navbar.php");

            function loadOffres() {
                $.get('../../controllers/liste_offre.php', function (data) {
                    $('#offres-carousel').html(data);

                    // Repositionner le slide au tout début
                    $('#offres-carousel').scrollLeft(0);
                });
            }

            loadOffres();

            // Attendre que les cartes soient bien chargées avant d’activer les flèches
            setTimeout(function () {
                $('.arrow-left').off('click').on('click', function () {
                    $('#offres-carousel').animate({
                        scrollLeft: $('#offres-carousel').scrollLeft() - 270
                    }, 300);
                });

                $('.arrow-right').off('click').on('click', function () {
                    $('#offres-carousel').animate({
                        scrollLeft: $('#offres-carousel').scrollLeft() + 270
                    }, 300);
                });
            }, 500);

            // Gestion des favoris (wishlist)
            $(document).on('click', '.add-wishlist', function () {
                const id = $(this).data('id');
                $.post('../../controllers/ajouter_wishlist.php', { id_offre: id }, function (res) {
                    alert(res);
                    loadOffres();
                });
            });

            $(document).on('click', '.remove-wishlist', function () {
                const id = $(this).data('id');
                $.post('../../controllers/retirer_wishlist.php', { id_offre: id }, function (res) {
                    alert(res);
                    loadOffres();
                });
            });
        });
    </script>
</body>
</html>
