<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\TooManyRequestsHttpException;

/**
 * Base controller for every protected portal page.
 */
class PortalController extends Controller
{
    protected function publicActions(): array
    {
        return [];
    }

    public function beforeAction($action): bool
    {
        $headers = Yii::$app->response->headers;
        $headers->set('Cache-Control', 'no-store, private');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'no-referrer');
        $headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        if (YII_ENV_PROD) {
            $headers->set('X-Frame-Options', 'SAMEORIGIN');
            $headers->set(
                'Content-Security-Policy',
                "default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'",
            );
        }

        if (!parent::beforeAction($action)) {
            return false;
        }

        if (in_array($action->id, $this->publicActions(), true)) {
            return true;
        }

        if (!$this->consumePortalRequest()) {
            throw new TooManyRequestsHttpException(60, 'Se alcanzó el límite temporal de consultas.');
        }

        return true;
    }

    public function behaviors(): array
    {
        $rules = [];
        $publicActions = $this->publicActions();

        if ($publicActions !== []) {
            $rules[] = [
                'allow' => true,
                'actions' => $publicActions,
                'roles' => ['?', '@'],
            ];
        }

        $rules[] = [
            'allow' => true,
            'roles' => ['@'],
            'matchCallback' => static fn (): bool =>
                Yii::$app->session->get('valido') === 'valido',
        ];

        return array_merge(parent::behaviors(), [
            'portalAccess' => [
                'class' => AccessControl::class,
                'rules' => $rules,
            ],
        ]);
    }

    private function consumePortalRequest(): bool
    {
        $identityId = Yii::$app->user->getId();
        $actor = $identityId === null
            ? 'ip:' . (Yii::$app->request->userIP ?: 'unknown')
            : 'user:' . (string) $identityId;
        $cacheKey = 'portal-request-' . hash('sha256', $actor) . '-' . intdiv(time(), 60);
        $mutex = Yii::$app->mutex;

        if (!$mutex->acquire($cacheKey, 1)) {
            return false;
        }

        try {
            $count = Yii::$app->cache->get($cacheKey);
            if ($count === false) {
                return Yii::$app->cache->set($cacheKey, 1, 120);
            }
            if (!is_int($count) || $count >= 120) {
                return false;
            }
            return Yii::$app->cache->set($cacheKey, $count + 1, 120);
        } finally {
            $mutex->release($cacheKey);
        }
    }
}
