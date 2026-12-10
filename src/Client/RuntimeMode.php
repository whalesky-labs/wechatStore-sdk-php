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

namespace WechatStoreSdk\Client;

use Swoole\Coroutine;

final class RuntimeMode
{
    private const AUTO = 'auto';

    private const FPM = 'fpm';

    private const CLI = 'cli';

    private const SWOOLE = 'swoole';

    private static string $mode = self::AUTO;

    public static function set(string $mode): void
    {
        $mode = strtolower(trim($mode));
        if (! in_array($mode, [self::AUTO, self::FPM, self::CLI, self::SWOOLE], true)) {
            throw new \InvalidArgumentException('Runtime mode must be one of auto, fpm, cli, or swoole.');
        }

        self::$mode = $mode;
        HttpClientFactory::clearPool();
    }

    public static function get(): string
    {
        if (self::$mode !== self::AUTO) {
            return self::$mode;
        }

        foreach (['WECHATSTORE_RUNTIME_MODE', 'OCEANENGINE_RUNTIME_MODE'] as $environmentVariable) {
            $environmentMode = getenv($environmentVariable);
            if (is_string($environmentMode) && $environmentMode !== '') {
                $environmentMode = strtolower(trim($environmentMode));
                if (in_array($environmentMode, [self::FPM, self::CLI, self::SWOOLE], true)) {
                    return $environmentMode;
                }
            }
        }

        if (self::isSwooleCoroutine()) {
            return self::SWOOLE;
        }

        if (PHP_SAPI === 'fpm-fcgi' || PHP_SAPI === 'cgi-fcgi') {
            return self::FPM;
        }

        return self::CLI;
    }

    public static function canReuseClient(): bool
    {
        return self::get() !== self::SWOOLE;
    }

    private static function isSwooleCoroutine(): bool
    {
        foreach ([Coroutine::class, \OpenSwoole\Coroutine::class] as $coroutineClass) {
            if (! class_exists($coroutineClass)) {
                continue;
            }

            try {
                return $coroutineClass::getCid() > -1;
            } catch (\Throwable) {
                return false;
            }
        }

        return false;
    }
}
