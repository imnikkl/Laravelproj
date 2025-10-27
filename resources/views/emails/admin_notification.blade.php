<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Formular nou de la {{ $data['name'] }}</title>
    <style>
        /* Stilizare profesională */
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            margin: 0;
            padding: 0;
        }
        .email-container {
            background-color: #ffffff;
            margin: 20px auto;
            padding: 20px;
            max-width: 600px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #dddddd;
        }
        .header h2 {
            margin: 0;
            color: #333333;
        }
        .content {
            padding: 20px 0;
        }
        .content h3 {
            color: #333333;
        }
        .content p {
            color: #555555;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #dddddd;
            color: #999999;
            font-size: 12px;
        }
        .contact-info {
            margin-bottom: 20px;
        }
        .contact-info p {
            margin: 5px 0;
        }
        .attachments {
            margin-top: 20px;
        }
        .attachments p {
            color: #333333;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <h2>Ai primit un formular nou!</h2>
    </div>
    <div class="content">
        <h3>Detalii client:</h3>
        <div class="contact-info">
            <p><strong>Nume:</strong> {{ $data['name'] }}</p>
            <p><strong>Email:</strong> {{ $data['email'] }}</p>
            <p><strong>Număr de telefon:</strong> {{ $data['phone_numbers'] ?? 'N/A' }}</p>
            <p><strong>Telegram:</strong> {{ $data['telegram_contact'] ?? 'N/A' }}</p>
            <p><strong>WhatsApp:</strong> {{ $data['whatsapp_number'] ?? 'N/A' }}</p>
            <p><strong>Viber:</strong> {{ $data['viber_contact'] ?? 'N/A' }}</p>
        </div>

        <h3>Detalii anunț:</h3>
        <p><strong>Titlu Anunț:</strong> {{ $data['title'] }}</p>
        <p><strong>Descriere:</strong></p>
        <p>{{ $data['description'] }}</p>

        @if(!empty($data['images']))
            <div class="attachments">
                <p><strong>Imagini atașate:</strong> {{ count($data['images']) }}</p>
                <p>Verificați atașamentele pentru a vedea imaginile încărcate.</p>
            </div>
        @else
            <p><strong>Imagini atașate:</strong> Nu există imagini atașate.</p>
        @endif
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Echipa Ta. Toate drepturile rezervate.
    </div>
</div>
</body>
</html>
