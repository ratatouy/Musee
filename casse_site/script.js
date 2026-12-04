var ctx = null;
var canvas = null;
const bloc = { x: 280, y: 180, w: 100, h: 30, couleur: "#e63946", vitesse: 10 };

const balle = { x: 300, y: 300, r: 10, couleur: "#143cb4", vx: 4, vy: -4 };

const touches = {};

var tuiles = [];

let enCours = false;
let perdu = false;

function detruireTuile(t) {
    const i = tuiles.indexOf(t);
    if (i !== -1) tuiles.splice(i, 1); // sort du tableau tout de suite
    t.style.pointerEvents = "none";
    t.style.transition = "opacity 0.2s";
    t.style.opacity = 0;
    t.setAttribute("out", "true");
    setTimeout(() => t.remove(), 200); // retire du DOM après le fondu
}

async function init() {
    if (enCours) return; // évite un second lancement
    enCours = true;

    let lignes = 8;
    let colonnes = 10;

    const echelle = Math.max(window.devicePixelRatio || 1, 2); // au moins 2x
    /*canvas = await html2canvas(document.body, {
 useCORS: true,
 scale: echelle,
 });
 */

    canvas = await htmlToImage.toCanvas(document.documentElement, {
        pixelRatio: echelle,
        width: window.innerWidth,
        height: window.innerHeight,
        style: { margin: "0" },
    });

    ctx = canvas.getContext("2d");

    const w = canvas.width / colonnes;
    const h = canvas.height / 2 / lignes;

    const conteneur = document.createElement("div");
    conteneur.id = "tiles_container";
    conteneur.style.cssText = `position:fixed;inset:0;z-index:9999;`;
    document.body.appendChild(conteneur);

    for (let y = 0; y < lignes; y++) {
        for (let x = 0; x < colonnes; x++) {
            const t = document.createElement("canvas");
            t.width = w;
            t.height = h;
            t.getContext("2d").drawImage(canvas, x * w, y * h, w, h, 0, 0, w, h);

            // Taille d'affichage en pixels CSS (le canvas peut être mis à l'échelle par devicePixelRatio)
            const ratio = canvas.width / document.documentElement.clientWidth;
            t.style.cssText = `
 position:absolute;
 left:${(x * w) / ratio}px; top:${(y * h) / ratio}px;
 width:${w / ratio}px; height:${h / ratio}px;
 border: solid black 1px;
 `;
            t.setAttribute("out", "false");
            conteneur.appendChild(t);
            tuiles.push(t);
        }
    }

    canvasJeu = document.createElement("canvas");
    canvasJeu.width = window.innerWidth;
    canvasJeu.height = window.innerHeight;
    canvasJeu.style.cssText = `
 position:fixed; inset:0; z-index:10000;
 pointer-events:none;
 `;
    document.body.appendChild(canvasJeu);
    ctx = canvasJeu.getContext("2d");

    bloc.y = canvasJeu.height * 0.9 - bloc.h / 2;
    bloc.x = canvasJeu.width / 2 - bloc.w / 2;

    balle.y = canvasJeu.height * 0.8;
    balle.x = canvasJeu.width / 2;

    document.querySelector(".content").style.opacity = 0.2;

    // Disparition aléatoire, tuile par tuile
    tuiles.forEach((t, i) => {
        t.addEventListener("click", () => {
            t.style.opacity = 0;
            t.style.pointerEvents = "none"; // évite un double clic pendant l'animation
            t.addEventListener("transitionend", () => t.remove(), { once: true });
        });
    });

    boucle();
}

window.addEventListener("DOMContentLoaded", () => {
    document.querySelector("#start").addEventListener("click", init);
});

/*

window.addEventListener("DOMContentLoaded", init);

*/

window.addEventListener("keydown", (e) => {
    if (e.key.startsWith("Arrow")) {
        e.preventDefault();
        touches[e.key] = true;
    }
});
window.addEventListener("keyup", (e) => {
    if (e.key.startsWith("Arrow")) touches[e.key] = false;
});

function gagne() {
    return tuiles.reduce((acc, t) => {
        if (t.getAttribute("out") !== "true") return false;
        return acc;
    }, true);
}

