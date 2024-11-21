<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Facture</title>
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
        .invoice-details {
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
        <h1>{{ __('Votre Facture') }}</h1>
        
        <p>Cher(e) {{ $invoice_name }},</p>
        
        <p>Votre facture est prête. Vous pouvez la consulter en utilisant le lien ci-dessous :</p>

        <div class="invoice-details">
            <p><strong>{{ __('Numéro de la facture') }}:</strong> {{ $invoice_number }}</p>
            <p><a href="{{ $invoice_url }}" class="btn">{{ __('Voir la facture') }}</a></p>
        </div>

        <p>Si vous avez des questions ou des préoccupations, n'hésitez pas à nous contacter.</p>
        
        <!--<p>Cordialement,<br> {{ config('app.name') }}</p>-->
    </div>
</body>
</html>
