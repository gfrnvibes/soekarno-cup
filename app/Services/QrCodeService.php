<?php

namespace App\Services;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public static function makeToken(string $type, int $id): string
    {
        return substr(hash_hmac('sha256', "{$type}:{$id}", (string) config('app.key')), 0, 16);
    }

    public static function verifyToken(string $type, int $id, string $token): bool
    {
        return hash_equals(static::makeToken($type, $id), $token);
    }

    public static function verifyUrl(string $type, int $id): string
    {
        return route('verify.member', [
            'type' => $type,
            'id' => $id,
            'token' => static::makeToken($type, $id),
        ]);
    }

    public static function dataUri(string $content): string
    {
        $options = new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
            'scale' => 5,
            'quietzoneSize' => 2,
            'outputBase64' => true,
        ]);

        return (new QRCode($options))->render($content);
    }
}
