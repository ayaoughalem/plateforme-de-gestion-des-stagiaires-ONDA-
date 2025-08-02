@php
    // Correction du chemin vers le logo
    $logoPath = public_path('images/logo.png');
    $logoBase64 = '';
    if (file_exists($logoPath)) {
        $logoData = file_get_contents($logoPath);
        $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
    }
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attestation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background-color: #f2f2f2;
            display: flex;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 100px;
            width: auto;
            margin-right: 10px;
        }

        .export-info {
            font-size: 14px;
            position: absolute;
            top: 26px;
            right: 10px;
        }

        h2 {
            font-size: 24px;
            text-align: center;
            margin-bottom: 20px;
            margin-top: 80px;
        }

        p {
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .fill-line {
            width: 40%;
            height: 1px;
            background-color: #999;
            margin-bottom: 10px;
        }

        .left-side {
            position: absolute;
            left: 20px;
            bottom: 300px;
        }

        .right-side {
            position: absolute;
            right: 20px;
            bottom: 300px;
        }

        .right-side p,
        .left-side p {
            font-weight: bold;
            text-decoration: underline;
        }

        .attestation-info {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            text-align: center;
            padding: 10px;
            background-color: #f2f2f2;
        }

        .container {
            padding-top: 100px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="logo">
            @if ($logoBase64)
                <img src="{{ $logoBase64 }}" alt="Logo" />
            @else
                <p style="color:red;">Logo introuvable</p>
            @endif
        </div>
        <div class="export-info">
            Marrakech, le {{ now()->format('Y-m-d') }}
        </div>
    </div>

    <div class="container">
        <p><span style="font-weight:bold;">Office National Des Aéroports</span></p>
        <p><span style="font-weight:bold;">40000, Marrakech</span></p>

        <h2>Attestation de stage</h2>

        <p>
            Je soussigné(e), Madame/Mademoiselle/Monsieur ____________________________ intervenant en qualité de ____________________________,
            certifie par la présente que Madame/Mademoiselle/Monsieur <span style="font-weight:bold;">{{ $intern->lastName }} {{ $intern->firstName }}</span>
            demeurant au <span style="font-weight:bold;">{{ $intern->address }}</span>, a effectué un stage au sein de notre entreprise
            <span style="font-weight:bold;">Office National Des Aéroports</span>, du <span style="font-weight:bold;">{{ $intern->startDate }}</span> au
            <span style="font-weight:bold;">{{ $intern->endDate }}</span> en qualité de
            <span style="font-weight:bold;">{{ $intern->service->nom ?? '__________' }}</span>.
        </p>

        <p>
            Cette attestation est délivrée à l'intéressé(e) afin de servir et valoir ce que de droit.
        </p>

        <p>
            Nous vous prions d'agréer, Madame, Monsieur, nos salutations distinguées.
        </p>

        <div class="side-container">
            <div class="left-side">
                <p>Responsable RH</p>
            </div>
            <div class="right-side">
                <p>Directeur</p>
            </div>
        </div>
    </div>

    <div class="attestation-info">
        &copy; Office National Des Aéroports - Cette attestation est faite uniquement pour le projet !
    </div>

</body>
</html>
