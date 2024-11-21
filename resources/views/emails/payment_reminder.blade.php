<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rappel de Paiement</title>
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
        .payment-details {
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
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h1>{{ __('Rappel de Paiement') }}</h1>
        
        <p>Cher(e) {{ $payment_name }},</p>
        
        <p>Ceci est un rappel que votre paiement est dû.</p>

        <div class="payment-details">
            <p><strong>{{ __('Numéro de la facture') }}:</strong> {{ $invoice_number }}</p>
            <p><strong>{{ __('Montant à payer') }}:</strong> {{ $payment_dueAmount }}</p>
            <p><strong>{{ __('Date d\'échéance') }}:</strong> {{ $payment_date }}</p>
            <p>
                <a href="{{ $invoice_url }}" class="btn">{{ __('Consulter la facture') }}</a>
            </p>
        </div>

        <p>Merci.</p>
        
        <!--<p>Cordialement,<br> {{ config('app.name') }}</p>-->
    </div>
</body>
</html>
