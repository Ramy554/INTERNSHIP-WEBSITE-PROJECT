<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche Entreprise</title>
    <link rel="stylesheet" href="../assets/entreprise/styler.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <!-- Barre de navigation -->
    <div id="navbar-container"></div>

    <h2>Rechercher une entreprise</h2>
    <input type="text" id="searchDomain" placeholder="Entrez un domaine...">
    <button onclick="searchCompany(1)">Rechercher</button>

    <div class="cards-container" id="results"></div>
    <div id="pagination"></div>


    <script>
       $(document).ready(function() {
    $("#navbar-container").load("navbar.php");
});

function searchCompany(page = 1) {
    let domain = $("#searchDomain").val();

    $.ajax({
        url: "../../controllers/rechercher_entreprise.php",
        type: "POST",
        data: { domaine: domain, page: page },
        dataType: "json",
        success: function(response) {
            let resultsDiv = $("#results");
            resultsDiv.empty();

            if (response.data.length === 0) {
                resultsDiv.append("<p>Aucune entreprise trouvée</p>");
            } else {
                response.data.forEach(entreprise => {
                    let card = `
                        <div class="card" onclick="this.classList.toggle('flipped')">
                            <div class="card-inner">
                                <div class="card-front">
                                    ${entreprise.Nom}
                                </div>
                                <div class="card-back">
                                    <p><strong>Description:</strong> ${entreprise.Description}</p>
                                    <p><strong>Email:</strong> ${entreprise.Email}</p>
                                    <p><strong>Téléphone:</strong> ${entreprise.Telephone}</p>
                                    <p><strong>Postulants:</strong> ${entreprise.nb_postulants}</p>
                                    <p><strong>Évaluations:</strong> ${entreprise.moyenne_eval}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    resultsDiv.append(card);
                });
            }

            // Mettre à jour la pagination
            updatePagination(response.totalPages, page);
        },
        error: function(xhr, status, error) {
            console.error("Erreur AJAX:", error);
        }
    });
}

function updatePagination(totalPages, currentPage) {
    let paginationDiv = $("#pagination");
    paginationDiv.empty();

    if (totalPages > 1) {
        for (let i = 1; i <= totalPages; i++) {
            let button = `<button onclick="searchCompany(${i})" ${i === currentPage ? "disabled" : ""}>${i}</button>`;
            paginationDiv.append(button);
        }
    }
}

    </script>
</body>
</html>
