<?php
declare(strict_types=1);
require __DIR__ . '/includes/dados.php';

$site = carregar_dados();
$slug = get_txt('p', 80);
$frases = [];

// Textos e imagens de cada página. Troque pelos seus projetos.
// Cada foto: [arquivo em assets/img/projetos/, legenda, largura, altura]
$foto = function (string $arq, string $legenda): array {
    [$larg, $alt] = getimagesize(RAIZ . '/' . PASTA_PROJETOS . $arq) ?: [0, 0];
    return [$arq, $legenda, $larg, $alt];
};

$paginas = [
    'exemplo-1' => [
        'nome' => 'Projeto exemplo 1',
        'frente' => 'sites',
        'resumo' => 'Descreva em uma frase o cliente e o que o site faz por ele.',
        'botoes' => [['Ver o site no ar', 'https://exemplo.com.br/']],
        'blocos' => ['O que o visitante encontra' => ['Primeira parte do site', 'Segunda parte do site', 'Contato pelo WhatsApp']],
        'fotos' => [$foto('projeto-exemplo-1.webp', 'Tela inicial')],
    ],
    'jogo-exemplo' => [
        'nome' => 'Jogo Exemplo',
        'frente' => 'jogos',
        'resumo' => 'Descreva o jogo: onde roda e o que o jogador faz.',
        'aviso' => 'Use este espaço para avisos, como "em desenvolvimento".',
        'botoes' => [['Jogar', 'https://exemplo.com.br/jogo/']],
        'blocos' => ['Como é o jogo' => ['Fases ou missões', 'Controles', 'Tecnologia usada']],
        'fotos' => [$foto('jogo-exemplo.webp', 'Imagem do jogo')],
    ],
    'sistema-exemplo' => [
        'nome' => 'Sistema Exemplo',
        'frente' => 'sistemas',
        'resumo' => 'Descreva o problema que o sistema resolve.',
        'aviso' => 'Em desenvolvimento. Ainda não foi lançado.',
        'botoes' => [],
        'blocos' => ['O que ele faz' => ['Primeira função', 'Segunda função'], 'Para quem' => ['Quem vai usar o sistema.']],
        'fotos' => [$foto('sistema-exemplo.webp', 'Ilustração da tela, com dados fictícios')],
    ],
];

$p = $paginas[$slug] ?? null;
if (!$p) {
    http_response_code(404);
}
// Aberta como /projetos/nome: os links e arquivos da página partem da raiz do site
$baseRaiz = true;
$indexar = (bool) $p;
$pagina = 'projeto';
$grafo = [];
// 'seo_titulo' e 'seo' são opcionais: título e descrição próprios para o Google
$titulo = ($p['seo_titulo'] ?? $p['nome'] ?? 'Projeto não encontrado') . ' | Sua Marca';
$descricao = isset($p['seo']) ? descricao_meta($p['seo']) : descricao_meta($p['resumo'] ?? (string) ($site['seo']['descricao'] ?? ''), t('serv_descricao_extra'));
if ($p) {
    $canonico = 'projetos/' . $slug;
    $migalhas = [[t('menu_projetos'), '#projetos'], [$p['nome'], $canonico]];
}
include __DIR__ . '/includes/cabecalho.php';

$galeria = function (array $fotos, string $classe): void { ?>
            <div class="galeria <?= $classe ?>">
                <?php foreach ($fotos as [$arq, $legenda, $larg, $alt]): ?>
                <figure>
                    <a href="<?= e(versao(PASTA_PROJETOS . $arq)) ?>" target="_blank" rel="noopener"><img src="<?= e(versao(PASTA_PROJETOS . $arq)) ?>" alt="<?= e($legenda) ?>" width="<?= $larg ?>" height="<?= $alt ?>" loading="lazy" decoding="async"></a>
                    <figcaption><?= e($legenda) ?></figcaption>
                </figure>
                <?php endforeach; ?>
            </div>
<?php };
?>
    <main class="pagina" id="conteudo" tabindex="-1">
        <?php if ($p): ?>
        <nav class="migalhas" aria-label="Você está em">
            <a href="./"><?= e(t('menu_inicio')) ?></a> <span aria-hidden="true">/</span>
            <a href="./#projetos"><?= e(t('menu_projetos')) ?></a> <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($p['nome']) ?></span>
        </nav>
        <article class="pagina-topo frente-<?= e($p['frente']) ?>">
            <p class="pagina-rot" aria-hidden="true">// <?= e($p['frente']) ?></p>
            <h1><?= e($p['nome']) ?></h1>
            <p class="lead"><?= e($p['resumo']) ?></p>
            <?php if (!empty($p['aviso'])): ?><p class="resultado"><strong><?= e($p['aviso']) ?></strong></p><?php endif; ?>
            <?php if ($p['botoes']): ?>
            <div class="botoes">
                <?php foreach ($p['botoes'] as $i => [$rotulo, $url]): ?>
                <a href="<?= e($url) ?>" <?= LINK_EXTERNO ?> class="btn <?= $i ? 'btn-linha' : 'btn-sol' ?>" data-evento="ver_projeto"><?= e($rotulo) ?><span class="sr-only"> (abre em nova aba)</span></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </article>

        <section class="secao detalhe-pagina" aria-label="<?= e('Detalhes: ' . $p['nome']) ?>">
            <?php foreach ($p['blocos'] as $tituloBloco => $itens): ?>
            <h2><?= e($tituloBloco) ?></h2>
            <ul class="incluso">
                <?php foreach ($itens as $item): ?><li><?= e($item) ?></li><?php endforeach; ?>
            </ul>
            <?php endforeach; ?>
            <h2>Imagens</h2>
            <?php $galeria($p['fotos'], count($p['fotos']) > 3 ? 'galeria-inteira' : '');
            if (!empty($p['celular'])): ?>
            <h2>No celular</h2>
            <?php $galeria($p['celular'], 'galeria-cel');
            endif; ?>
            <?php if (!empty($p['nota'])): ?><p><?= e($p['nota']) ?></p><?php endif; ?>
            <p class="voltar"><a href="./#projetos">← Voltar aos projetos</a></p>
        </section>
        <?php else: ?>
        <section class="pagina-topo" aria-labelledby="titulo-404">
            <h1 id="titulo-404">Projeto não encontrado</h1>
            <p class="voltar"><a href="./#projetos">← Voltar aos projetos</a></p>
        </section>
        <?php endif; ?>
    </main>
<?php include __DIR__ . '/includes/rodape.php'; ?>
