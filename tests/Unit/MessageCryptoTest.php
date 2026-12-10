<?php

declare(strict_types=1);
/**
 * This file is part of WeChat Shop SDK for PHP.
 *
 * @link     https://github.com/whalesky-labs/wechatStore-sdk-php
 * @document https://developers.weixin.qq.com/doc/store/shop/dev_before/guide.html
 * @contact  westng
 * @license  MIT
 */

namespace WechatStoreSdk\Tests\Unit;

use PHPUnit\Framework\TestCase;
use WechatStoreSdk\Callback\MessageCrypto;

/**
 * @internal
 * @coversNothing
 */
final class MessageCryptoTest extends TestCase
{
    public function testPlainCallbackSignatureAndXmlParsing(): void
    {
        $token = 'callback-token';
        $timestamp = '1700000000';
        $nonce = 'nonce';
        $parts = [$token, $timestamp, $nonce];
        sort($parts, SORT_STRING);
        $crypto = new MessageCrypto($token, str_repeat('a', 43), 'wx-app');

        self::assertTrue($crypto->verify([
            'signature' => sha1(implode('', $parts)),
            'timestamp' => $timestamp,
            'nonce' => $nonce,
        ], ''));
        self::assertSame(['Event' => 'product_update', 'CreateTime' => '1700000000'], $crypto->parseXml('<xml><Event>product_update</Event><CreateTime>1700000000</CreateTime></xml>'));
    }

    public function testEncryptedCallbackSignatureAndDecryption(): void
    {
        $token = 'callback-token';
        $encodingAesKey = base64_encode(str_repeat('k', 32));
        $appId = 'wx-app';
        $message = '<xml><Event>product_update</Event></xml>';
        $plaintext = random_bytes(16) . pack('N', strlen($message)) . $message . $appId;
        $padding = 32 - (strlen($plaintext) % 32);
        $plaintext .= str_repeat(chr($padding), $padding);
        $encrypted = base64_encode(openssl_encrypt($plaintext, 'AES-256-CBC', str_repeat('k', 32), OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, str_repeat('k', 16)));
        $timestamp = '1700000000';
        $nonce = 'nonce';
        $parts = [$token, $timestamp, $nonce, $encrypted];
        sort($parts, SORT_STRING);
        $crypto = new MessageCrypto($token, rtrim($encodingAesKey, '='), $appId);

        self::assertTrue($crypto->verify([
            'msg_signature' => sha1(implode('', $parts)),
            'timestamp' => $timestamp,
            'nonce' => $nonce,
        ], $encrypted));
        self::assertSame(['Event' => 'product_update'], $crypto->decrypt($encrypted));
    }
}
