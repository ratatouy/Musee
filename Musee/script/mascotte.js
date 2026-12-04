var status = "A";
var id = 1;

window.onload = () => {
    document.querySelector("#mascotte").src = "../assets/mascotte/" + id + "/A.png";
    change_status("A");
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
