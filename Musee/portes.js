console.log("Hello world");

let elts_portes = document.querySelectorAll(".porte");

elts_portes.forEach((elt_porte) => {

    elt_porte.addEventListener("click", function() {

        // Récupérer l'id de la porte cliquée
        let id_page = elt_porte.id;

        console.log("Porte sélectionnée :", id_page);

        // Envoyer l'id dans l'URL
        window.location.href = "/Musee/room.php?category_id=" + encodeURIComponent(id_page);

    });

});