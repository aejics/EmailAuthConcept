# Conceito de Autenticação de Utilizadores por Código de Email

Este conceito permite a autenticação de utilizadores por "sessões de PHP", onde o utilizador é identificado por Cookies.

## Instalação da Demo
Instala o Composer no computador, no [https://getcomposer.org/download/](https://getcomposer.org/download/). O resto é o normal do PHP.

Instala também o Mailpit (vem com o Laragon e com outros). Vai te permitir ver os emails que estás a enviar.

## Flow

*Durante o flow inteiro, podes ver o check.php para perceber em que ponto do flow é que estás.*

O utilizador entra no index.php (ou no /, a página principal do servidor). Vê uma página de login.

O utilizador introduz o email @aejics.org. Recebe um código no seu email, que insere no próximo passo para validar-se.

Após inserir o código correto é marcado na sessão como validado. Até lá, é inválido e não pode aceder a nada.