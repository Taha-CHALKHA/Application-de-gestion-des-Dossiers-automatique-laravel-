<?php
/**
 * Script pour convertir les fichiers .doc en .docx
 * Nécessite LibreOffice installé sur le système
 */

echo "=== Conversion des fichiers .doc vers .docx ===\n\n";

$folders = ['titre', 'non_titre', 'mixte'];
$storagePath = __DIR__ . '/storage/app/word/';

foreach ($folders as $folder) {
    $folderPath = $storagePath . $folder;
    if (!is_dir($folderPath)) {
        echo "Dossier $folder non trouvé, ignoré.\n";
        continue;
    }
    
    echo "Traitement du dossier: $folder\n";
    
    $files = glob($folderPath . '/*.doc');
    if (empty($files)) {
        echo "  Aucun fichier .doc trouvé.\n";
        continue;
    }
    
    foreach ($files as $file) {
        $filename = basename($file);
        $docxFile = str_replace('.doc', '.docx', $file);
        
        if (file_exists($docxFile)) {
            echo "  $filename: Le fichier .docx existe déjà, ignoré.\n";
            continue;
        }
        
        echo "  Conversion de $filename... ";
        
        // Commande LibreOffice pour convertir .doc vers .docx
        $command = sprintf(
            'soffice --headless --convert-to docx --outdir "%s" "%s"',
            dirname($file),
            $file
        );
        
        $output = [];
        $returnCode = 0;
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0 && file_exists($docxFile)) {
            echo "OK\n";
        } else {
            echo "ERREUR\n";
            echo "    Commande: $command\n";
            echo "    Sortie: " . implode("\n    ", $output) . "\n";
        }
    }
}

echo "\n=== Conversion terminée ===\n";
echo "\nNote: Si la conversion a échoué, vous pouvez:\n";
echo "1. Installer LibreOffice: https://www.libreoffice.org/\n";
echo "2. Ou ouvrir manuellement chaque fichier .doc dans Word/LibreOffice et les sauvegarder en .docx\n";
echo "3. Ou utiliser un service en ligne de conversion\n"; 