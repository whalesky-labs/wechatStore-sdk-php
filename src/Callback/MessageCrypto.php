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

namespace WechatStoreSdk\Callback;

use WechatStoreSdk\Exception\ValidationException;

final class MessageCrypto
{
    public function __construct(
        private readonly string $token,
        private readonly string $encodingAesKey,
        private readonly string $appId,
    ) {}

    /** @param array<string, string> $query */
    public function verify(array $query, string $encryptedMessage): bool
    {
        $signature = $query['msg_signature'] ?? $query['signature'] ?? '';
        $timestamp = $query['timestamp'] ?? '';
        $nonce = $query['nonce'] ?? '';
        if ($signature === '' || $timestamp === '' || $nonce === '') {
            return false;
        }

        $parts = [$this->token, $timestamp, $nonce];
        if (isset($query['msg_signature'])) {
            $parts[] = $encryptedMessage;
        }
        sort($parts, SORT_STRING);

        return hash_equals(sha1(implode('', $parts)), $signature);
    }

    /** @return array<string, mixed> */
    public function decrypt(string $encryptedMessage): array
    {
        $key = base64_decode($this->encodingAesKey . '=', true);
        if ($key === false || strlen($key) !== 32) {
            throw new ValidationException('EncodingAESKey must decode to exactly 32 bytes.');
        }

        $ciphertext = base64_decode($encryptedMessage, true);
        if ($ciphertext === false || $ciphertext === '') {
            throw new ValidationException('The encrypted callback payload is not valid base64.');
        }

        $plaintext = openssl_decrypt($ciphertext, 'AES-256-CBC', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, substr($key, 0, 16));
        if ($plaintext === false || strlen($plaintext) < 32) {
            throw new ValidationException('The callback payload could not be decrypted.');
        }

        $padding = ord($plaintext[strlen($plaintext) - 1]);
        if ($padding < 1 || $padding > 32 || substr($plaintext, -$padding) !== str_repeat(chr($padding), $padding)) {
            throw new ValidationException('The encrypted callback payload has invalid padding.');
        }
        $plaintext = substr($plaintext, 0, -$padding);
        $length = unpack('Nlength', substr($plaintext, 16, 4))['length'] ?? null;
        if (! is_int($length) || $length < 0 || strlen($plaintext) < 20 + $length + strlen($this->appId)) {
            throw new ValidationException('The decrypted callback payload has an invalid message length.');
        }

        $message = substr($plaintext, 20, $length);
        $appId = substr($plaintext, 20 + $length);
        if (! hash_equals($this->appId, $appId)) {
            throw new ValidationException('The decrypted callback AppID does not match the configured AppID.');
        }

        return $this->parseXml($message);
    }

    /** @return array<string, mixed> */
    public function parseXml(string $xml): array
    {
        $previous = libxml_use_internal_errors(true);
        try {
            $element = simplexml_load_string($xml, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS);
            if ($element === false) {
                throw new ValidationException('The callback body is not valid XML.');
            }

            $result = [];
            foreach ($element->children() as $child) {
                $name = $child->getName();
                $value = trim((string) $child);
                $result[$name] = $name === 'Encrypt' ? $value : ($value === '' ? '' : $value);
            }

            return $result;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }
}
