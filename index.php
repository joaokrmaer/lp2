<?php
require __DIR__ . '/includes/dados.php';
require __DIR__ . '/includes/conteudo.php';

$lote = LOTE_VIGENTE;

// Dentro do sistema da faculdade a página é uma view do CodeIgniter e usa o cabeçalho
// institucional; solta no Apache, usa o cabeçalho próprio desta pasta. Se o controller
// que carregar esta view já montar header e footer, apague os dois require abaixo.
$no_sistema = function_exists('site_url');
$lp = $no_sistema ? rtrim(base_url(PASTA_NO_SITE), '/') : '.';

// Sem a arte do evento o hero fica em uma coluna só, centralizado.
$banner = file_exists(__DIR__ . '/assets/img/hero-simposio.png') ? 'hero-simposio.png' : '';

require __DIR__ . ($no_sistema ? '/includes/header-sistema.php' : '/includes/header.php');
?>

<section class="hero">
    <div class="lp-container<?= $banner ? '' : ' sem-foto' ?>">
        <div>
            <span class="selo-evento">20 e 21 de novembro de 2026</span>
            <h1>Workshop de Neuromonitorização Veterinária</h1>
            <p class="subtitulo">Workshop Brasileiro de Neuromonitorização Veterinária, Anestesia e Neurologia</p>
            <p class="tema">Neuromonitorização aplicada</p>
            <p class="lema">Do cérebro à analgesia: monitorando aquilo que realmente importa.</p>
            <p class="chamada">
                Nos dias 20 e 21 de novembro de 2026, a UFAPE reúne um corpo docente com atuação em anestesiologia,
                neurologia e terapia intensiva para discutir a interpretação do EEG, as análises espectrais, os índices
                processados e a monitorização neuromuscular. Na sexta-feira, a teoria aplicada prepara o participante
                para o treinamento prático presencial de sábado. Você também pode adquirir somente a teoria online,
                acompanhar ao vivo e acessar a gravação por 12 meses.
            </p>
            <p class="publico">
                <strong>Público alvo:</strong> médicos veterinários, anestesiologistas, intensivistas, residentes,
                pós-graduandos e profissionais interessados em monitorização avançada, anestesia de precisão e
                cuidado do paciente crítico.
            </p>
            <ul class="selos">
                <?php foreach ($selos as $selo): ?>
                    <li><?= $selo ?></li>
                <?php endforeach; ?>
            </ul>
            <div class="bts">
                <a class="bt bt-claro" href="#investimento">Garantir minha vaga</a>
                <a class="bt bt-linha" href="#programacao">Ver programação</a>
            </div>
        </div>
        <?php if ($banner): ?>
            <div class="foto">
                <img src="<?= $lp ?>/assets/img/<?= $banner ?>" alt="Workshop de Neuromonitorização Veterinária, Anestesia e Neurologia">
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="faixa-numeros">
    <dl class="lp-container">
        <?php foreach ($numeros as $rotulo => $valor): ?>
            <div>
                <dt><?= $rotulo ?></dt>
                <dd><?= $valor ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</div>

<section class="secao">
    <div class="lp-container">
        <div class="publico-alvo">
            <div>
                <span class="chapeu">Para quem é</span>
                <h2>Para quem decide olhando além do número</h2>
                <p>
                    Voltado a médicos veterinários, anestesiologistas, intensivistas, residentes, pós-graduandos e
                    profissionais interessados em monitorização avançada, anestesia de precisão e cuidado do
                    paciente crítico.
                </p>
                <p>
                    O workshop leva a neuromonitorização para a prática da rotina clínica de cães, gatos, equinos e
                    bovinos, tanto no centro cirúrgico quanto na UTI. O objetivo é treinar o participante a
                    interpretar EEG e índices derivados de forma clínica, reconhecer limitações e artefatos, integrar
                    diferentes tecnologias de monitorização e usar os dados para responder perguntas práticas sobre
                    hipnose, nocicepção, analgesia, despertar, sedação e risco de deterioração.
                </p>
            </div>
            <ul class="lista-diferenciais">
                <?php foreach ($diferenciais as $item): ?>
                    <li><?= $item ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="secao secao-video" id="como-foi">
    <div class="lp-container">
        <div class="bloco-video">
            <div class="texto-video">
                <span class="chapeu">Veja como foi</span>
                <h2>Como foi o nosso workshop</h2>
                <p>
                    Os melhores momentos do treinamento realizado nos dias 20 e 21 de novembro, na UFAPE.
                </p>
                <a class="bt bt-claro" href="#investimento">Quero acessar a gravação</a>
            </div>
            <div class="moldura-video">
                <video controls playsinline preload="metadata"
                       src="<?= $lp ?>/assets/video/como-foi-o-workshop.mp4#t=0.1">
                    Seu navegador não reproduz vídeo.
                </video>
            </div>
        </div>
    </div>
