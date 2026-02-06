function rafraichirHorlogeComplete() {
    const conteneur = document.getElementById('dht-widget');
    
    if (conteneur) {
        const maintenant = new Date();

        // 1. Formater la DATE
        const optionsDate = { 
            weekday: 'short', // lun., mar., etc.
            day: 'numeric', 
            month: 'long', 
            year: 'numeric' 
        };
        const dateFr = maintenant.toLocaleDateString('fr-FR', optionsDate);

        // 2. Formater l'HEURE
        const heureFr = maintenant.toLocaleTimeString('fr-FR');

        // 3. Affichage final : Majuscule sur le jour + Heure
        const texteFinal = dateFr.charAt(0).toUpperCase() + dateFr.slice(1) + " • " + heureFr;
        
        conteneur.innerHTML = "🕒 " + texteFinal;
    }
}

// Mettre à jour toutes les secondes
setInterval(rafraichirHorlogeComplete, 1000);

// Lancer immédiatement
document.addEventListener('DOMContentLoaded', rafraichirHorlogeComplete);