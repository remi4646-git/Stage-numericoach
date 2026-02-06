document.addEventListener('DOMContentLoaded', function() {
    const bouton = document.getElementById('dark-mode-toggle');
    const body = document.body;

    bouton.addEventListener('click', function() {
        // La fonction toggle ajoute la classe si elle manque, et l'enlève si elle est là
        body.classList.toggle('dark-mode');

        // Changer l'icône selon le mode
        if (body.classList.contains('dark-mode')) {
            bouton.textContent = '☀️';
        } else {
            bouton.textContent = '🌙';
        }
    });
});