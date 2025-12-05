<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalDemandes = \DB::table('demandes')->count();
        $demandesMois = \DB::table('demandes')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();
        $totalUsers = User::count();

        // Liste des années disponibles
        $annees = \DB::table('demandes')
            ->selectRaw('YEAR(created_at) as annee')
            ->distinct()
            ->orderByDesc('annee')
            ->pluck('annee');
        $anneeChoisie = $request->input('annee_graph', now()->year);

        // Evolution des dossiers par mois pour l'année choisie
        $demandesParMois = [];
        for ($m = 1; $m <= 12; $m++) {
            $demandesParMois[] = \DB::table('demandes')
                ->whereYear('created_at', $anneeChoisie)
                ->whereMonth('created_at', $m)
                ->count();
        }

        // Derniers utilisateurs inscrits
        $derniersUsers = User::orderByDesc('created_at')->limit(5)->get();

        // Derniers dossiers créés
        $derniersDemandes = \DB::table('demandes')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Statistiques par type
        $types = ['boxe1' => 'Titre', 'boxe2' => 'Non titre', 'boxe3' => 'Mixte'];
        $statsTypes = [];
        foreach ($types as $key => $label) {
            $statsTypes[$label] = \DB::table('demandes')->where('type', $key)->count();
        }

        return view('admin.dashboard', compact(
            'totalDemandes', 'demandesMois', 'totalUsers',
            'demandesParMois', 'derniersUsers', 'derniersDemandes', 'statsTypes', 'types',
            'annees', 'anneeChoisie'
        ));
    }

    public function dossiers(Request $request)
    {
        $query = \DB::table('demandes')
            ->join('users', 'demandes.user_id', '=', 'users.id')
            ->select('demandes.*', 'users.nom', 'users.prenom', 'users.name');

        // Filtrage par période
        if ($request->filled('periode')) {
            $now = Carbon::now();
            switch ($request->periode) {
                case 'jour':
                    $query->whereDate('demandes.created_at', $now->toDateString());
                    break;
                case 'semaine':
                    $query->whereBetween('demandes.created_at', [
                        $now->startOfWeek()->toDateString(),
                        $now->endOfWeek()->toDateString()
                    ]);
                    break;
                case 'mois':
                    $query->whereYear('demandes.created_at', $now->year)
                          ->whereMonth('demandes.created_at', $now->month);
                    break;
                case 'annee':
                    $query->whereYear('demandes.created_at', $now->year);
                    break;
                case 'annee_precise':
                    if ($request->filled('annee')) {
                        $query->whereYear('demandes.created_at', $request->annee);
                    }
                    break;
            }
        }
        // Filtrage par province
        if ($request->filled('province_id')) {
            $query->where('demandes.province_id', $request->province_id);
        }

        $demandes = $query->orderByDesc('demandes.created_at')->paginate(15);
        return view('admin.dossiers', compact('demandes'));
    }

    // Suppression d'une demande (admin)
    public function deleteDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            return redirect()->route('admin.dossiers')->with('error', 'Demande introuvable.');
        }
        \DB::table('demandes')->where('id', $id)->delete();
        return redirect()->route('admin.dossiers')->with('success', 'Demande supprimée avec succès.');
    }

    public function editDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            return redirect()->route('admin.dossiers')->with('error', 'Demande introuvable.');
        }
        $provinces = \App\Province::all();
        return view('admin.edit_demande', compact('demande', 'provinces'));
    }

    public function updateDemande(Request $request, $id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            return redirect()->route('admin.dossiers')->with('error', 'Demande introuvable.');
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
        return redirect()->route('admin.dossiers')->with('success', 'Demande modifiée avec succès.');
    }

    public function users()
    {
        $users = \App\Models\User::orderByDesc('created_at')->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function showUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.show_user', compact('user'));
    }

    public function editUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $request->validate([
            'name' => 'nullable|string|max:255',
            'nom' => 'nullable|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
        ]);
        $user->name = $request->name ?? $user->name;
        $user->nom = $request->nom ?? $user->nom;
        $user->prenom = $request->prenom ?? $user->prenom;
        $user->email = $request->email;
        $user->save();
        return redirect()->route('admin.users')->with('success', 'Utilisateur modifié avec succès.');
    }

    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'Utilisateur supprimé avec succès.');
    }

    // Affiche un dossier individuel pour impression (admin)
    public function showDemande($id)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            abort(404, 'Demande introuvable.');
        }
        $province = \App\Province::find($demande->province_id);
        $user = \App\Models\User::find($demande->user_id);
        return view('show_demande', compact('demande', 'province', 'user'));
    }

    // Générer et télécharger un Word personnalisé pour un dossier (admin)
    public function generateWordById($id, $filename = null)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            abort(404, 'Demande introuvable.');
        }
        $province = \App\Province::find($demande->province_id);
        $provinceNom = $province ? $province->nom : '';
        $folder = match($demande->type) {
            'boxe1' => 'titre',
            'boxe2' => 'non_titre',
            'boxe3' => 'mixte',
            default => 'titre',
        };
        if ($filename === null) {
            abort(404, 'Aucun fichier Word précisé.');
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

    // Aperçu HTML du Word personnalisé pour un dossier (admin)
    public function viewWordById($id, $filename)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            abort(404, 'Demande introuvable.');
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
        $phpWord = \PhpOffice\PhpWord\IOFactory::load($tempFile);
        $htmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'HTML');
        ob_start();
        $htmlWriter->save('php://output');
        $html = ob_get_clean();
        @unlink($tempFile);
        return response($html);
    }

    // Générer un PDF à partir d'un Word personnalisé pour un dossier (admin)
    public function pdfWordById($id, $filename)
    {
        $demande = \DB::table('demandes')->where('id', $id)->first();
        if (!$demande) {
            abort(404, 'Demande introuvable.');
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

    // Méthode pour injecter les propriétés dans le Word (AdminController)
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

    // Méthode pour générer un tableau Word avec des bordures (AdminController)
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
