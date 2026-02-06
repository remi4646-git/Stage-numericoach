(function() {
    function actualiserHeure() {
        const conteneur = document.getElementById('horloge-temps-reel');
        if (!conteneur) return;

        const maintenant = new Date();
        const heures = maintenant.getHours().toString().padStart(2, '0');
        const minutes = maintenant.getMinutes().toString().padStart(2, '0');
        const secondes = maintenant.getSeconds().toString().padStart(2, '0');

        conteneur.textContent = `${heures}:${minutes}:${secondes}`;
    }

    // Lance l'horloge toutes les secondes
    setInterval(actualiserHeure, 1000);
    
    // Premier affichage immédiat
    window.addEventListener('load', actualiserHeure);
})();