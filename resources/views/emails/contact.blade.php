<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Nuovo contatto - Botanica Shop</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1b4332; background-color: #f3f7f2; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 24px; border-radius: 8px; border: 1px solid #d8e2dc;">
        <h2 style="margin-top: 0; color: #1b4332;">Nuovo messaggio dal sito Botanica Shop</h2>
        <p><strong>Nome:</strong> {{ $name }}</p>
        <p><strong>Email:</strong> {{ $email }}</p>
        <hr style="border: 0; border-top: 1px solid #e9ecef; margin: 16px 0;">
        <p><strong>Messaggio:</strong></p>
        <p style="white-space: pre-line;">{{ $userMessage }}</p>
    </div>
</body>
</html>