function boucle() {
    if (perdu || gagne()) {
        const lose_text = document.createElement("p");
        lose_text.style.fontSize = "40px";
        lose_text.innerText = `Vous avez ${perdu ? "perdu" : "gagné"} !`;
        lose_text.style.position = "absolute";
        lose_text.style.left = "50%";
        lose_text.style.top = "50%";
        lose_text.style.transform = "translate(-50%,-50%)";
        document.body.appendChild(lose_text);

        const btn = document.createElement("button");
        btn.style.fontSize = "40px";
        btn.innerText = "Quitter";
        btn.style.position = "absolute";
        btn.style.zIndex = 10000000000000000;
        btn.style.left = "50%";
        btn.style.top = "60%";
        btn.style.transform = "translate(-50%,-50%)";
        btn.addEventListener("click", () => {
            //document.querySelector(".content").style.opacity = "0";
            lose_text.remove();
            btn.remove();
            document.querySelectorAll("canvas").forEach((t) => t.remove());
            document.querySelector("#tiles_container").remove();
            document.querySelector(".content").style.opacity = 1;
            enCours = false;
            perdu = false;
            balle.x = 300;
            balle.y = 300;
        });
        document.body.appendChild(lose_text);
        document.body.appendChild(btn);
    } else {
        if (touches.ArrowLeft) bloc.x -= bloc.vitesse;
        if (touches.ArrowRight) bloc.x += bloc.vitesse;

        // Garde le bloc dans le canvas
        bloc.x = Math.max(0, Math.min(canvasJeu.width - bloc.w, bloc.x));

        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.fillStyle = bloc.couleur;
        ctx.fillRect(bloc.x, bloc.y, bloc.w, bloc.h);

        ctx.beginPath();
        ctx.arc(balle.x, balle.y, balle.r, 0, Math.PI * 2);
        ctx.fillStyle = balle.couleur;
        ctx.fill();

        balle.x += balle.vx;
        balle.y += balle.vy;

        // Murs gauche / droite
        if (balle.x - balle.r < 0) {
            balle.x = balle.r;
            balle.vx = Math.abs(balle.vx); // force la direction vers la droite
        } else if (balle.x + balle.r > canvasJeu.width) {
            balle.x = canvasJeu.width - balle.r;
            balle.vx = -Math.abs(balle.vx); // force la direction vers la gauche
        }

        // Mur du haut
        if (balle.y - balle.r < 0) {
            balle.y = balle.r;
            balle.vy = Math.abs(balle.vy); // force la direction vers le bas
        }

        // Bloc (raquette)
        if (balle.vy > 0 && balle.y + balle.r >= bloc.y && balle.y - balle.r <= bloc.y + bloc.h && balle.x >= bloc.x && balle.x <= bloc.x + bloc.w) {
            balle.y = bloc.y - balle.r;
            const pos = (balle.x - (bloc.x + bloc.w / 2)) / (bloc.w / 2); // -1 à 1
            const vitesse = Math.hypot(balle.vx, balle.vy);
            const angle = pos * (Math.PI / 3); // jusqu'à 60° d'inclinaison
            balle.vx = vitesse * Math.sin(angle);
            balle.vy = -vitesse * Math.cos(angle);
        }

        // Bas : la balle est perdue, on la remet en jeu
        if (balle.y - balle.r > canvasJeu.height) {
            perdu = true;
        }

        for (const t of tuiles) {
            const r = t.getBoundingClientRect();

            // Point du rectangle le plus proche du centre de la balle
            const px = Math.max(r.left, Math.min(balle.x, r.right));
            const py = Math.max(r.top, Math.min(balle.y, r.bottom));

            if (Math.hypot(balle.x - px, balle.y - py) <= balle.r) {
                // Position de la balle à la frame précédente : sert à savoir par quel côté elle arrive
                const ancienX = balle.x - balle.vx;

                if (ancienX + balle.r <= r.left || ancienX - balle.r >= r.right) {
                    balle.vx *= -1; // touchée par un côté
                } else {
                    balle.vy *= -1; // touchée par le haut ou le bas
                }

                detruireTuile(t);
                break; // évite de détruire deux tuiles et de rebondir deux fois
            }
        }

        requestAnimationFrame(boucle);
    }
}
