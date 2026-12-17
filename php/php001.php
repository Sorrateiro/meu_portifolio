<?php
$status = 405;
$feedback = 'Envie a mensagem pelo formulário do site.';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nome = $_POST['nome'] ?? null;
    $email = $_POST['email'] ?? null;
    $mensagem = $_POST['mensagem'] ?? null;

    if (!is_string($nome) || !is_string($email) || !is_string($mensagem)) {
        $status = 400;
        $feedback = 'Os dados enviados são inválidos. Revise o formulário e tente novamente.';
    } else {
        $nome = trim($nome);
        $email = trim($email);
        $mensagem = trim($mensagem);

        if ($nome === '' || $email === '' || $mensagem === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $status = 422;
            $feedback = 'Preencha todos os campos com informações válidas.';
        } elseif (strlen($nome) > 480 || strlen($email) > 254 || strlen($mensagem) > 20000) {
            $status = 422;
            $feedback = 'Um dos campos ultrapassou o limite permitido. Revise e tente novamente.';
        } else {
            $destinatario = 'gregorytrajano289@gmail.com';
            $assunto = 'Mensagem do Portfólio';
            $corpo = "Nome: {$nome}\nE-mail: {$email}\nMensagem:\n{$mensagem}";
            $cabecalhos = "Reply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";

            if (mail($destinatario, $assunto, $corpo, $cabecalhos)) {
                $status = 200;
                $feedback = 'Obrigado! Sua mensagem foi encaminhada. Entraremos em contato em breve.';
            } else {
                $status = 500;
                $feedback = 'Não foi possível enviar sua mensagem agora. Tente novamente mais tarde.';
            }
        }
    }
}

http_response_code($status);
if ($status === 405) {
    header('Allow: POST');
}
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Portfólio</title>
    <link rel="stylesheet" href="../style/farstMobile.css">
</head>
<body>
    <main>
        <h1>Contato</h1>
        <p><?= htmlspecialchars($feedback, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <a href="../index.html#contato">Voltar ao formulário</a>
    </main>
</body>
</html>
