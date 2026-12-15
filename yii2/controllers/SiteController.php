<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\User;
use app\components\LegacySsoRequest;
use Throwable;
use Yii;
use yii\filters\VerbFilter;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends PortalController
{
    protected function publicActions(): array
    {
        return ['login', 'auth-callback', 'error'];
    }

    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['POST'],
                    'auth-callback' => ['GET'],
                ],
            ],
        ]);
    }

    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string|Response
    {
        if (Yii::$app->session->get('valido') !== 'valido') {
            return $this->redirect(['/site/login']);
        }

        return $this->render('index');
    }

    public function actionLinks(): string
    {
        return $this->render('links', [
            'links' => [
                ['label' => 'Administración Central', 'url' => 'https://usfx.info'],
                ['label' => 'Vicerrectorado', 'url' => 'https://vicerrectorado.usfx.info'],
                ['label' => 'Departamento de Servicios Académicos', 'url' => 'https://www.usfx.info/dsa/'],
                ['label' => 'Instituto Nacional de Cancerología', 'url' => 'https://www.usfx.info/cancerologia/'],
                ['label' => 'Extensión Universitaria', 'url' => 'https://www.usfx.info/extension/index.html'],
                ['label' => 'Hospital Universitario', 'url' => 'https://hospitaluni.net'],
                ['label' => 'PSCU — Proyecto Sucre Ciudad Universitaria', 'url' => 'https://www.pscu.edu.bo/'],
            ],
        ]);
    }

    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest && Yii::$app->session->get('valido') === 'valido') {
            return $this->redirect(Yii::$app->homeUrl);
        }

        return $this->render('login', [
            'denied' => false,
            'serviceUnavailable' => false,
        ]);
    }

    /**
     * Preserves the institution's existing cu/nu/hu callback, without trusting
     * nu for authorization or interpolating cu into SQL.
     */
    public function actionAuthCallback(): Response|string
    {
        Yii::$app->response->headers->set('Cache-Control', 'no-store, private');
        Yii::$app->response->headers->set('Referrer-Policy', 'no-referrer');
        Yii::$app->response->headers->set('X-Content-Type-Options', 'nosniff');

        if (!$this->consumeCallbackAttempt()) {
            Yii::$app->response->statusCode = 429;
            return $this->render('login', [
                'denied' => true,
                'serviceUnavailable' => false,
            ]);
        }

        $key = Yii::$app->request->get('cu');
        $levelEncoded = Yii::$app->request->get('nu');
        $timeValue = Yii::$app->request->get('hu');
        $skipHuCheck = filter_var(
            getenv('SSO_SKIP_HU_CHECK') ?: 'false',
            FILTER_VALIDATE_BOOLEAN,
        );

        if (
            !is_string($key)
            || $key === ''
            || strlen($key) > 256
            || preg_match('/[\x00-\x1F\x7F]/', $key)
            || !LegacySsoRequest::hasValidLevel($levelEncoded)
            || (!$skipHuCheck && !LegacySsoRequest::hasFreshTimestamp($timeValue))
        ) {
            Yii::$app->response->statusCode = 403;
            return $this->render('login', [
                'denied' => true,
                'serviceUnavailable' => false,
            ]);
        }

        try {
            $identity = User::findByAccessKey($key);
        } catch (Throwable $exception) {
            Yii::error('No se pudo consultar la base de datos de autenticación.', __METHOD__);
            Yii::$app->response->statusCode = 503;
            return $this->render('login', [
                'denied' => false,
                'serviceUnavailable' => true,
            ]);
        }

        if ($identity === null) {
            Yii::$app->response->statusCode = 403;
            return $this->render('login', [
                'denied' => true,
                'serviceUnavailable' => false,
            ]);
        }

        $session = Yii::$app->session;
        Yii::$app->user->logout(false);
        $session->removeAll();
        $session->regenerateID(true);

        if (!Yii::$app->user->login($identity, 0)) {
            Yii::error('No se pudo iniciar la sesión institucional.', __METHOD__);
            Yii::$app->response->statusCode = 503;
            return $this->render('login', [
                'denied' => false,
                'serviceUnavailable' => true,
            ]);
        }

        $session->set('valido', 'valido');
        $session->set('idusuario', $identity->getId());
        $session->set('codusuario', $identity->getUserCode());

        return $this->redirect(Yii::$app->homeUrl);
    }

    public function actionLogout(): Response
    {
        Yii::$app->user->logout();
        return $this->redirect(['/site/login']);
    }

    private function consumeCallbackAttempt(): bool
    {
        $ip = Yii::$app->request->userIP ?: 'unknown';
        $cacheKey = 'sso-attempts-' . hash('sha256', $ip) . '-' . intdiv(time(), 60);
        $cache = Yii::$app->cache;
        $mutex = Yii::$app->mutex;

        if (!$mutex->acquire($cacheKey, 1)) {
            return false;
        }

        try {
            $count = $cache->get($cacheKey);
            if ($count === false) {
                return $cache->set($cacheKey, 1, 120);
            }

            if (!is_int($count) || $count >= 60) {
                return false;
            }

            return $cache->set($cacheKey, $count + 1, 120);
        } finally {
            $mutex->release($cacheKey);
        }
    }

}
