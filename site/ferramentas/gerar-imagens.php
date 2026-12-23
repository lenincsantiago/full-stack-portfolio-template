<?php
declare(strict_types=1);
/*
 * Gera as imagens de compartilhamento (WhatsApp, LinkedIn, Google) de cada página: 1200×630 em assets/img/og/.
 * Lê as páginas já prontas no servidor local (título, H1 e resumo), então usa exatamente o texto que o site mostra.
 *
 * Como usar (com o servidor local ligado, porta 8092):
 *   php ferramentas/gerar-imagens.php [endereço-do-servidor] [comando-do-chrome]
 * Padrões: http://127.0.0.1:8092 e google-chrome-stable.
 * Rode de novo sempre que mudar o título ou o resumo de uma página.
 */

if (PHP_SAPI !== 'cli') {
    exit; // só pelo terminal (a pasta ferramentas/ também é bloqueada pelo .htaccess)
}

$raiz = dirname(__DIR__);
$base = rtrim($argv[1] ?? 'http://127.0.0.1:8092', '/');
$chrome = $argv[2] ?? 'google-chrome-stable';
$saida = $raiz . '/assets/img/og';
if (!is_dir($saida) && !mkdir($saida, 0755, true)) {
    fwrite(STDERR, "Não consegui criar $saida\n");
    exit(1);
}

