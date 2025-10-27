<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Confirmare primire formular</title>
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
        .content p {
            color: #555555;
            line-height: 1.6;
        }
        .content h3 {
            color: #333333;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #dddddd;
            color: #999999;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <h2>Confirmare primire formular</h2>
    </div>
    <div class="content">
        <p>Salut {{ $data['name'] }},</p>
        <p>
            Vă mulțumim că ați completat formularul nostru. Am primit datele dvs. și vă vom contacta în cel mai scurt timp posibil.
        </p>
        <h3>O copie a informațiilor furnizate:</h3>
        <p><strong>Titlu Anunț:</strong> {{ $data['title'] }}</p>
        <p><strong>Descriere:</strong></p>
        <p>{{ $data['description'] }}</p>
        <h3>Metode de contact furnizate:</h3>
        <p><strong>Număr de telefon:</strong> {{ $data['phone_numbers'] ?? 'N/A' }}</p>
        <p><strong>Telegram:</strong> {{ $data['telegram_contact'] ?? 'N/A' }}</p>
        <p><strong>WhatsApp:</strong> {{ $data['whatsapp_number'] ?? 'N/A' }}</p>
        <p><strong>Viber:</strong> {{ $data['viber_contact'] ?? 'N/A' }}</p>
        <p>O zi frumoasă,<br>Autovot</p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} Autovot. Toate drepturile rezervate.
    </div>
</div>
</body>
</html>
