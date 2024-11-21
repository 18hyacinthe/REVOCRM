<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Achat Confirmé</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dddddd;
        }
        h1 {
            color: #2c3e50;
            text-align: center;
        }
        p {
            font-size: 16px;
        }
        .purchase-details {
            background-color: #f1f1f1;
            padding: 10px;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #3498db;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h1>{{ __('Confirmation de votre achat') }}</h1>
        
        <p>Bonjour {{ $purchase_name }},</p>
        
        <p>Nous sommes heureux de vous informer que votre achat a été traité avec succès.</p>

        <div class="purchase-details">
            <p><strong>{{ __('Numéro de commande') }}:</strong> {{ $purchase_number }}</p>
            <p><strong>{{ __('Date de l\'achat') }}:</strong> {{ now()->format('d/m/Y') }}</p>
        </div>

        <p>Vous pouvez consulter et télécharger votre achat en utilisant le lien ci-dessous :</p>

        <p><a href="{{ $purchase_url }}" class="btn" style="color:#0000FF">{{ __('Voir l\'achat') }}</a></p>

        <p>Si vous avez des questions ou des préoccupations, n'hésitez pas à nous contacter.</p>
        
        <!--<p>Cordialement,<br> {{ config('app.name') }}</p>-->
    </div>
</body>
</html>
