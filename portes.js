console.log("Hello world");





function voyage_vers_page(id_page) {
    if (id_page == "moyen-age") {
        window.location.href = "page_moyen_age.html";
    };
}

elts_portes = document.querySelectorAll(".porte");
elts_portes.forEach((elt_porte) => {
    elt_porte.addEventListener("click", function() {
        console.log("Vous avez cliquer sur la porte");
        //voyage_vers_page(elt_porte.target.id);  //envoie vers la page en questionn selon l'id de la porte
    })
})