</section>

<section class="secao cinza" id="programacao">
    <div class="lp-container">
        <h2 class="titulo-secao">Programação <span>do workshop</span></h2>
        <p class="intro">
            Sexta-feira de teoria aplicada e sábado de prática presencial, das 08h30 às 18h nos dois dias. A teoria
            também pode ser acompanhada online, ao vivo, com gravação disponível por 12 meses.
        </p>

        <?php foreach ($programacao as $dia): ?>
            <h3 class="dia"><?= $dia['data'] ?> <span><?= $dia['tema'] ?></span></h3>
            <div class="agenda">
                <?php foreach ($dia['linhas'] as [$hora, $atividade, $quem, $foco]): ?>
                    <div class="linha">
                        <span class="hora"><?= $hora ?></span>
                        <span class="atividade">
                            <?= $atividade ?>
                            <?php if ($foco): ?><span class="foco"><?= $foco ?></span><?php endif; ?>
                        </span>
                        <span class="palestrante">
                            <?php foreach (retratos_da_linha($quem) as $retrato): ?>
                                <img src="<?= $lp ?>/assets/img/<?= $retrato ?>" alt="" loading="lazy">
                            <?php endforeach; ?>
                            <?= $quem ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="secao" id="investimento">
    <div class="lp-container">
        <h2 class="titulo-secao">Escolha sua <span>modalidade</span></h2>

        <div class="grade-precos">
            <?php foreach ($modalidades as $id => $modalidade): ?>
                <article class="lp-card card-preco">
                    <h3>
                        <?= $modalidade['titulo'] ?>
                        <?php if (!empty($modalidade['subtitulo'])): ?><span class="subtitulo-card"><?= $modalidade['subtitulo'] ?></span><?php endif; ?>
                    </h3>
                    <p class="nota"><?= $modalidade['nota'] ?></p>
                    <div class="valores">
                        <?php foreach ($categorias as $cat_id => $cat_label): ?>
                            <div>
                                <p class="publico<?= $cat_id === CATEGORIA_COM_CUPOM ? ' forte' : '' ?>"><?= $cat_label ?></p>
                                <?php if ($cat_id === CATEGORIA_COM_CUPOM): ?>
                                    <p class="preco">
                                        <span class="selo-desconto"><?= desconto_em_texto() ?></span>
                                    </p>
                                <?php else: ?>
                                    <p class="preco">
                                        <b><?= formatar_brl(valor_cheio($id, $lote)) ?></b>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="bt js-abrir-popup" data-modalidade="<?= $id ?>"><?= $modalidade['botao'] ?? 'Quero minha vaga' ?></button>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="inclusos">
            <?php foreach ($inclusos as $item): ?>
                <p><?= $item ?></p>
            <?php endforeach; ?>
        </div>

        <p class="aviso-lote">
            Aluno e ex-aluno UFAPE têm 20% de desconto, mediante comprovação do vínculo com a
            secretaria.
        </p>
    </div>
</section>

<section class="secao cinza" id="palestrantes">
    <div class="lp-container">
        <span class="chapeu">Corpo docente</span>
        <h2 class="titulo-secao">Palestrantes <span>confirmados</span></h2>
        <div class="grade-palestrantes">
            <?php foreach ($palestrantes as $p): ?>
                <?php require __DIR__ . '/includes/card-palestrante.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="secao" id="faq">
    <div class="lp-container">
        <h2 class="titulo-secao">Dúvidas <span>frequentes</span></h2>
        <div class="faq">
            <?php foreach ($faq as [$pergunta, $resposta]): ?>
                <details>
                    <summary><?= $pergunta ?></summary>
                    <p class="resposta"><?= $resposta ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="chamada-final">
    <div class="lp-container">
        <h2>Do cérebro à analgesia, monitorando aquilo que realmente importa</h2>
        <p>20 e 21 de novembro de 2026, <?= $endereco_evento ?>.</p>
        <a class="bt bt-claro" href="#investimento">Fazer minha inscrição</a>
        <div class="mapa">
            <iframe
                src="https://www.google.com/maps?q=<?= urlencode($endereco_mapa) ?>&amp;output=embed"
                title="Mapa do local do evento"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen></iframe>
        </div>
        <a class="link-mapa" href="https://www.google.com/maps/search/?api=1&amp;query=<?= urlencode($endereco_mapa) ?>" target="_blank" rel="noopener">Abrir no Google Maps</a>
    </div>
</section>

<?php
require __DIR__ . '/includes/popup-inscricao.php';
require __DIR__ . '/includes/popup-palestrante.php';
require __DIR__ . ($no_sistema ? '/includes/footer-sistema.php' : '/includes/footer.php');
