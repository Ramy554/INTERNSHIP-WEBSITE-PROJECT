$(document).ready(function() {
    $("#navbar-container").load("navbar.php");

    $("#entrepriseForm").submit(function(event) {
        event.preventDefault();

        let formData = new FormData(this);
        let inputs = $("#entrepriseForm input, #entrepriseForm textarea");

        // Animation sur les champs du formulaire
        inputs.css("animation", "borderGlow 1.5s ease-in-out");
        setTimeout(() => { inputs.css("animation", ""); }, 1500);

        // Envoyer les données avec fetch
        fetch("../../controllers/creer_entreprise.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())  // Récupérer la réponse en texte
        .then(text => {
            console.log("Réponse brute :", text);  // Afficher la réponse brute
            return JSON.parse(text);  // Parser la réponse en JSON
        })
        .then(data => {
            let messageElement = $("#message");
            messageElement.css("color", data.status === "success" ? "green" : "red");
            messageElement.text(data.message);
            if (data.status === "success") $("#entrepriseForm")[0].reset();
        })
        .catch(error => {
            console.error("Erreur de parsing JSON :", error);
            $("#message").text("Une erreur s'est produite.").css("color", "red");
        });
    });
});

