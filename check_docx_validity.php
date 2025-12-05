<?php
$folders = ['titre', 'non_titre', 'mixte'];
$storagePath = __DIR__ . '/storage/app/word/';
echo "=== Vérification des fichiers .docx ===\n\n";
foreach ($folders as $folder) {
    $folderPath = $storagePath . $folder;
    if (!is_dir($folderPath)) continue;
    $files = glob($folderPath . '/*.docx');
    if (empty($files)) {
        echo "Aucun .docx dans $folder\n";
        continue;
    }
    echo "Dossier $folder :\n";
    foreach ($files as $file) {
        $zip = new ZipArchive();
        $res = $zip->open($file);
        if ($res === TRUE) {
            if ($zip->locateName('word/document.xml') !== false) {
                echo "  ".basename($file)." : OK\n";
            } else {
                echo "  ".basename($file)." : PAS UN VRAI DOCX (manque document.xml)\n";
            }
            $zip->close();
        } else {
            echo "  ".basename($file)." : CORROMPU ou PAS UN ZIP\n";
        }
    }
    echo "\n";
}
echo "=== Fin de la vérification ===\n";
