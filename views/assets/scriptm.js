$(document).ready(function() {
    $("#navbar-container").load("navbar.php"); // Charger la navigation

    $("#modificationForm").submit(function(event) {
        event.preventDefault(); // Empêcher le rechargement de la page

        $.ajax({
            url: "../../controllers/modifier_entreprise.php", 
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.message) {
                    $("#message").text(response.message)
                        .css({
                            "color": response.status === "success" ? "green" : "red",
                            "font-weight": "bold",
                            "margin-top": "10px"
                        })
                        .fadeIn(500);
                }
            },
            error: function() {
                $("#message").text("Erreur lors de la requête.")
                    .css({ "color": "red", "font-weight": "bold" })
                    .fadeIn(500);
            }
        });
    });
});
