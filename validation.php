<?php
    $nomeplat = "Plataforma de Exemplo";
    $logoplat = "/webassets/logo.png";
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sessão - <?php echo $nomeplat; ?></title>
<style>
body {
    margin: 0;
    height: 100vh;
    font-family: "Segoe UI", sans-serif;
    background: url("/webassets/aejicsbg.jpeg") no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: #333;
}

.login-box {
    background: rgba(255, 255, 255, 0.9);
    padding: 2rem 3rem;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    text-align: center;
    max-width: 350px;
    width: 100%;
}

.login-box h1 {
    font-size: 1.4rem;
    margin-bottom: 1.5rem;
}

.login-btn {
    display: inline-block;
    background-color: #2F2F2F;
    color: white;
    text-decoration: none;
    padding: 0.8rem 1.2rem;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 500;
    transition: background 0.2s;
}

.login-btn:hover {
    background-color: #1b1b1b;
}

.notice {
    position: absolute;
    bottom: 20px;
    background: rgba(255, 255, 255, 0.8);
    padding: 1rem 1.5rem;
    border-radius: 10px;
    font-size: 0.9rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
    max-width: 400px;
    line-height: 1.4;
}

.notice strong {
    display: block;
    margin-bottom: 4px;
}

.tooltip {
    position: relative;
    display: inline-block;
    cursor: help;
    color: #0056b3;
    text-decoration: underline;
}

.tooltip .tooltip-text {
    visibility: hidden;
    opacity: 0;
    width: 280px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 8px;
    padding: 0.6rem;
    position: absolute;
    bottom: 125%;
    left: 50%;
    transform: translateX(-50%);
    transition: opacity 0.3s;
    font-size: 0.85rem;
    line-height: 1.3;
    z-index: 10;
}

.tooltip .tooltip-text::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}

.tooltip:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}

