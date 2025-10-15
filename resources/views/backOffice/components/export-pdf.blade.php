<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réponses de {{ $enqueteur->nom }}</title>
    <style>
        @page {
            margin: 2.5cm 2cm;
            size: A4;

            @bottom-right {
                content: "Page " counter(page) " sur " counter(pages);
                font-size: 9px;
                color: #666;
                font-family: "Times New Roman", Times, serif;
            }
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12px;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
            background-color: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #1a365d;
        }

        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 10px 0;
            text-transform: uppercase;
            color: #1a365d;
            letter-spacing: 1px;
        }

        .header p {
            margin: 5px 0;
            font-size: 13px;
        }

        .info-section {
            margin-bottom: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
        }

        .info-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .info-row {
            display: table-row;
        }

        .info-cell {
            display: table-cell;
            padding: 8px 5px;
            vertical-align: top;
            border-bottom: 1px solid #dee2e6;
        }

        .info-label {
            font-weight: bold;
            width: 160px;
            color: #495057;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            color: #495057;
        }

        .responses-section {
            margin-top: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 1px solid #1a365d;
            text-transform: uppercase;
            color: #1a365d;
        }

        .response-item {
            margin-bottom: 25px;
            page-break-inside: avoid;
            padding: 15px;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            background-color: #fff;
        }

        .question-header {
            display: flex;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .question-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #1a365d;
            color: white;
            border-radius: 3px;
            font-size: 11px;
        }

        .question-title {
            font-weight: bold;
            font-size: 14px;
            flex-grow: 1;
            color: #212529;
        }

        .required-badge {
            font-size: 9px;
            padding: 3px 6px;
            border-radius: 3px;
            margin-left: 10px;
            background-color: #dc3545;
            color: white;
            font-weight: bold;
        }

        .response-content {
            margin-left: 34px;
            padding: 12px;
            border-left: 3px solid #1a365d;
            background-color: #f8f9fa;
            border-radius: 0 4px 4px 0;
        }

        .response-text {
            word-wrap: break-word;
            color: #212529;
        }

        .response-empty {
            color: #6c757d;
            font-style: italic;
        }

        .geo-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .geo-row {
            display: table-row;
        }

        .geo-cell {
            display: table-cell;
            padding: 5px 0;
            vertical-align: top;
        }

        .geo-label {
            font-weight: bold;
            width: 90px;
            color: #495057;
        }

        .response-image {
            max-width: 100%;
            max-height: 250px;
            margin: 10px 0;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            display: block;
        }

        .image-info {
            font-size: 10px;
            margin-top: 5px;
            color: #6c757d;
        }

        .file-info {
            display: flex;
            align-items: center;
            padding: 8px 0;
        }

        .file-icon {
            width: 24px;
            height: 24px;
            margin-right: 10px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #495057;
            color: white;
            border-radius: 3px;
            font-size: 10px;
        }

        .file-details {
            font-weight: bold;
            color: #212529;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 12px;
        }

        .page-break {
            page-break-before: always;
        }

        /* Icônes simplifiées */
        .icon-text:before {
            content: "T";
        }

        .icon-email:before {
            content: "@";
        }

        .icon-long-text:before {
            content: "¶";
        }

        .icon-number:before {
            content: "#";
        }

        .icon-list:before {
            content: "→";
        }

        .icon-multiple:before {
            content: "✓";
        }

        .icon-image:before {
            content: "IMG";
            font-size: 9px;
        }

        .icon-file:before {
            content: "PDF";
            font-size: 9px;
        }

        .icon-geo:before {
            content: "📍";
            font-size: 11px;
        }

        .icon-default:before {
            content: "?";
        }

        .bloc-container {
            margin-left: 10px;
        }

        .bloc-item {
            margin-bottom: 15px;
            padding: 12px;
            background-color: #fff;
            border: 1px solid #e9ecef;
            border-left: 4px solid #1a365d;
            border-radius: 0 4px 4px 0;
            page-break-inside: avoid;
        }

        .bloc-title {
            font-weight: bold;
            margin-bottom: 10px;
            color: #1a365d;
            font-size: 13px;
        }

        .bloc-field {
            margin-bottom: 6px;
            line-height: 1.6;
        }

        .bloc-field-label {
            font-weight: bold;
            color: #495057;
            display: inline-block;
            min-width: 130px;
            font-size: 12px;
        }

        .bloc-field-value {
            color: #212529;
            font-size: 12px;
        }

        .bloc-empty {
            color: #6c757d;
            font-style: italic;
            font-size: 12px;
        }

        .divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <!-- En-tête -->
    <div class="header">
        <h1>Réponses du Candidat</h1>
        <p>{{ $enqueteur->nom }}</p>
        <p>{{ $enqueteur->email }}</p>
        <p>Enquête: {{ $offre->nom_enquete }}</p>
    </div>

    <!-- Informations de la candidature -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-cell info-label">Date de candidature:</div>
                <div class="info-cell">
                    {{ \Carbon\Carbon::parse($candidature->date_postule)->format('d/m/Y à H:i') }}
                </div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Type d'enquêteur:</div>
                <div class="info-cell">{{ ucfirst($candidature->type_enqueteur) }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Statut:</div>
                <div class="info-cell">
                    <span class="status-badge">
                        {{ ucfirst(str_replace('_', ' ', $candidature->status_postule)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Section des réponses -->
    <div class="responses-section">
        <h2 class="section-title">Réponses au formulaire ({{ is_countable($responses) ? count($responses) : 0 }}
            questions)</h2>

        @forelse($responses as $index => $response)
            <div class="response-item">
                <div class="question-header">
                    <span
                        class="question-icon
                        @switch($response->questionFormulaire?->type)
                            @case('texte') icon-text @break
                            @case('email') icon-email @break
                            @case('long_texte') icon-long-text @break
                            @case('nombre') icon-number @break
                            @case('liste') icon-list @break
                            @case('choix_multiple') icon-multiple @break
                            @case('champ_multiple') icon-multiple @break
                            @case('image') icon-image @break
                            @case('geographique') icon-geo @break
                            @default icon-default
                        @endswitch
                    "></span>
                    <span class="question-title">
                        {{ $response->questionFormulaire?->label ?? 'Question supprimée' }}
                    </span>
                </div>

                <div class="response-content">
                    @switch($response->questionFormulaire?->type)
                        @case('geographique')
                            <div class="geo-grid">
                                @if ($response->region)
                                    <div class="geo-row">
                                        <div class="geo-cell geo-label">Région:</div>
                                        <div class="geo-cell">{{ $response->region->region }}</div>
                                    </div>
                                @endif
                                @if ($response->district)
                                    <div class="geo-row">
                                        <div class="geo-cell geo-label">District:</div>
                                        <div class="geo-cell">{{ $response->district->district }}</div>
                                    </div>
                                @endif
                                @if ($response->commune)
                                    <div class="geo-row">
                                        <div class="geo-cell geo-label">Commune:</div>
                                        <div class="geo-cell">{{ $response->commune->commune }}</div>
                                    </div>
                                @endif
                                @if (!$response->region && !$response->district && !$response->commune)
                                    <div class="response-empty">Aucune localisation renseignée</div>
                                @endif
                            </div>
                        @break
                         @case('bloc_information')
                            @php
                                try {
                                    $blocData = json_decode($response->valeur, true);
                                    if (!is_array($blocData)) {
                                        $blocData = [$blocData];
                                    }
                                } catch (\Exception $e) {
                                    $blocData = [];
                                }
                            @endphp
                            
                            @if (!empty($blocData))
                                <div class="bloc-container">
                                    @foreach ($blocData as $index => $bloc)
                                        <div class="bloc-item">
                                            <div class="bloc-title">
                                                Bloc {{ $index + 1 }}
                                            </div>
                                            @foreach ($bloc as $key => $value)
                                                <div class="bloc-field">
                                                    <span class="bloc-field-label">
                                                        {{ ucfirst(str_replace('_', ' ', $key)) }}:
                                                    </span>
                                                    <span class="bloc-field-value">
                                                        {{ $value ?: '-' }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="response-empty">Aucune donnée disponible</div>
                            @endif
                        @break

                        @case('image')
                            @if ($response->fichier_path && file_exists(storage_path('app/public/' . $response->fichier_path)))
                                <img src="{{ storage_path('app/public/' . $response->fichier_path) }}"
                                    alt="{{ $response->questionFormulaire->label }}" class="response-image">
                            @else
                                <div class="response-empty">Aucune image téléchargée</div>
                            @endif
                        @break

                        @default
                            @if ($response->valeur)
                                <div class="response-text">{!! nl2br(e($response->valeur)) !!}</div>
                            @else
                                <div class="response-empty">Aucune réponse</div>
                            @endif
                    @endswitch
                </div>
            </div>

            @if (($index + 1) % 5 === 0 && $index + 1 < is_countable($responses) ? count($responses) : 0)
                <div class="page-break"></div>
            @endif
            @empty
                <div class="response-item">
                    <div class="response-empty" style="text-align: center; padding: 30px;">
                        Aucune réponse trouvée pour cette candidature.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <p>Document généré le {{ $generated_at }}</p>
            <p>Système de gestion des enquêtes</p>
        </div>
    </body>

    </html>