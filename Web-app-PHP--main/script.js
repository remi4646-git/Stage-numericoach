// On récupère les éléments HTML avec lesquels l'utilisateur interagit

const textarea = document.getElementById("message");
const analyseBtn = document.getElementById("analyseBtn");
const resultsContainer = document.getElementById("results");

// Permet de trier, filtrer et réafficher les messages sans recharger la page.

const analyses =[];

// Au clique sur le bouton Analyser , on recupere le text et on lance la fonction "click"

analyseBtn.addEventListener("click",()=> {

  const text = textarea.value.trim(); // supprime espace inutile

    // verifier si le message n'est pas vide 
    if(!text){
        alert("veuillez entrer un message");
        return
    }
    analysetext(text); 
}
)

// fonction pour envoyer le texte au back-end
function analysetext(text) {
    fetch("analyse.php", { 
        method: "POST",         
        headers: {
            "Content-Type": "application/json" 
        },
        body: JSON.stringify({ message: text }) 
    })
    .then(response => response.json()) // Récupération et parsing automatique de la réponse JSON
    .then(data => {
        // Vérification si le backend renvoie une erreur
        if (data.error) {
            alert("Erreur : " + data.error);
            return;
        }
        handleResult(text, data); // Traitement de la réponse et affichage
    })}

    // fonction pour traiter les réponses

    function handleResult(text,data){
        const analysis = {
        text: text,
        degreeUrgency: data.degreeUrgency,        
        sentimentAnalyses: data.sentimentAnalyses
        };

        analyses.push(analysis);
        sortAnalyses();
        renderResults();
    }


  // constante pour attribuer une valeur numerique a l'urgence 
  
  const URGENCY_PRIORITY = {
    high: 3,
    medium: 2,
    low: 1
};

// constante pour attribuer un sentiment 
const SENTIMENT_PRIORITY = {
  positive: 1,
  neutral: 2,
  negative: 3
};


function sortAnalyses() {
    analyses.sort(
        (a, b) => URGENCY_PRIORITY[b.degreeUrgency] - URGENCY_PRIORITY[a.degreeUrgency]
    );
}

function sortAnalysesBySentiment() {
    analyses.sort(
        (a, b) => SENTIMENT_PRIORITY[b.sentimentAnalyses] - SENTIMENT_PRIORITY[a.sentimentAnalyses]
    );
}


// Affichage (exemple simple)
function renderResults() {
    resultsContainer.innerHTML = "";

    analyses.forEach(a => {
        const div = document.createElement("div");
        div.innerHTML = `
            <p><strong>Message :</strong> ${a.text}</p>
            <p><strong>Urgence :</strong> ${a.degreeUrgency}</p>
            <p><strong>Sentiment :</strong> ${a.sentimentAnalyses}</p>
            <hr>
        `;
        resultsContainer.appendChild(div);
    });
}






  

    





