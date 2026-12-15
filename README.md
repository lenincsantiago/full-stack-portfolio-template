# Modelo de portfólio full stack: sites, jogos 3D e sistemas (PHP, sem banco de dados)

**pt-BR** · [English below](#english)

Site de uma página para quem vende **sites para pequenos negócios** e também faz **jogos 3D** e
**sistemas sob medida**. Visual escuro com laranja e ciano, cantos retos. Tem:

- topo com um título que se reveza e um celular com botões que funcionam (voltar, avançar e abas),
  que troca entre exemplos de sites (mini-páginas de negócios fictícios);
- três "camadas" coloridas (Sites, Sistemas, Jogos) que se empilham ao rolar;
- projetos, "Como funciona" (o que todo site inclui, passo a passo e como contratar), quem faz,
  perguntas frequentes e formulário de contato;
- menu com um traço na seção que está na tela e botões flutuantes (WhatsApp, assistente e voltar ao
  topo) que aparecem e somem conforme a rolagem;
- um **assistente em modo terminal** (botão `?` ou Ctrl+K): responde dúvidas e aceita comandos
  (`ls`, `cat jogos`, `whoami`, `sudo contratar`), tudo no navegador, sem enviar nada a ninguém;
- o assistente sugere "Você quis dizer?" quando há erro de digitação e mostra perguntas relacionadas;
- uma página de detalhes por projeto (`/projetos/<nome>`), com textos e galeria de imagens;
- uma página por serviço (`/servicos/<nome>`), com subpáginas dentro de "Sites e landing pages", política de privacidade (LGPD), página 404, `sitemap.xml`,
  `robots.txt` e `llms.txt`.

Feito com HTML5, CSS3, JavaScript puro e PHP. Não usa banco de dados: o conteúdo fica em
`site/data/site.json` e os textos padrão em `site/includes/textos.php`.

> Este repositório é um **modelo neutro**. Nome, marca, foto, contatos, cidade, projetos, o jogo e o
> sistema de exemplo são para você trocar pelos seus.

## O que precisa

- PHP 8 ou mais novo, com a extensão `mbstring`.
- Hospedagem com Apache/LiteSpeed (o `.htaccess` já vem pronto) ou o servidor embutido do PHP para testar.
- Node.js (opcional), só para rodar os testes: `node --test site/tests/`.

## Rodar no seu computador

```bash
cp site/config.exemplo.php site/config.php
php -S 127.0.0.1:8080 -t site roteador-local.php
```

Abra `http://127.0.0.1:8080`. O `roteador-local.php` imita as regras do `.htaccess`
(bloqueio de pastas internas, `sitemap.xml`, `robots.txt`, páginas de serviço).

## Configurar

1. **`site/config.php`**: domínio do site e e-mail que recebe o formulário de contato.
2. **`site/data/site.json`**: nome, marca, WhatsApp, e-mail, LinkedIn, cidade, texto "Sobre",
   serviços (os três principais ficam em `/servicos/<slug>`; os demais viram subpáginas em
   `/servicos/sites-e-landing-pages/<slug>`; a lista dos principais está em `site/includes/dados.php`), etapas, projetos, perguntas
   frequentes e as respostas do assistente. Depois de editar, confira se o arquivo continua sendo um JSON válido.
   **E-mail do formulário:** muitas hospedagens recusam o `mail()` do PHP. Crie uma caixa de e-mail do seu
   domínio e coloque os dados em `site/data/smtp.json` (fora do git):
   `{"host": "smtp.seudominio.com.br", "porta": 465, "usuario": "noreply@seudominio.com.br", "senha": "..."}`.
3. **Textos das seções, botões, camadas, jogo e sistema de exemplo**: `site/includes/textos.php`.
   Cada linha tem a descrição, o tipo e o texto padrão (o último item). Troque só o texto padrão.
   Procure por `Seu Nome`, `Sua Marca`, `Sua Cidade`, `seu-usuario` e `exemplo.com.br`.
4. **Imagens**: troque `site/assets/img/perfil-*.webp`, `logo-simbolo.svg`, `favicon.svg`, os ícones `.png`,
   `og-image.png` (1200x630), `site/assets/img/projetos/` e `site/assets/img/camadas/`.
5. **Celular de exemplos**: as mini-páginas ficam em `site/exemplos/` (negócios fictícios).
6. **Política de privacidade**: os textos são um **exemplo**. Revise com atenção à LGPD e ao seu caso
   (hospedagem, provedor de e-mail, onde ficam os servidores, dados que você coleta).

## Acessibilidade e movimento

Com "reduzir movimento" ligado no sistema, nada se mexe (sem animações de rolagem, sem troca de título,
sem tela de abertura). O botão "Pausar animações" no rodapé faz o mesmo para quem preferir.

## Segurança

- Nunca envie ao GitHub o `site/config.php`, o `site/data/smtp.json` nem os arquivos de execução de
  `site/data/` (`sal.json`, `tentativas.json`, `eventos.json`, `segredo.json`, `mensagens.json` e os `.lock`).
  O `.gitignore` já cuida disso, mas confira antes de cada envio.
- A política de segurança de conteúdo (CSP) só aceita arquivos do próprio site: nada de CDN nem `style=` no HTML.
- Em produção, ao atualizar o site, não apague os arquivos de `data/` que o servidor criou.

## Estrutura

```
site/                 arquivos publicados no servidor
  index.php           página inicial
  servico.php         página de cada serviço (/servicos/<slug>)
  projeto.php         detalhes de cada projeto (/projetos/<nome>); a lista fica em includes/dados.php
  exemplos/           mini-páginas que aparecem no celular da primeira tela
  includes/           funções e textos padrão (bloqueado no navegador)
  data/site.json      conteúdo do site
  assets/             css, js, fontes, imagens e bibliotecas (assets/vendor)
  tests/              testes do terminal e do assistente (node --test)
roteador-local.php    roteador para testar com o servidor do PHP
```

## Bibliotecas incluídas

- [GSAP](https://gsap.com) e ScrollTrigger (animações de rolagem), sob a licença da GSAP.
- Fontes Inter e JetBrains Mono, licença OFL (arquivos de licença em `site/assets/fonts/`).

## Licença

MIT, © 2026 Lenin Cavichioli Santiago. Veja o arquivo `LICENSE`. Quem usar o modelo pode alterar e vender, desde que
mantenha o aviso de licença. As bibliotecas e fontes acima seguem as licenças delas.


---

## English

**Full stack portfolio template: websites, 3D games and systems (PHP, no database)**

A one-page site for people who sell **websites for small businesses** and also build **3D games** and **custom systems**. Dark look with orange and cyan, square corners. It includes:

- a header with a rotating title and a phone with working buttons (back, forward and tabs) that switches between website examples (mini pages for fictional businesses);
- three colored "layers" (Sites, Systems, Games) that stack up as you scroll;
- projects, "How it works" (what every site includes, step by step, and how to hire), about, FAQ and a contact form;
- a menu with an underline on the section on screen, and floating buttons (WhatsApp, assistant and back to top) that appear and disappear as you scroll;
- a **terminal-style assistant** (`?` button or Ctrl+K): it answers questions and accepts commands (`ls`, `cat jogos`, `whoami`, `sudo contratar`), all in the browser, sending nothing to anyone;
- the assistant suggests "Did you mean?" when there is a typo and shows related questions;
- a details page per project (`/projetos/<name>`), with texts and an image gallery;
- a page per service (`/servicos/<name>`), with subpages inside "Sites and landing pages", a privacy policy (LGPD), a 404 page, `sitemap.xml`, `robots.txt` and `llms.txt`.

Built with HTML5, CSS3, plain JavaScript and PHP. No database: the content lives in `site/data/site.json` and the default texts in `site/includes/textos.php`.

> This repository is a **neutral template**. Name, brand, photo, contacts, city, projects, the sample game and the sample system are yours to replace.

## Requirements

- PHP 8 or newer, with the `mbstring` extension.
- Apache/LiteSpeed hosting (the `.htaccess` is ready) or PHP's built-in server for testing.
- Node.js (optional), only to run the tests: `node --test site/tests/`.

## Run on your computer

```bash
cp site/config.exemplo.php site/config.php
php -S 127.0.0.1:8080 -t site roteador-local.php
```

Open `http://127.0.0.1:8080`. `roteador-local.php` mimics the `.htaccess` rules (blocking internal folders, `sitemap.xml`, `robots.txt`, service pages).

## Configure

1. **`site/config.php`**: the site domain and the email that receives the contact form.
2. **`site/data/site.json`**: name, brand, WhatsApp, email, LinkedIn, city, "About" text, services (the three main ones live at `/servicos/<slug>`; the others become subpages at `/servicos/sites-e-landing-pages/<slug>`; the list of main ones is in `site/includes/dados.php`), steps, projects, FAQ and the assistant's answers. After editing, make sure the file is still valid JSON.
   **Form email:** many hosts refuse PHP's `mail()`. Create a mailbox on your own domain and put its details in `site/data/smtp.json` (kept out of git):
   `{"host": "smtp.yourdomain.com", "porta": 465, "usuario": "noreply@yourdomain.com", "senha": "..."}`.
3. **Section texts, buttons, layers, sample game and system**: `site/includes/textos.php`. Each line has the description, the type and the default text (the last item). Change only the default text. Search for `Seu Nome`, `Sua Marca`, `Sua Cidade`, `seu-usuario` and `exemplo.com.br`.
4. **Images**: replace `site/assets/img/perfil-*.webp`, `logo-simbolo.svg`, `favicon.svg`, the `.png` icons, `og-image.png` (1200x630), `site/assets/img/projetos/` and `site/assets/img/camadas/`.
5. **Phone with examples**: the mini pages are in `site/exemplos/` (fictional businesses).
6. **Privacy policy**: the texts are an **example**. Review them carefully for the LGPD (or your local law, such as GDPR or CCPA) and your own case (hosting, email provider, where the servers are, the data you collect).

## Accessibility and motion

With "reduce motion" turned on in the system, nothing moves (no scroll animations, no title swapping, no intro screen). The "Pausar animações" (pause animations) button in the footer does the same for anyone who prefers it.

## Security

- Never push `site/config.php`, `site/data/smtp.json` or the runtime files in `site/data/` (`sal.json`, `tentativas.json`, `eventos.json`, `segredo.json`, `mensagens.json` and the `.lock` files) to GitHub. The `.gitignore` already handles this, but check before every push.
- The Content Security Policy (CSP) only accepts files from the site itself: no CDN and no `style=` in the HTML.
- In production, when updating the site, don't delete the files in `data/` that the server created.

## Structure

```
site/                 files published on the server
  index.php           home page
  servico.php         page for each service (/servicos/<slug>)
  projeto.php         details for each project (/projetos/<name>); the list is in includes/dados.php
  exemplos/           mini pages shown in the phone on the first screen
  includes/           functions and default texts (blocked in the browser)
  data/site.json      site content
  assets/             css, js, fonts, images and libraries (assets/vendor)
  tests/              terminal and assistant tests (node --test)
roteador-local.php    router for testing with PHP's server
```

## Included libraries

- [GSAP](https://gsap.com) and ScrollTrigger (scroll animations), under the GSAP license.
- Inter and JetBrains Mono fonts, OFL license (license files in `site/assets/fonts/`).

## License

MIT, © 2026 Lenin Cavichioli Santiago. See the `LICENSE` file. Anyone using the template may change and sell it, as long as they keep the license notice. The libraries and fonts above follow their own licenses.
