document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('meteo-refresh');
    const tempElement = document.getElementById('meteo-temp');
    const iconeElement = document.getElementById('meteo-icone');
    const descElement = document.getElementById('meteo-desc');
    const infoBox = document.getElementById('meteo-info');
    const loader = document.getElementById('meteo-loader');

    function demarrerDetection() {
        loader.style.display = "block";
        infoBox.classList.add('hidden');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (pos) => appelerMeteo(pos.coords.latitude, pos.coords.longitude),
                () => appelerMeteo(48.85, 2.35) // Paris par défaut 
            );
        } else {
            appelerMeteo(48.85, 2.35);
        }
    }

    async function appelerMeteo(lat, lon) {
        try {
            const apiURL = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true`;
            const reponse = await fetch(apiURL);
            const data = await reponse.json();

            const temp = Math.round(data.current_weather.temperature);
            
            // Mise à jour de l'affichage
            tempElement.textContent = temp + "°C";
            descElement.textContent = (lat === 48.85) ? "Météo (Paris)" : "Météo Locale";
            
            // Logique de l'icône dynamique
            if (temp <= 0) iconeElement.textContent = "❄️";
            else if (temp > 0 && temp <= 15) iconeElement.textContent = "☁️";
            else if (temp > 15 && temp <= 25) iconeElement.textContent = "⛅";
            else iconeElement.textContent = "☀️";

        } catch (err) {
            tempElement.textContent = "??";
            descElement.textContent = "Erreur API";
        } finally {
            loader.style.display = "none";
            infoBox.classList.remove('hidden');
        }
    }

    btn.addEventListener('click', demarrerDetection);
    demarrerDetection();
});