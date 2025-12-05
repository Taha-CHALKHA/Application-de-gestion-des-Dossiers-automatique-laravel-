<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;

class WordTableReader
{
    public function extractTableData($filePath)
    {
        try {
            $phpWord = IOFactory::load($filePath);
            $sections = $phpWord->getSections();
            $tableData = [];

            foreach ($sections as $section) {
                $elements = $section->getElements();
                foreach ($elements as $element) {
                    if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                        $tableData = $this->parseTable($element);
                        break 2; // Sortir des deux boucles après avoir trouvé le premier tableau
                    }
                }
            }

            return $tableData;
        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de la lecture du fichier Word: ' . $e->getMessage());
        }
    }

    private function parseTable($table)
    {
        $rows = $table->getRows();
        $tableData = [];
        
        // Ignorer la première ligne (en-têtes)
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $cells = $row->getCells();
            
            if (count($cells) >= 6) {
                $rowData = [
                    'numero_parcelle' => $this->extractText($cells[0]),
                    'type_propriete' => $this->extractText($cells[1]),
                    'nom_proprietaire' => $this->extractText($cells[2]),
                    'adresse_proprietaire' => $this->extractText($cells[3]),
                    'superficie_hectare' => $this->parseSuperficie($this->extractText($cells[4]), 'hectare'),
                    'superficie_are' => $this->parseSuperficie($this->extractText($cells[4]), 'are'),
                    'superficie_centiare' => $this->parseSuperficie($this->extractText($cells[4]), 'centiare'),
                    'notes' => $this->extractText($cells[5])
                ];
                
                // Ne pas ajouter les lignes vides
                if (!empty(trim($rowData['numero_parcelle']))) {
                    $tableData[] = $rowData;
                }
            }
        }
        
        return $tableData;
    }

    private function extractText($cell)
    {
        $text = '';
        $elements = $cell->getElements();
        
        foreach ($elements as $element) {
            if ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                $text .= $element->getText();
            } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                $textElements = $element->getElements();
                foreach ($textElements as $textElement) {
                    if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                        $text .= $textElement->getText();
                    }
                }
            }
        }
        
        return trim($text);
    }

    private function parseSuperficie($superficieText, $type)
    {
        // Le texte de superficie contient généralement 3 valeurs séparées
        // Format attendu: "00 05 31" (hectare are centiare)
        $parts = preg_split('/\s+/', trim($superficieText));
        
        if (count($parts) >= 3) {
            switch ($type) {
                case 'hectare':
                    return floatval($parts[0]);
                case 'are':
                    return floatval($parts[1]);
                case 'centiare':
                    return floatval($parts[2]);
            }
        }
        
        return 0;
    }
} 