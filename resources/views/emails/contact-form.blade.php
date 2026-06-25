<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Nova mensagem de contato</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2 style="color: #d97706;">Nova mensagem de contato — LaserCraft</h2>

    <p><strong>Nome:</strong> {{ $firstName }} {{ $lastName }}</p>
    <p><strong>E-mail:</strong> {{ $email }}</p>
    @if($phone)
        <p><strong>Telefone:</strong> {{ $phone }}</p>
    @endif
    <p><strong>Assunto:</strong> {{ $subject }}</p>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">

    <p><strong>Descrição:</strong></p>
    <p style="white-space: pre-wrap;">{{ $messageText }}</p>
</body>
</html>
