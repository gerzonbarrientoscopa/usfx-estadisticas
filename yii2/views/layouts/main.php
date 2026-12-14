<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;
use app\assets\AppAsset;

$authenticated = !Yii::$app->user->isGuest
    && Yii::$app->session->get('valido') === 'valido';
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
                    <li><a href="<?= Html::encode(Url::to(['/site/index'])) ?>"><span>Inicio</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/site/links'])) ?>"><span>Enlaces</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/reports/titulados-carreras'])) ?>"><span>Titulados</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/reports/matriculados-por-departamentos'])) ?>"><span>Matrículas</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/reports/nuevos-facultad'])) ?>"><span>Nuevos</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/admissions/postulantes'])) ?>"><span>Admisión</span></a></li>
                    <li><a href="<?= Html::encode(Url::to(['/graduation/titulados-por-modalidad'])) ?>"><span>Egresados</span></a></li>
                    <li>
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
                <nav id="menu1" aria-label="Menú de inicio">
                    <div id="menu1title">Menú Inicio</div>
                    <ul>
                        <li><a href="<?= Html::encode(Url::to(['/site/index'])) ?>">Inicio</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/site/links'])) ?>">Enlaces de interés</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/reports/titulados-carreras'])) ?>">Evolución de títulos</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/reports/matriculados-por-departamentos'])) ?>">Matrícula por departamento</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/reports/nuevos-facultad'])) ?>">Nuevos por facultad</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/reports/nuevos-por-carrera'])) ?>">Nuevos por carrera</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/admissions/nuevos'])) ?>">Nuevos por carrera y gestión</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/admissions/postulantes'])) ?>">Postulantes</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/graduation/titulados-por-modalidad'])) ?>">Titulados por modalidad</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/graduation/egresados-titulados'])) ?>">Egresados y titulados</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/graduation/seguimiento-titulados'])) ?>">Seguimiento de titulados</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/mercosur/eficacia'])) ?>">Eficacia</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/mercosur/relacion-docente-estudiante'])) ?>">Relación docente-estudiante</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/mercosur/relacion-nuevos-titulados'])) ?>">Nuevos y titulados</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/mercosur/docentes-tiempo-completo'])) ?>">Docentes T.C.</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/mercosur/aprobados-materias'])) ?>">Aprobados por materia</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/enrollment/fiscal-particular'])) ?>">Matrícula fiscal/particular</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/enrollment/por-provincias'])) ?>">Matrícula por provincias</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/enrollment/matriculados-titulados'])) ?>">Matrícula y titulados</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/enrollment/regulares-carrera-sexo'])) ?>">Matrícula por sexo</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/course-reports/aprobados-reprobados'])) ?>">Aprobados y reprobados</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/course-reports/repitentes'])) ?>">Repitentes</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/course-reports/promedios'])) ?>">Promedios</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/programming/historico'])) ?>">Historial de programaciones</a></li>
                        <li><a href="<?= Html::encode(Url::to(['/programming/matriciales'])) ?>">Programación por facultad</a></li>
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
