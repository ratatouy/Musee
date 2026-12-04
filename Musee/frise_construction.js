//importer le js avec sans defer et pas en module
//il faut egalement importer le frise.css

window.onload = () => {
    nbr_nuplet = "100";

    //console.log("feur");
    fetch("../Action/ReadRealisation.php?n=100").then((result) => {
        result.json().then((data) => {
            //console.log(data);
            data.sort((a, b) => a.date_image.localeCompare(b.date_image));

            let body = document.querySelector(".content");

            let aside = document.createElement("aside");
            aside.classList.add("frise");

            let ol = document.createElement("ol");
            ol.classList.add("timeline");
            ol.classList.add("invisible");
            let li;
            let time;
            let h2;
            let p;
            let a;

            data.forEach((element) => {
                li = document.createElement("li");
                li.classList.add("event");
                li.classList.add("invisible");
                time = document.createElement("time");
                time.setAttribute("datetime", element.date_image);
                time.textContent = element.date_image;
                li.append(time);
                h2 = document.createElement("h2");
                a = document.createElement("a");
                a.textContent = element.nom_image;
                a.setAttribute("href", "room.php?category_id=" + element.categorie.id_categorie + "&ind=" + element.id_realisation);
                h2.append(a);

                //data.indexOf(element);

                li.append(h2);
                p = document.createElement("p");
                p.textContent = element.description_image;
                li.append(p);
                ol.append(li);
            });
            aside.append(ol);
            body.prepend(aside);

            timeline = document.querySelector(".timeline");
            //console.log(timeline);

            timeline.addEventListener("click", function () {
                document.querySelectorAll(".event").forEach((event) => {
                    event.classList.toggle("invisible");
                    event.classList.toggle("visible");
                });
                timeline.classList.toggle("invisible");
            });
        });
    });
};

//console.log("yoho");