.login-btn:hover .ms-rect1 { fill: #f25022; }
.login-btn:hover .ms-rect2 { fill: #7fba00; }
.login-btn:hover .ms-rect3 { fill: #00a4ef; }
.login-btn:hover .ms-rect4 { fill: #ffb900; }
</style>
</head>
<body>

<div class="login-box">
<?php 
// Validação do formulário de email
    // Obrigar ao script a usar o PHPMailer. Deve sempre ficar no topo.
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    require 'vendor/autoload.php';

    // Se carregado fora do fluxo, abortar.
    if (!isset($_POST['email']) && !isset($_POST['codvalidacao'])){
        die("Acedeu a esta página fora do devido fluxo.");
    }
    // Caso contrário, se vier da página de email:
    if (isset($_POST['email'])){
        // Desfiltar a variável. Deve de ser feita para evitar injeções de código.
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        // Validar se o email acaba com @aejics.org
        if (str_ends_with($email, "@aejics.org")) {
            // Vamos iniciar / carregar em memórias os dados da sessão deste utilizador
            session_start();
            // Vamos definir a variável desta página, $codvalidacao, com um código de 6 dígitos aleatório
            $codvalidacao = rand(100000, 999999);
            // Agora com o código, vamos guardar-lo na sessão do utilizador para mais tarde podemos validar-lo.
            // Também definimos à sessão do utilizador que não está validado.
            $_SESSION['codvalidacao'] = $codvalidacao;
            // E vamos guardar o email da pessoa na sessão.
            $_SESSION['email'] = $email;
            // E definir a pessoa como inválida.
            $_SESSION['valido'] = false;

            // OK. Com tudo o que precisamos guardado, vamos pra parte de enviar email.
            $mail = new PHPMailer(true);

            try {
                /// Definições de Servidor
                /// Perfeito mesmo perfeito seria haver um ficheiro de configuração...
                // SMTP Debug
                // Informa que vamos usar SMTP
                $mail->isSMTP();
                // Qual é o servidor SMTP?
                $mail->Host       = 'localhost';
                // Qual é a porta?
                $mail->Port       = 1025;
                // Usa autenticação?
                ////$mail->SMTPAuth   = true;
                // Utilizador e password
                ////$mail->Username   = 'user@example.com';
                ////$mail->Password   = 'secret';
                // O servidor utiliza encriptação?
                ////$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                
                // OK. As configurações do servidor estão definidas, e agora vamos
                // definir os detalhes do email que vamos enviar para o exterior.

                // De quem vamos enviar o email? (Remetente)
                $mail->setFrom('validacao@teste.com', 'Validação de Exemplo');
                // Qual é o email do destinatário?
                $mail->addAddress($_SESSION['email']);
                // Adicionar Reply-to (um cabeçalho que define para enviar respostas para outro email em vez do remetente)
                ////$mail->addReplyTo('info@example.com', 'Information');
                // Adicionar CC e BCC (Carbon Copy e Blind Carbon Copy)
                ////$mail->addCC('cc@example.com');
                ////$mail->addBCC('bcc@example.com');
            
                /// Anexos
                ////$mail->addAttachment('/var/tmp/file.tar.gz');
                ////$mail->addAttachment('/tmp/image.jpg', 'new.jpg');
            
                /// Conteúdo
                // É em HTML?
                $mail->isHTML(true);
                // Em UTF-8 (para suportar caracteres portugueses)
                $mail->CharSet = 'UTF-8';
                // Qual é o assunto?
                $mail->Subject = 'Validação de Email - Código de Verificação';
                // O email em HTML
                $mail->Body    = 'Estimado utilizador,<br><br>Utilize o seguinte código para autenticar-se em <b>' . $nomeplat . '</b>:<br><br><h2>' . strval($codvalidacao) . '</h2><br>Se não solicitou este código, por favor ignore este email.<br><br>Atentamente,<br>Equipa de Suporte da Plataforma de Exemplo.';
                // O email apenas com texto simples.
                $mail->AltBody = 'Estimado utilizador,\n\nUtilize o seguinte código para autenticar-se em ' . $nomeplat . ':\n\n' . strval($codvalidacao) . '\n\nSe não solicitou este código, por favor ignore este email.\n\nAtentamente,\nEquipa de Suporte da Plataforma de Exemplo.';
            
                $mail->send();
                echo '<p>Recebeu um email com o código de validação. Por favor, verifique a sua caixa de entrada e introduza o código abaixo para completar a autenticação.</p>';
                echo '<form action="validation.php" method="POST">
                        <input type="text" name="codvalidacao" placeholder="Código de validação" required style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; outline: none; transition: border-color 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor=\'#2F2F2F\'" onblur="this.style.borderColor=\'#ddd\'">
                        <br><br>
                        <button type="submit" class="login-btn">
                            Validar Código
                        </button>
                      </form>';
            } catch (Exception $e) {
                echo "Houve um problema a enviar-lhe o email! Contacte o Administrador e tente novamente mais tarde.<br> {$mail->ErrorInfo}";
            }
        }
        else {
            // Avisar que o email não é válido porque não acaba com @aejics.org
            echo "<p>O email introduzido não é válido. Apenas emails do domínio <b>@aejics.org</b> são permitidos. Por favor, volte atrás e tente novamente.</p>";
            echo '<button onclick="window.location.href=\'index.php\'" class="login-btn" style="margin-top: 1rem;">
                    Voltar ao Início do Fluxo
                  </button>';
        }
    }
    // Caso contrário, se vier da página de código de validação:
    else if (isset($_POST['codvalidacao'])){
        // Iniciar sessão para aceder aos dados guardados
        session_start();
        // Desfiltar o código introduzido
        $codvalidacao_input = filter_var($_POST['codvalidacao'], FILTER_SANITIZE_NUMBER_INT);
        // Comparar o código introduzido com o código guardado na sessão
        if ($codvalidacao_input == $_SESSION['codvalidacao']){
            // Código correto. Definir a sessão como válida
            $_SESSION['valido'] = true;
            header("Location: check.php");
            exit();
        } else {
            echo "<p>Código incorreto inserido. Por favor, tente novamente.</p>";
            echo '<form action="validation.php" method="POST">
                        <input type="text" name="codvalidacao" placeholder="Código de validação" required style="width: 100%; padding: 0.75rem; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; outline: none; transition: border-color 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor=\'#2F2F2F\'" onblur="this.style.borderColor=\'#ddd\'">
                        <br><br>
                        <button type="submit" class="login-btn">
                            Validar Código
                        </button>
                      </form>';
        }
    }
?>
</div>
<div class="notice">
    <strong>Este website é oficial do Agrupamento de Escolas Joaquim Inácio da Cruz Sobral.</strong>
    <span class="tooltip">Como é que sei?
        <span class="tooltip-text">
            Este website está no domínio <b>.aejics.org</b>, o domínio oficial do AEJICS.
        </span>
    </span>
</div>
</body>
</html>

