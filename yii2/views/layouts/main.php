<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\AppAsset;
use app\components\PortalNavigation;

$authenticated = !Yii::$app->user->isGuest
    && Yii::$app->session->get('valido') === 'valido';
$currentRoute = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
$sections = PortalNavigation::sections();
$activeSectionId = PortalNavigation::resolveSection(
    $currentRoute,
    Yii::$app->request->get('section'),
);
$activeSection = $sections[$activeSectionId];
AppAsset::register($this);
$this->registerMetaTag(['charset' => Yii::$app->charset]);
$this->registerMetaTag([
    'name' => 'viewport',
    'content' => 'width=device-width, initial-scale=1',
]);
$this->registerMetaTag([
    'name' => 'referrer',
    'content' => 'no-referrer',
]);
$this->registerLinkTag([
    'rel' => 'icon',
    'type' => 'image/png',
    'href' => Url::to('@web/images/esc.png'),
]);
?>
<?php $this->beginPage() ?>
<!doctype html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <title><?= Html::encode($this->title ?: 'San Francisco Xavier en Cifras') ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<div id="pagewidth">
    <header id="header">
        <a class="portal-brand" href="<?= Html::encode(Url::to(['/site/index'])) ?>">
            <?= Html::img('@web/images/titulo.gif', [
                'width' => 634,
                'height' => 70,
                'alt' => 'San Francisco Xavier en Cifras',
            ]) ?>
        </a>
        <?php if ($authenticated): ?>
            <nav id="menu2" aria-label="Navegación principal">
                <ul>
                    <?php foreach ($sections as $sectionId => $section): ?>
                        <?php $isActiveSection = $activeSectionId === $sectionId; ?>
                        <li<?= $isActiveSection ? ' id="current"' : '' ?>>
                            <?= Html::a(
                                Html::tag('span', Html::encode($section['label'])),
                                $section['topRoute'],
                                $isActiveSection ? ['aria-current' => 'page'] : [],
                            ) ?>
                        </li>
                    <?php endforeach; ?>
                    <li class="portal-logout-item">
                        <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'portal-logout']) ?>
                        <?= Html::submitButton('Salir', ['class' => 'portal-logout-button']) ?>
                        <?= Html::endForm() ?>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </header>

    <div class="portal-shell<?= $authenticated ? '' : ' portal-shell-guest' ?>">
        <?php if ($authenticated): ?>
            <aside id="leftcol" aria-label="Menú lateral">
                <nav id="menu1" aria-label="Menú de <?= Html::encode($activeSection['label']) ?>">
                    <div id="menu1title">Menú <?= Html::encode($activeSection['label']) ?></div>
                    <ul>
                        <?php foreach ($activeSection['items'] as $item): ?>
                            <?php $isCurrentItem = $item['path'] === $currentRoute; ?>
                            <li<?= $isCurrentItem ? ' class="active"' : '' ?>>
                                <?= Html::a(
                                    Html::encode($item['label']),
                                    $item['url'],
                                    $isCurrentItem ? ['aria-current' => 'page'] : [],
                                ) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            </aside>
        <?php endif; ?>

        <main id="mainco2" role="main">
            <?= $content ?>
        </main>
    </div>

    <footer id="footer">
        Dirección de Tecnologías de Información y Comunicación
    </footer>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
