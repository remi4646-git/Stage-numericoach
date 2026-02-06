<?php



// URL du flux RSS de Korben
$feedUrl = 'https://korben.info/feed';

// --- Début du rendu HTML ---
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Lecteur de Flux RSS Korben</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .article { border-bottom: 1px solid #ccc; padding: 15px 0; }
        .article:last-child { border-bottom: none; }
        .article h2 { margin-top: 0; }
        .article small { color: #666; display: block; margin-bottom: 5px; }
        /* Style pour le contenu encodé */
        .article .content-encoded img { max-width: 100%; height: auto; }
    </style>
</head>
<body>

    <h1>Flux RSS du Blog Korben</h1>
    
    <?php
    try {
        // Étape 2 : Charger le flux RSS avec simplexml_load_file
        // Cela charge l'URL et retourne un objet SimpleXMLElement
        $rss = simplexml_load_file($feedUrl);

        if ($rss === false) {
             throw new \Exception("Impossible de charger le flux RSS via simplexml_load_file.");
        }

        // Le canal (channel) est le conteneur principal du flux RSS 2.0
        $channel = $rss->channel;
        
        // Afficher les informations du canal (le blog lui-même)
        echo '<p><i>', htmlspecialchars((string) $channel->description), '</i></p>';

        $count = 0;
        $maxItems = 10; // Limiter à 10 articles pour la démo

        // Étape 3 : Parcourir les éléments du canal (les articles sont dans <item>)
        foreach ($channel->item as $item) {
            if ($count >= $maxItems) {
                break;
            }
            
            // Récupérer et formater la date
            // Le format de la date est généralement 'pubDate' dans l'élément <item>
            $pubDate = (string) $item->pubDate;
            $timestamp = strtotime($pubDate); // Convertir la date en timestamp
            $date = date('d/m/Y H:i', $timestamp);
            
            // Afficher l'article
            echo '<div class="article">';
            echo '<h2><a href="', htmlspecialchars((string) $item->link), '" target="_blank">';
            echo htmlspecialchars((string) $item->title);
            echo '</a></h2>';
            
            echo '<small>Publié le : ', $date, '</small>';
            
            // Récupérer le contenu encodé (content:encoded)
            
            $contentEncoded = null;
            $contentNamespace = $item->children('http://purl.org/rss/1.0/modules/content/');

            if (isset($contentNamespace->encoded)) {
                // Utiliser le contenu encodé (le contenu HTML de l'article)
        
                $contentEncoded = (string) $contentNamespace->encoded;
                echo '<div class="content-encoded">', $contentEncoded, '</div>'; 
            } else {
                // Afficher la description simple (si pas de contenu encodé)
                echo '<p>', htmlspecialchars((string) $item->description), '</p>';
            }

            echo '</div>';

            $count++;
        }

    } catch (\Exception $e) {
        // Gérer les erreurs (ex: URL inaccessible, format invalide)
        echo '<p style="color: red;">Erreur lors du chargement du flux : ', htmlspecialchars($e->getMessage()), '</p>';
    }
    ?>

    <p style="text-align: center; margin-top: 30px;">
        <a href="<?php echo $feedUrl; ?>" target="_blank">Lien vers le flux XML</a>
    </p>

</body>
</html>