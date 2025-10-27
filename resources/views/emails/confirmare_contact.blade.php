<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Confirmare primire mesaj</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333333;
            line-height: 1.6;
        }
        .email-container {
            padding: 20px;
        }
        .email-header, .email-footer {
            background-color: #f4f4f4;
            padding: 10px;
        }
        .email-content {
            margin: 20px 0;
        }
        .email-footer {
            text-align: center;
            font-size: 0.9em;
            color: #777777;
        }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h2>Autovot</h2>
    </div>
    <div class="email-content">
        <p>Salut {{ $name }},</p>
        <p>
            Vă mulțumim că ne-ați contactat. Am primit mesajul dvs. și vom face tot posibilul să vă ajutăm cu ceea ce doriți.
            Dacă aveți nevoie de asistență suplimentară, vă rugăm să ne scrieți din nou.
        </p>
        <p>O zi frumoasă,</p>
        <p><strong>Echipa Autovot</strong></p>
    </div>
    <div class="email-footer">
        &copy; {{ date('Y') }} Autovot. Toate drepturile rezervate.
    </div>
</div>
</body>
</html>
