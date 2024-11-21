<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Facture Confirmée') }}</title>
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
        .bill-details {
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
        <h1>{{ __('Confirmation de votre facture') }}</h1>
        
        <p>Bonjour {{ $bill_name }},</p>
        
        <p>Nous avons le plaisir de vous informer que votre facture a été générée avec succès.</p>

        <div class="bill-details">
            <p><strong>{{ __('Numéro de facture') }}:</strong> {{ $bill_number }}</p>
            <p><strong>{{ __('Date de facturation') }}:</strong> {{ now()->format('d/m/Y') }}</p>
        </div>

        <p>Vous pouvez consulter et télécharger votre facture en utilisant le lien ci-dessous :</p>

        <p><a href="{{ $bill_url }}" class="btn">{{ __('Voir la facture') }}</a></p>

        <p>Si vous avez des questions ou des préoccupations, n'hésitez pas à nous contacter.</p>
        
        <!--<p>Cordialement,<br> {{ config('app.name') }}</p>-->
    </div>
</body>
</html>