$pegar = static function (string $url): string {
    $html = @file_get_contents($url);
    if ($html === false) {
        fwrite(STDERR, "Não consegui abrir $url (o servidor local está ligado?)\n");
        exit(1);
    }
    return $html;
};
$texto = static fn(string $s): string => trim(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$achar = static function (string $padrao, string $html) use ($texto): string {
    return preg_match($padrao, $html, $m) ? $texto($m[1]) : '';
};

// Páginas: a inicial e as do sitemap (a política de privacidade usa a imagem da inicial)
$mapa = $pegar($base . '/sitemap.xml');
preg_match_all('#<loc>(?:https?://[^/]+)?/([^<]*)</loc>#', $mapa, $m); // com ou sem domínio
$caminhos = array_values(array_unique(array_merge([''], $m[1])));

$feitas = 0;
foreach ($caminhos as $caminho) {
    $caminho = trim($caminho, '/');
    if (in_array($caminho, ['politica-de-privacidade', 'projetos'], true)) { // estas usam a imagem geral
        continue;
    }
    // Nome do arquivo: inicio, o último pedaço do serviço ou projeto-<nome>
    $partes = explode('/', $caminho);
    $chave = $caminho === '' ? 'inicio' : ($partes[0] === 'projetos' ? 'projeto-' . end($partes) : end($partes));
    $rotulo = match (true) {
        $caminho === '' => 'Sites, sistemas e jogos 3D',
        str_starts_with($caminho, 'projetos/') => 'Projeto',
        str_ends_with($caminho, 'jogos-3d') => 'Jogos 3D',
        str_ends_with($caminho, 'software-sob-medida') => 'Sistemas',
        default => 'Sites',
    };

    $html = $pegar($base . '/' . $caminho);
    // Título: o do Google sem a marca; na inicial, o H1 (a primeira frase do título que se reveza)
    $titulo = $caminho === ''
        ? rtrim($achar('#<h1[^>]*aria-label="([^"]+)"#', $html) ?: $achar('#<h1[^>]*>(.*?)</h1>#s', $html), '.')
        : preg_replace('/\s*\|[^|]*$/', '', $achar('#<title>(.*?)</title>#s', $html));
    // Resumo: na inicial, o texto do topo (sem a frase extra em destaque); nas outras, o parágrafo de abertura
    $resumo = $caminho === ''
        ? $achar('#<p class="hero-resumo">(.*?)<(?:span|/p)#s', $html)
        : $achar('#<p class="lead">(.*?)</p>#s', $html);
    $resumo = $resumo ?: $achar('#<meta name="description" content="([^"]*)"#', $html);
    // Só a primeira frase, e no máximo ~110 letras, cortando entre palavras
    if (preg_match('/^(.+?[.!?])(\s|$)/u', $resumo, $f)) {
        $resumo = $f[1];
    }
    $limite = mb_strlen($titulo) > 22 ? 105 : 110; // título em duas linhas: resumo em no máximo duas
    if (mb_strlen($resumo) > $limite) {
        $corte = mb_substr($resumo, 0, $limite);
        $resumo = rtrim(mb_substr($corte, 0, (int) mb_strrpos($corte, ' ')), " ,.;:") . '…';
    }
    $marca = preg_replace('/^.*\|\s*/', '', $achar('#<title>(.*?)</title>#s', $html)) ?: 'Sua Marca';
    $dominio = parse_url($achar('#<link rel="canonical" href="([^"]+)"#', $html), PHP_URL_HOST) ?: 'seusite.com.br';

    // A última palavra do título vai em laranja
    $palavras = preg_split('/\s+/u', $titulo) ?: [$titulo];
    $ultima = array_pop($palavras);
    $h = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $tituloHtml = ($palavras ? $h(implode(' ', $palavras)) . ' ' : '') . '<span>' . $h((string) $ultima) . '</span>';
    $tamanho = mb_strlen($titulo) > 34 ? 72 : 86;

    $arquivo = static fn(string $rel): string => 'file://' . str_replace(' ', '%20', $raiz . '/' . $rel);
    $pagina = '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><style>'
        . '@font-face{font-family:Inter;src:url("' . $arquivo('assets/fonts/inter-latin.woff2') . '") format("woff2");font-weight:100 900}'
        . '@font-face{font-family:Mono;src:url("' . $arquivo('assets/fonts/jetbrains-mono-latin.woff2') . '") format("woff2");font-weight:100 900}'
        . '*{margin:0;box-sizing:border-box}html,body{width:1200px;height:630px;background:#18191e;color:#f3f1ea;font-family:Inter,sans-serif;overflow:hidden}'
        . '.q{position:relative;width:1200px;height:630px;padding:64px 72px;display:flex;flex-direction:column}'
        . '.topo{display:flex;align-items:center;gap:18px;font-weight:700;font-size:30px}.topo img{width:58px;height:58px}'
        . '.rot{margin-top:60px;font:600 26px Mono,monospace;color:#27e1ff;text-transform:uppercase;letter-spacing:.08em}'
        . 'h1{margin-top:14px;font-size:' . $tamanho . 'px;line-height:.98;font-weight:900;letter-spacing:-.045em;max-width:1050px}h1 span{color:#ff7a1a}'
        . 'p{margin-top:26px;font-size:32px;line-height:1.35;color:#bdbab2;max-width:950px}'
        . '.base{margin-top:auto;padding-top:24px;display:flex;justify-content:space-between;font:600 26px Mono,monospace;color:#bdbab2}.base b{color:#ff7a1a;font-weight:600}'
        . '.faixa{position:absolute;left:0;right:0;bottom:0;height:12px;background:linear-gradient(90deg,#ff7a1a 0 34%,#27e1ff 34% 67%,#f3f1ea 67%)}'
        . '</style></head><body><div class="q">'
        . '<div class="topo"><img src="' . $arquivo('assets/img/logo-simbolo.svg') . '" alt="">' . $h($marca) . '</div>'
        . '<div class="rot">' . $h($rotulo) . '</div><h1>' . $tituloHtml . '</h1>'
        . ($resumo !== '' ? '<p>' . $h($resumo) . '</p>' : '')
        . '<div class="base"><span>' . $h($dominio) . '</span><b>Orçamento pelo WhatsApp</b></div><div class="faixa"></div></div></body></html>';

    $tmp = tempnam(sys_get_temp_dir(), 'og') . '.html';
    file_put_contents($tmp, $pagina);
    $perfil = sys_get_temp_dir() . '/og-chrome';
    $destino = $saida . '/' . $chave . '.png';
    $cmd = escapeshellcmd($chrome) . ' --headless=new --no-sandbox --allow-file-access-from-files --hide-scrollbars'
        . ' --user-data-dir=' . escapeshellarg($perfil) . ' --window-size=1200,630 --force-device-scale-factor=1'
        . ' --screenshot=' . escapeshellarg($destino) . ' ' . escapeshellarg('file://' . $tmp) . ' 2>/dev/null';
    exec($cmd, $lixo, $codigo);
    @unlink($tmp);
    if ($codigo !== 0 || !is_file($destino)) {
        fwrite(STDERR, "Falhou: $chave\n");
        exit(1);
    }
    echo "ok  $chave.png  ($rotulo) $titulo\n";
    $feitas++;
}

// A imagem geral (política de privacidade, 404 e qualquer página sem imagem própria) é a da página inicial
copy($saida . '/inicio.png', $raiz . '/assets/img/og-image.png');
echo "$feitas imagens geradas; assets/img/og-image.png atualizada.\n";
