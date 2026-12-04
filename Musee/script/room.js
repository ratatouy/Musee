window.addEventListener("load", () => {
    let current_i = 0;

    console.log("feur");
    fetch("../Action/ReadRealisation.php?category=" + category_id).then((result) => {
        result.json().then((data) => {
            console.log(data);
            document.querySelector(".title").innerText = data[current_i].nom_image;
            document.querySelector(".main_img").src = data[current_i].lien_image;
            document.querySelector(".auteur").innerText = data[current_i].auteur;
            document.querySelector(".description p").innerText = data[current_i].description_image;
        });
    });
});
