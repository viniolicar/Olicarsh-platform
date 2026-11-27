<?php
/**
 * Rodapé global e carregamento de scripts.
 *
 * $page['scripts'] (opcional): scripts específicos da página, relativos a /assets.
 */

declare(strict_types=1);

$footerGroups = [
    'Investimentos' => [
        ['Renda Fixa', 'renda-fixa.php'],
        ['Renda Variável', 'renda-variavel.php'],
        ['Criptomoedas', 'criptomoedas.php'],
    ],
    'Ferramentas' => [
        ['Calculadora de rendimentos', 'calculadora.php'],
        ['Indicadores do mercado', 'mercado.php'],
    ],
    'Aprender' => [
        ['Biblioteca de conteúdos', 'aprenda.php'],
        ['Trilha para iniciantes', 'aprenda.php#iniciante'],
    ],
];
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="site-footer__grid">
            <div class="site-footer__about">
                <a class="brand" href="index.php" aria-label="<?= e($app['name']) ?> — página inicial">
                    <?= brand_mark() ?>
                    <span class="brand-word">olica<span>rsh</span></span>
                </a>
                <p><?= e($app['tagline']) ?> Educação financeira, ferramentas de simulação e indicadores do mercado em um só lugar.</p>
            </div>

            <?php foreach ($footerGroups as $groupTitle => $links): ?>
            <div>
                <h3 class="site-footer__title"><?= e($groupTitle) ?></h3>
                <ul class="site-footer__links">
                    <?php foreach ($links as [$label, $href]): ?>
                    <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>

        <p class="site-footer__disclaimer">
            O Olicarsh é uma plataforma exclusivamente educacional e informativa. Não é instituição financeira nem corretora,
            não recebe recursos de usuários e não executa operações. Os conteúdos e simulações não constituem recomendação
            de investimento. Rentabilidade passada não é garantia de rentabilidade futura. Antes de investir, avalie seus
            objetivos, seu perfil e consulte as informações oficiais de cada produto.
        </p>

        <div class="site-footer__bottom">
            <span>&copy; <?= (int) $app['year'] ?> <?= e($app['name']) ?>. Todos os direitos reservados.</span>
            <span>Feito para quem quer entender o próprio dinheiro.</span>
        </div>
    </div>
</footer>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<?php foreach ($page['scripts'] ?? [] as $script): ?>
<script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
