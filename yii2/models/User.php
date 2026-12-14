<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

final class User extends BaseObject implements IdentityInterface
{
    public string $id = '';
    public string $userCode = '';

    public static function findIdentity($id): ?self
    {
        if (!is_string($id) && !is_int($id)) {
            return null;
        }

        $row = Yii::$app->db->createCommand(
            'SELECT TOP 1 IdPersona, CodigoUsuario FROM Usuarios WHERE IdPersona = :id',
            [':id' => (string) $id],
        )->queryOne();

        return is_array($row) ? self::fromDatabaseRow($row) : null;
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return null;
    }

    public static function findByAccessKey(string $key): ?self
    {
        $row = Yii::$app->db->createCommand(
            'SELECT TOP 1 IdPersona, CodigoUsuario FROM Usuarios WHERE Llave = :key',
            [':key' => $key],
        )->queryOne();

        return is_array($row) ? self::fromDatabaseRow($row) : null;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAuthKey(): ?string
    {
        return null;
    }

    public function validateAuthKey($authKey): bool
    {
        return false;
    }

    public function getUserCode(): string
    {
        return $this->userCode;
    }

    private static function fromDatabaseRow(array $row): self
    {
        return new self([
            'id' => (string) ($row['IdPersona'] ?? ''),
            'userCode' => (string) ($row['CodigoUsuario'] ?? ''),
        ]);
    }
}
