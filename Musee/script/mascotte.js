function update_dino(){
    var a = 1;
    var b = 13
    status = "A";
    var id = Math.floor(Math.random() * (b - a + 1)) + a;;
    var i_text = 0;

    var text_list = ["Coucou toi !", "Comment ça va ?"];
    console.log("dino update");
}

update_dino();

window.onload = () => {
    document.querySelector("#mascotte").src = "../assets/mascotte/" + id + "/A.png";
    change_status("A");
    setTimeout(message(text_list[0]), 1000);
};

function change_status(status) {
    const random = Math.floor(Math.random() * (2000 - 500 + 1)) + 500;
    setTimeout(() => {
        console.log("exec");
        if (status == "A") {
            document.querySelector("#mascotte").src = "../assets/mascotte/" + id + "/B.png";
            change_status("B");
        } else {
            change_status("A");
            document.querySelector("#mascotte").src = "../assets/mascotte/" + id + "/A.png";
        }
    }, random);
}

function message(text) {
    let i = 0;
    document.querySelector(".bulle_mascotte").textContent = "";
    const intervalle = setInterval(() => {
        document.querySelector(".bulle_mascotte").style.display = "block";
        document.querySelector(".bulle_mascotte").textContent += text[i];
        i++;

        if (i >= text.length) {
            clearInterval(intervalle); // on arrête quand tout est affiché

            setTimeout(() => {
                document.querySelector(".bulle_mascotte").style.display = "none";
            }, 2000);

            setTimeout(() => {
                i_text++;
                if (i_text < text_list.length) message(text_list[i_text]);
            }, 2500);
        }
    }, 150);
}
