function doGet() {
  return HtmlService.createTemplateFromFile('Index')
    .evaluate()
    .setTitle('Météo Numericoach | Workspace Edition')
    .addMetaTag('viewport', 'width=device-width, initial-scale=1')
    .setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL);
}

// Récupère la liste des noms depuis l'onglet "Collaborateurs" (colonne A)
function getTeamMembersFromSheet() {
  try {
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const sheet = ss.getSheetByName("Collaborateurs");
    if (!sheet) return ["Erreur : Onglet 'Collaborateurs' introuvable"];
    const lastRow = sheet.getLastRow();
    if (lastRow < 1) return [];
    const values = sheet.getRange(1, 1, lastRow, 1).getValues();
    return values.map(row => row[0]).filter(name => name && name.toString().trim() !== "").sort();
  } catch (e) {
    return ["Erreur : " + e.toString()];
  }
}

function getDriveFiles() {
  try {
    const ss = SpreadsheetApp.getActiveSpreadsheet();
    const sheetConfig = ss.getSheetByName("Config");
    const folderId = sheetConfig.getRange("B1").getValue();
    const folder = DriveApp.getFolderById(folderId);
    const files = folder.getFiles();
    const fileList = [];
    while (files.hasNext()) {
      const file = files.next();
      fileList.push({ name: file.getName(), url: file.getUrl() });
    }
    return fileList;
  } catch (e) { return [{name: "Dossier introuvable", url: "#"}]; }
}

function callGemini(userInput) {
  const apiKey = PropertiesService.getScriptProperties().getProperty('GEMINI_API_KEY');
  if (!apiKey) return "Erreur : Clé API manquante.";
  try {
    // 1. On liste les modèles pour trouver celui qui est disponible (v1beta)
    const listUrl = "https://generativelanguage.googleapis.com/v1beta/models?key=" + apiKey;
    const modelsData = JSON.parse(UrlFetchApp.fetch(listUrl).getContentText());
    const availableModel = modelsData.models.find(m => m.supportedGenerationMethods.includes("generateContent"));
    
    // 2. On prépare l'URL de génération
    const genUrl = `https://generativelanguage.googleapis.com/v1beta/${availableModel.name}:generateContent?key=${apiKey}`;
    
    // 3. Instruction système complète pour un résultat structuré
    const systemInstruction = "Tu es un coach en management et un expert en dynamique d'équipe spécialisé dans le télétravail. Ta mission est lorsque je te pose une question ou que je te demande une idée, génère une activité de \"météo personnelle\" originale pour démarrer ma réunion d'équipe du lundi matin en prenant en compte les contrainte de l’activité (adapté au télétravail, rapide moins de 5 minutes, le thème doit permettre de partager son état d'esprit après le week-end de manière créative ou ludique. Propose à chaque fois un angle différent (ex: météo classique, météo via un objet,via un moodboard et dans ce cas donne des idées, via une couleur, via une playlist, via un emoji, via un GIF, etc.). Ta réponse doit être structurée : nom de l’activité, la consigne (claire et courte), une astuce pour moi pour rebondir sur les réponses de l’équipe et créer du lien.";

    const payload = { 
      "contents": [{ 
        "parts": [{ 
          "text": systemInstruction + "\n\nWeek-end / Humeur de l'utilisateur : " + userInput 
        }] 
      }] 
    };

    const response = UrlFetchApp.fetch(genUrl, { 
      "method": "post", 
      "contentType": "application/json", 
      "payload": JSON.stringify(payload) 
    });
    
    return JSON.parse(response.getContentText()).candidates[0].content.parts[0].text;
  } catch (e) { 
    return "Erreur IA : " + e.toString(); 
  }
}
function logAction(userName, actionType, detail) {
  try {
    const sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName("Stats");
    sheet.appendRow([new Date(), userName, actionType, detail]);
    return "OK";
  } catch (e) { return "Erreur Log"; }
}