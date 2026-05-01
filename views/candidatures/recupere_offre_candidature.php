<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offres en cours de candidature</title>
    <link rel="stylesheet" href="../assets/candidatures/styler.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <div id="navbar-container"></div>

    <h1>Offres en cours de candidature</h1>

    <form id="searchForm">
        <input type="text" id="searchInput" placeholder="Rechercher par titre">
        <button type="submit">Afficher</button>
    </form>

    <div id="resultContainer"></div>

    <script>
        $(document).ready(function() {
            $("#navbar-container").load("navbar.php");

            $("#searchForm").submit(function (e) {
                e.preventDefault();
                let searchValue = $("#searchInput").val();

                $.post("../../controllers/recupere_offre_candidature.php", { titre: searchValue }, function(response) {
                    $("#resultContainer").html(response);
                });
            });
        });
    </script>

</body>
</html>
