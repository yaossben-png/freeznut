// je récupère le bouton "en savoir plus" et le bloc de texte caché
const bouton = document.getElementById("btvoir");
const suite = document.querySelector(".suite");

// au cas où le script est chargé sur une page sans ce bouton, sinon ça plante
if (bouton && suite) {
    bouton.addEventListener("click", () => {
        // toggle = ça met la classe si elle y est pas, ça l'enlève si elle y est
        suite.classList.toggle("visible");

        // je change aussi le texte du bouton pour que ce soit plus clair
        if (suite.classList.contains("visible")) {
            bouton.textContent = "réduire";
        } else {
            bouton.textContent = " en savoir plus";
        }
    });
}

// ---- session visible sur l'accueil ----
// on demande à back/etat.php si quelqu'un est connecté, et on affiche le bon menu
const menuVisiteur = document.getElementById("menu-visiteur");
const menuConnecte = document.getElementById("menu-connecte");

async function afficherMenu() {
    try {
        const reponse = await fetch("back/etat.php");
        const session = await reponse.json();

        if (session.connecte) {
            // textContent et pas innerHTML : le prénom est affiché comme du texte
            document.getElementById("bonjour").textContent = "Bonjour " + session.prenom;
            menuConnecte.classList.add("visible");
        } else {
            menuVisiteur.classList.add("visible");
        }
    } catch (erreur) {
        // sur GitHub Pages il n'y a pas de PHP : on laisse le menu caché,
        // sinon les liens mèneraient vers des pages qui ne marchent pas
    }
}

if (menuVisiteur && menuConnecte) {
    afficherMenu();
}
