<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Province;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\TemplateProcessor;
use Dompdf\Dompdf;
use App\Services\WordTableReader;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // Affiche le formulaire de la page d'accueil
    public function showHomeForm()
    {
        $provinces = Province::all();
        $nbDossiers = null;
        $dernierDossier = null;
        if (auth()->check()) {
            $nbDossiers = \DB::table('demandes')->where('user_id', auth()->id())->count();
            $dernierDossier = \DB::table('demandes')->where('user_id', auth()->id())->orderByDesc('created_at')->first();
        }
        return view('home', compact('provinces', 'nbDossiers', 'dernierDossier'));
    }

    // Enregistre la demande et importe le fichier Excel
    public function storeDemande(Request $request)
    {
        $this->validate($request, [
            'sujet' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
            'bachaouite' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'type' => 'required|in:boxe1,boxe2,boxe3',
            'word_file' => 'nullable|file|mimes:doc,docx',
            'numero_bo' => 'required',
        ]);

        // Séparer le numéro et la date
        [$numero_bo, $date_sortie_bo] = explode('|', $request->numero_bo);
        
        // Insérer la demande
        $demandeId = DB::table('demandes')->insertGetId([
            'sujet' => $request->sujet,
            'province_id' => $request->province_id,
            'bachaouite' => $request->bachaouite,
            'commune' => $request->commune,
            'type' => is_array($request->type) ? implode(',', $request->type) : $request->type,
            'user_id' => auth()->id(),
            'numero_bo' => $numero_bo,
            'date_sortie_bo' => $date_sortie_bo,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Traiter le fichier Word si fourni
        if (
            $request->hasFile('word_file')
        ) {
            $file = $request->file('word_file');
            $ext = strtolower($file->getClientOriginalExtension());
            $filePath = $file->getRealPath();
            $usedFilePath = $filePath;
            $tmpDocx = null;
            // Conversion automatique si .doc
            if ($ext === 'doc') {
                $tmpDocx = tempnam(sys_get_temp_dir(), 'word_upload_') . '.docx';
                $cmd = 'soffice --headless --convert-to docx --outdir "' . dirname($tmpDocx) . '" "' . $filePath . '"';
                exec($cmd);
                $converted = str_replace('.doc', '.docx', $filePath);
                // Cherche le .docx généré dans le même dossier temporaire
                $possibleDocx = dirname($filePath) . '/' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.docx';
                if (file_exists($possibleDocx)) {
                    rename($possibleDocx, $tmpDocx);
                    $usedFilePath = $tmpDocx;
                } elseif (file_exists($converted)) {
                    $usedFilePath = $converted;
                } else {
                    session()->flash('error', 'La conversion automatique du fichier .doc en .docx a échoué. Veuillez convertir manuellement.');
                }
            }
            try {
                $wordReader = new WordTableReader();
                $tableData = $wordReader->extractTableData($usedFilePath);
                // Sauvegarder les données des propriétés
                foreach ($tableData as $propriete) {
                    DB::table('proprietes')->insert([
                        'demande_id' => $demandeId,
                        'numero_parcelle' => $propriete['numero_parcelle'],
                        'type_propriete' => $propriete['type_propriete'],
                        'nom_proprietaire' => $propriete['nom_proprietaire'],
                        'adresse_proprietaire' => $propriete['adresse_proprietaire'],
                        'superficie_hectare' => $propriete['superficie_hectare'],
                        'superficie_are' => $propriete['superficie_are'],
                        'superficie_centiare' => $propriete['superficie_centiare'],
                        'notes' => $propriete['notes'],
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
                session()->flash('success', 'Fichier Word traité avec succès. ' . count($tableData) . ' propriétés importées.');
            } catch (\Exception $e) {
                session()->flash('error', 'Erreur lors du traitement du fichier Word: ' . $e->getMessage());
            }
            if ($tmpDocx && file_exists($tmpDocx)) {
                @unlink($tmpDocx);
            }
        }

        $type = is_array($request->type) ? $request->type[0] : $request->type;

        session([
            'infos_demande' => [
                'sujet' => $request->sujet,
                'province_id' => $request->province_id,
                'bachaouite' => $request->bachaouite,
                'commune' => $request->commune,
                'type' => $type,
                'numero_bo' => $numero_bo,
                'date_sortie_bo' => $date_sortie_bo,
            ]
        ]);

        return redirect()->route('dossiers.word', ['type' => $type]);
    }

    // Affiche la liste des modèles Word selon le type choisi
    public function showWordModels($type)
    {
        $folder = match($type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        $files = \Storage::files("word/$folder");
        return view('dossiers', compact('files', 'type'));
    }

    // Génère et télécharge le Word personnalisé
    public function generateWord($type, $filename)
    {
        $infos = session('infos_demande');
        if (!$infos) {
            return redirect('/home')->with('error', 'Session expirée, veuillez recommencer.');
        }
        $province = Province::find($infos['province_id']);
        $provinceNom = $province ? $province->nom : '';
        $folder = match($type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        $templatePath = storage_path("app/word/$folder/$filename");
        if (!file_exists($templatePath)) {
            abort(404);
        }
        $templateProcessor = new TemplateProcessor($templatePath);
        $templateProcessor->setValue('sujet', $infos['sujet']);
        $templateProcessor->setValue('province', $provinceNom);
        $templateProcessor->setValue('bachaouite', $infos['bachaouite']);
        $templateProcessor->setValue('commune', $infos['commune'] ?? '');
        $templateProcessor->setValue('numero_bo', $infos['numero_bo'] ?? '');
        $templateProcessor->setValue('date_sortie_bo', isset($infos['date_sortie_bo']) ? date('d/m/Y', strtotime($infos['date_sortie_bo'])) : '');
        $templateProcessor->setValue('date_sortie_bo_plus_2mois', isset($infos['date_sortie_bo']) ? date('d/m/Y', strtotime($infos['date_sortie_bo'] . ' +2 months')) : '');
        
        // Récupérer les propriétés de la demande (si elle existe)
        $demande = \DB::table('demandes')->where('sujet', $infos['sujet'])->where('user_id', auth()->id())->first();
        if ($demande) {
            $proprietes = \DB::table('proprietes')->where('demande_id', $demande->id)->get();
            $this->injectProprietesInWord($templateProcessor, $proprietes);
        }
        
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $templateProcessor->saveAs($tempFile);
        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    // Affiche les dossiers de l'utilisateur connecté
    public function mesDossiers(Request $request)
    {
        $query = \DB::table('demandes')
            ->where('user_id', auth()->id());

        // Filtrage par période
        if ($request->filled('periode')) {
            $now = Carbon::now();
            switch ($request->periode) {
                case 'jour':
                    $query->whereDate('created_at', $now->toDateString());
                    break;
                case 'semaine':
                    $query->whereBetween('created_at', [
                        $now->startOfWeek()->toDateString(),
                        $now->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'mois':
                    $query->whereYear('created_at', $now->year)
                          ->whereMonth('created_at', $now->month);
                    break;
                case 'annee':
                    $query->whereYear('created_at', $now->year);
                    break;
                case 'annee_precise':
                    if ($request->filled('annee')) {
                        $query->whereYear('created_at', $request->annee);
                    }
                    break;
            }
        }
        // Filtrage par province
        if ($request->filled('province_id')) {
            $query->where('province_id', $request->province_id);
        }

        $demandes = $query->orderByDesc('created_at')->paginate(10);
        return view('mes_dossiers', compact('demandes'));
    }

    // Suppression d'une demande (utilisateur)
    public function deleteDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            return redirect()->route('mes.dossiers')->with('error', 'Demande introuvable ou accès refusé.');
        }
        \DB::table('demandes')->where('id', $id)->delete();
        return redirect()->route('mes.dossiers')->with('success', 'Demande supprimée avec succès.');
    }

    // Affiche le formulaire d'édition d'une demande (utilisateur)
    public function editDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            return redirect()->route('mes.dossiers')->with('error', 'Demande introuvable ou accès refusé.');
        }
        $provinces = \App\Province::all();
        return view('edit_demande', compact('demande', 'provinces'));
    }

    // Met à jour une demande (utilisateur)
    public function updateDemande(Request $request, $id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            return redirect()->route('mes.dossiers')->with('error', 'Demande introuvable ou accès refusé.');
        }
        $this->validate($request, [
            'sujet' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
            'bachaouite' => 'required|string|max:255',
            'commune' => 'required|string|max:255',
            'type' => 'required|in:boxe1,boxe2,boxe3',
        ]);
        \DB::table('demandes')->where('id', $id)->update([
            'sujet' => $request->sujet,
            'province_id' => $request->province_id,
            'bachaouite' => $request->bachaouite,
            'commune' => $request->commune,
            'type' => $request->type,
            'updated_at' => now(),
        ]);
        return redirect()->route('dossiers.word', ['type' => $request->type])->with('success', 'Demande modifiée avec succès. Vous pouvez maintenant générer les nouveaux modèles Word.');
    }

    public function generateWordById($id, $filename = null)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            return redirect()->route('mes.dossiers')->with('error', 'Demande introuvable ou accès refusé.');
        }
        $province = Province::find($demande->province_id);
        $provinceNom = $province ? $province->nom : '';
        $folder = match($demande->type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        if ($filename === null || $filename === 'all') {
            $files = \Storage::files("word/$folder");
            $files = array_filter($files, fn($f) => strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'docx');
            if (empty($files)) {
                return back()->with('error', 'Aucun modèle Word .docx à télécharger.');
            }
            $slugSujet = isset($demande->sujet) ? strtolower(preg_replace('/[^a-z0-9]+/i', '_', $demande->sujet)) : 'modeles';
            $zip = new \ZipArchive();
            $zipName = $slugSujet . '_' . $folder . '_' . date('Ymd_His') . '.zip';
            $zipPath = storage_path('app/' . $zipName);
            $nbAdded = 0;
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
                foreach ($files as $file) {
                    $templatePath = storage_path('app/' . $file);
                    if (file_exists($templatePath)) {
                        // Check if file is .docx format (TemplateProcessor only supports .docx)
                        $fileExtension = strtolower(pathinfo($templatePath, PATHINFO_EXTENSION));
                        if ($fileExtension !== 'docx') {
                            continue; // Skip .doc files
                        }
                        
                        try {
                            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);
                            $templateProcessor->setValue('sujet', $demande->sujet);
                            $templateProcessor->setValue('province', $provinceNom);
                            $templateProcessor->setValue('bachaouite', $demande->bachaouite);
                            $templateProcessor->setValue('commune', $demande->commune ?? '');
                            $templateProcessor->setValue('numero_bo', $demande->numero_bo ?? '');
                            $templateProcessor->setValue('date_sortie_bo', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo)) : '');
                                $templateProcessor->setValue('date_sortie_bo_plus_2mois', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo . ' +2 months')) : '');
                            
                            // Récupérer et injecter les propriétés
                            $proprietes = \DB::table('proprietes')->where('demande_id', $demande->id)->get();
                            $this->injectProprietesInWord($templateProcessor, $proprietes);
                            
                            $tempFile = tempnam(sys_get_temp_dir(), 'word');
                            $templateProcessor->saveAs($tempFile);
                            $zip->addFile($tempFile, basename($file));
                            $nbAdded++;
                        } catch (\Throwable $e) {
                            // On ignore ce fichier problématique
                        }
                    }
                }
                $zip->close();
                if ($nbAdded === 0) {
                    @unlink($zipPath);
                    return back()->with('error', 'Aucun modèle Word valide n\'a pu être généré.');
                }
                return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
            } else {
                return back()->with('error', 'Impossible de créer l\'archive ZIP.');
            }
        }
        $templatePath = storage_path("app/word/$folder/$filename");
        if (!file_exists($templatePath)) {
            abort(404);
        }
        
        // Check if file is .docx format (TemplateProcessor only supports .docx)
        $fileExtension = strtolower(pathinfo($templatePath, PATHINFO_EXTENSION));
        if ($fileExtension !== 'docx') {
            return back()->with('error', 'Le fichier "' . $filename . '" doit être au format .docx. Les fichiers .doc ne sont pas supportés.');
        }
        
        try {
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement du fichier Word: ' . $e->getMessage());
        }
        $templateProcessor->setValue('sujet', $demande->sujet);
        $templateProcessor->setValue('province', $provinceNom);
        $templateProcessor->setValue('bachaouite', $demande->bachaouite);
        $templateProcessor->setValue('commune', $demande->commune ?? '');
        $templateProcessor->setValue('numero_bo', $demande->numero_bo ?? '');
        $templateProcessor->setValue('date_sortie_bo', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo)) : '');
        $templateProcessor->setValue('date_sortie_bo_plus_2mois', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo . ' +2 months')) : '');
        
        // Récupérer et injecter les propriétés
        $proprietes = \DB::table('proprietes')->where('demande_id', $demande->id)->get();
        $this->injectProprietesInWord($templateProcessor, $proprietes);
        
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $templateProcessor->saveAs($tempFile);
        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }

    // Affiche un dossier individuel pour impression
    public function showDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            abort(404, 'Demande introuvable ou accès refusé.');
        }
        $province = \App\Province::find($demande->province_id);
        return view('show_demande', compact('demande', 'province'));
    }

    // Aperçu HTML du Word personnalisé pour un dossier
    public function viewWordById($id, $filename)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            abort(404, 'Demande introuvable ou accès refusé.');
        }
        $province = \App\Province::find($demande->province_id);
        $provinceNom = $province ? $province->nom : '';
        $folder = match($demande->type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        $templatePath = storage_path("app/word/$folder/$filename");
        if (!file_exists($templatePath)) {
            abort(404);
        }
        
        // Check if file is .docx format (TemplateProcessor only supports .docx)
        $fileExtension = strtolower(pathinfo($templatePath, PATHINFO_EXTENSION));
        if ($fileExtension !== 'docx') {
            return back()->with('error', 'Le fichier "' . $filename . '" doit être au format .docx. Les fichiers .doc ne sont pas supportés.');
        }
        
        // Générer le Word temporaire personnalisé
        try {
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement du fichier Word: ' . $e->getMessage());
        }
        $templateProcessor->setValue('sujet', $demande->sujet);
        $templateProcessor->setValue('province', $provinceNom);
        $templateProcessor->setValue('bachaouite', $demande->bachaouite);
        $templateProcessor->setValue('commune', $demande->commune ?? '');
        $templateProcessor->setValue('numero_bo', $demande->numero_bo ?? '');
        $templateProcessor->setValue('date_sortie_bo', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo)) : '');
        $templateProcessor->setValue('date_sortie_bo_plus_2mois', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo . ' +2 months')) : '');
        
        // Récupérer et injecter les propriétés
        $proprietes = \DB::table('proprietes')->where('demande_id', $demande->id)->get();
        $this->injectProprietesInWord($templateProcessor, $proprietes);
        
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $templateProcessor->saveAs($tempFile);
        // Lire le contenu Word et l'afficher en HTML (simple)
        $phpWord = \PhpOffice\PhpWord\IOFactory::load($tempFile);
        $htmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'HTML');
        ob_start();
        $htmlWriter->save('php://output');
        $html = ob_get_clean();
        @unlink($tempFile);
        return response($html);
    }

    // Générer un PDF à partir d'un Word personnalisé pour un dossier
    public function pdfWordById($id, $filename)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            abort(404, 'Demande introuvable ou accès refusé.');
        }
        $province = \App\Province::find($demande->province_id);
        $provinceNom = $province ? $province->nom : '';
        $folder = match($demande->type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        $templatePath = storage_path("app/word/$folder/$filename");
        if (!file_exists($templatePath)) {
            abort(404);
        }
        
        // Check if file is .docx format (TemplateProcessor only supports .docx)
        $fileExtension = strtolower(pathinfo($templatePath, PATHINFO_EXTENSION));
        if ($fileExtension !== 'docx') {
            return back()->with('error', 'Le fichier "' . $filename . '" doit être au format .docx. Les fichiers .doc ne sont pas supportés.');
        }
        
        // Générer le Word temporaire personnalisé
        try {
            $templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor($templatePath);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement du fichier Word: ' . $e->getMessage());
        }
        $templateProcessor->setValue('sujet', $demande->sujet);
        $templateProcessor->setValue('province', $provinceNom);
        $templateProcessor->setValue('bachaouite', $demande->bachaouite);
        $templateProcessor->setValue('commune', $demande->commune ?? '');
        $templateProcessor->setValue('numero_bo', $demande->numero_bo ?? '');
        $templateProcessor->setValue('date_sortie_bo', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo)) : '');
        $templateProcessor->setValue('date_sortie_bo_plus_2mois', isset($demande->date_sortie_bo) ? date('d/m/Y', strtotime($demande->date_sortie_bo . ' +2 months')) : '');
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $templateProcessor->saveAs($tempFile);
        // Charger le Word et exporter en HTML
        $phpWord = \PhpOffice\PhpWord\IOFactory::load($tempFile);
        $htmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'HTML');
        ob_start();
        $htmlWriter->save('php://output');
        $html = ob_get_clean();
        @unlink($tempFile);
        // Convertir le HTML en PDF avec Dompdf
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.pathinfo($filename, PATHINFO_FILENAME).'.pdf"'
        ]);
    }

    // Afficher les propriétés d'une demande
    public function showProprietes($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->where('user_id', auth()->id())->first();
        if (!$demande) {
            return redirect()->route('mes.dossiers')->with('error', 'Demande introuvable ou accès refusé.');
        }
        
        $proprietes = \DB::table('proprietes')->where('demande_id', $id)->get();
        $province = \App\Province::find($demande->province_id);
        
        return view('proprietes', compact('demande', 'proprietes', 'province'));
    }

    // Méthode pour injecter les propriétés dans le Word
    private function injectProprietesInWord($templateProcessor, $proprietes)
    {
        if ($proprietes->count() > 0) {
            // Variables pour le tableau des propriétés
            $tableauProprietes = $this->generateWordTable($proprietes);
            $nombreProprietes = $proprietes->count();
            $superficieTotale = 0;
            
            foreach ($proprietes as $index => $propriete) {
                $numero = $index + 1;
                $superficie = $propriete->superficie_hectare + ($propriete->superficie_are / 100) + ($propriete->superficie_centiare / 10000);
                $superficieTotale += $superficie;
            }
            
            // Injecter les variables dans le template
            $templateProcessor->setValue('nombre_proprietes', $nombreProprietes);
            $templateProcessor->setValue('superficie_totale', number_format($superficieTotale, 2));
            $templateProcessor->setValue('tableau_proprietes', $tableauProprietes);
            
            // Variables pour chaque propriété (jusqu'à 10 propriétés)
            for ($i = 1; $i <= 10; $i++) {
                $propriete = $proprietes->get($i - 1);
                if ($propriete) {
                    $templateProcessor->setValue("propriete_{$i}_numero", $i);
                    $templateProcessor->setValue("propriete_{$i}_parcelle", $propriete->numero_parcelle);
                    $templateProcessor->setValue("propriete_{$i}_type", $propriete->type_propriete);
                    $templateProcessor->setValue("propriete_{$i}_proprietaire", $propriete->nom_proprietaire);
                    $templateProcessor->setValue("propriete_{$i}_adresse", $propriete->adresse_proprietaire);
                    $templateProcessor->setValue("propriete_{$i}_superficie", 
                        ($propriete->superficie_hectare > 0 ? $propriete->superficie_hectare . ' ha ' : '') .
                        ($propriete->superficie_are > 0 ? $propriete->superficie_are . ' a ' : '') .
                        ($propriete->superficie_centiare > 0 ? $propriete->superficie_centiare . ' ca' : '')
                    );
                    $templateProcessor->setValue("propriete_{$i}_notes", $propriete->notes ?: '');
                } else {
                    // Vider les variables si pas de propriété
                    $templateProcessor->setValue("propriete_{$i}_numero", '');
                    $templateProcessor->setValue("propriete_{$i}_parcelle", '');
                    $templateProcessor->setValue("propriete_{$i}_type", '');
                    $templateProcessor->setValue("propriete_{$i}_proprietaire", '');
                    $templateProcessor->setValue("propriete_{$i}_adresse", '');
                    $templateProcessor->setValue("propriete_{$i}_superficie", '');
                    $templateProcessor->setValue("propriete_{$i}_notes", '');
                }
            }
        } else {
            // Si pas de propriétés, vider toutes les variables
            $templateProcessor->setValue('nombre_proprietes', '0');
            $templateProcessor->setValue('superficie_totale', '0');
            $templateProcessor->setValue('tableau_proprietes', 'Aucune propriété');
            
            for ($i = 1; $i <= 10; $i++) {
                $templateProcessor->setValue("propriete_{$i}_numero", '');
                $templateProcessor->setValue("propriete_{$i}_parcelle", '');
                $templateProcessor->setValue("propriete_{$i}_type", '');
                $templateProcessor->setValue("propriete_{$i}_proprietaire", '');
                $templateProcessor->setValue("propriete_{$i}_adresse", '');
                $templateProcessor->setValue("propriete_{$i}_superficie", '');
                $templateProcessor->setValue("propriete_{$i}_notes", '');
            }
        }
    }

    // Méthode pour générer un tableau Word avec des bordures


    private function generateWordTable($proprietes)
    {
        // Créer un tableau HTML formaté qui sera converti en Word
        $html = '<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; border-collapse: collapse;">';
        
        // En-têtes du tableau
        $html .= '<tr style="background-color: #CCCCCC; font-weight: bold;">';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">N° Parcelle</th>';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">Type</th>';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">Propriétaire</th>';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">Adresse</th>';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">Superficie</th>';
        $html .= '<th style="text-align: center; padding: 8px; border: 1px solid #000;">Notes</th>';
        $html .= '</tr>';
        
        // Ajouter les données
        foreach ($proprietes as $propriete) {
            $html .= '<tr>';
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($propriete->numero_parcelle) . '</td>';
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($propriete->type_propriete) . '</td>';
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($propriete->nom_proprietaire) . '</td>';
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($propriete->adresse_proprietaire) . '</td>';
            
            // Formater la superficie
            $superficie = '';
            if ($propriete->superficie_hectare > 0) $superficie .= $propriete->superficie_hectare . ' ha ';
            if ($propriete->superficie_are > 0) $superficie .= $propriete->superficie_are . ' a ';
            if ($propriete->superficie_centiare > 0) $superficie .= $propriete->superficie_centiare . ' ca';
            
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($superficie) . '</td>';
            $html .= '<td style="padding: 8px; border: 1px solid #000;">' . htmlspecialchars($propriete->notes ?: '') . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</table>';
        
        return $html;
    }
}
