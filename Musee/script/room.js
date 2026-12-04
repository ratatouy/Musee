var current_i = 0;
var data = null;
var text_tony = [];
window.addEventListener("load", () => {
    console.log("feur");
    fetch("../Action/ReadRealisation.php?category=" + category_id).then((result) => {
        result.json().then((data_) => {
            data_.sort((a, b) => a.date_image.localeCompare(b.date_image));
            console.log(data_);
            data = data_;
            load(current_i);
        });
    });

    document.querySelector(".right_arrow").addEventListener("click", () => {
        if (current_i == data.length - 1) current_i = 0;
        else current_i++;
        load(current_i);
        update_dino();
    });

    document.querySelector(".left_arrow").addEventListener("click", () => {
        if (current_i == 0) current_i = data.length - 1;
        else current_i--;
        load(current_i);
        update_dino();
    });
});

function load(i) {
    document.querySelector(".title").innerText = data[i].nom_image;
    document.querySelector(".main_img").src = data[i].lien_image;
    if (data[i].auteur == "" || data[i].auteur == null) document.querySelector(".auteur").style.display = "none";
    else {
        document.querySelector(".auteur").style.display = "block";
        document.querySelector(".auteur").innerText = data[i].auteur;
    }

    if (data[i].text_tony == undefined) text_list = [];
    else text_list = [data[i].text_tony];
    document.querySelector(".description p").innerText = data[i].description_image;

    message(text_list[0]);
}

function load_by_id(id) {
    for (let i = 0; i < data.length; i++) {
        if (data[i].id_realisation == id) {
            load(i);
        }
    }
}
