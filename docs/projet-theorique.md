## Vue d'ensemble théorique du projet

Ce document résume le fonctionnement des parties clés: génération/modification de documents Word, conversion/affichage PDF, et affichage des graphiques dans l'administration.

### 1) Génération et modification des documents Word

- **Bibliothèque utilisée**: PhpOffice PhpWord (`TemplateProcessor`) pour faire du publipostage dans des modèles `.docx`.
- **Emplacement des modèles**: `storage/app/word/{type}/` où `{type}` ∈ `titre`, `non_titre`, `mixte`.
  - Le type provient du champ `demandes.type` (`boxe1`→`titre`, `boxe2`→`non_titre`, `boxe3`→`mixte`).
- **Accès/Routes**:
  - `GET /admin/dossiers/{id}/word/{filename}` → génère et télécharge le `.docx` personnalisé.
  - `GET /admin/dossiers/{id}/word-view/{filename}` → prévisualise en HTML (Word → HTML).
  - `GET /admin/dossiers/{id}/word-pdf/{filename}` → exporte en PDF (Word → HTML → PDF).

#### Balises (placeholders) disponibles dans les modèles

Ces balises doivent exister dans le `.docx` (ex: `{{sujet}}` → en PhpWord, ce sont des champs texte remplacés par `setValue('sujet', ...)`). Les principales valeurs injectées sont:

- `sujet`
- `province`
- `bachaouite`
- `commune`
- `numero_bo`
- `date_sortie_bo` (formatée `d/m/Y`)
- `date_sortie_bo_plus_2mois` (date calculée `+2 months`)

D'autres valeurs peuvent être injectées selon le contexte (ex: propriétés liées à la demande via `injectProprietesInWord`). Pour des tableaux répétés (listes), on utilise généralement des sections/clones dans `TemplateProcessor`.

#### Flux de génération Word

1. Sélection du modèle par type (`titre`/`non_titre`/`mixte`).
2. Vérification du format `.docx` (obligatoire pour `TemplateProcessor`).
3. Ouverture du modèle, remplacement des balises via `setValue(...)`.
4. Sauvegarde dans un fichier temporaire ou téléchargement direct selon l'action.

#### Conversion .doc → .docx (si nécessaire)

`TemplateProcessor` ne gère pas `.doc`. Si un fichier `.doc` est chargé, il est converti automatiquement en `.docx` via LibreOffice en mode headless:

- Commande utilisée: `soffice --headless --convert-to docx --outdir <dossier> <fichier.doc>`
- Ensuite le `.docx` généré est utilisé comme source pour le publipostage.

#### Prévisualisation HTML et export PDF

Pour afficher ou exporter:

1. Le `.docx` personnalisé est chargé avec PhpWord (`IOFactory::load`).
2. Il est exporté en HTML (`createWriter(..., 'HTML')`).
3. Pour le PDF, le HTML est ensuite rendu par Dompdf pour produire un `.pdf` téléchargeable.

### 2) Tableau de bord Admin et graphiques

- **Route/Droits**: `GET /admin` (middleware `auth` + `is_admin`).
- **Contrôleur**: `AdminController@dashboard` calcule les agrégations nécessaires.
- **Vue**: `resources/views/admin/dashboard.blade.php` rend les cartes de KPI et le graphique.
- **Librairie de graphes**: Chart.js via CDN.

#### Données du graphe

- Sélection d'année (`annee_graph`), liste des années disponibles extraite de `demandes.created_at`.
- Calcul des comptes mensuels (janvier→décembre) pour l'année choisie.
- La vue reçoit `demandesParMois` et instancie un graphique barres Chart.js.

#### Modifier/ajouter un indicateur dans le graphe

1. Ajouter une nouvelle série de données dans `AdminController@dashboard` (par ex. un autre `datasets` calculé en PHP).
2. Passer la nouvelle variable à la vue via `compact(...)`.
3. Dans `dashboard.blade.php`, ajouter un nouvel objet de dataset dans la configuration Chart.js.

### 3) Bonnes pratiques pour ajouter de nouvelles balises Word

1. Ajouter la balise dans le modèle `.docx` (utiliser un texte unique sans espaces spéciaux, ex: `sujet_dossier`).
2. Dans le contrôleur concerné (admin ou utilisateur), appeler `setValue('sujet_dossier', $valeur)`.
3. Si la donnée nécessite un format (date, devise), la formater côté PHP avant `setValue`.
4. Pour des listes, envisager l'usage de clones de blocs/tableaux de `TemplateProcessor`.

### 4) Emplacements utiles

- Modèles Word: `storage/app/word/titre`, `storage/app/word/non_titre`, `storage/app/word/mixte`
- Contrôleur Admin: `app/Http/Controllers/AdminController.php`
- Routes: `routes/web.php` (groupe `/admin`)
- Vue Dashboard: `resources/views/admin/dashboard.blade.php`

---

Pour toute nouvelle balise ou statistique, suivre les étapes listées ci-dessus. Ce flux garantit la cohérence entre les modèles `.docx`, les données injectées et les visualisations côté admin.


