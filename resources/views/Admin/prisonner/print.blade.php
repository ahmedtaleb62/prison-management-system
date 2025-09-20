
<!DOCTYPE html>
<html>
<head>
    <title>Fiche Prisonnier - {{ $prisonnier->nom }} {{ $prisonnier->prenom }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .title { font-size: 24px; font-weight: bold; }
        .subtitle { font-size: 16px; color: #555; }
        .info-block { margin-bottom: 15px; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
        .signature { margin-top: 50px; border-top: 1px dashed #333; width: 300px; text-align: center; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Fiche du Prisonnier</div>
        <div class="subtitle">Établissement Pénitentiaire</div>
    </div>

    <div class="info-block">
        <span class="label">Matricule:</span>
        {{ $prisonnier->matricule ?? 'N/A' }}
    </div>
    <div class="info-block">
        <span class="label">Nom Complet:</span>
        {{ $prisonnier->nom }} {{ $prisonnier->prenom }}
    </div>
    <div class="info-block">
        <span class="label">Date de Naissance:</span>
        {{ $prisonnier->date_naissance }}
    </div>
    <div class="info-block">
        <span class="label">Sexe:</span>
        {{ $prisonnier->sex }}
    </div>
    <div class="info-block">
        <span class="label">Statut:</span>
        {{ $prisonnier->etat }}
    </div>
    <div class="info-block">
        <span class="label">Crime:</span>
        {{ $prisonnier->crime }}
    </div>
    <div class="info-block">
        <span class="label">Date d'Arrestation:</span>
        {{ $prisonnier->date_arrestation }}
    </div>
    <div class="info-block">
        <span class="label">Fin de Peine:</span>
        {{ $prisonnier->date_fin_peine ?? 'N/A' }}
    </div>
    <div class="info-block">
        <span class="label">Cellule:</span>
        {{ $prisonnier->cellule->nom ?? 'N/A' }}
    </div>

    @if($prisonnier->description)
    <div class="info-block">
        <span class="label">Description:</span>
        {{ $prisonnier->description }}
    </div>
    @endif

    <div class="signature">
        Signature et cachet de l'administration
    </div>
</body>
</html>
