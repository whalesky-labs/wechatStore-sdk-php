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
use WechatStoreSdk\Client\HttpClientFactory;
use WechatStoreSdk\Client\WechatStoreClient;

/**
 * @internal
 * @coversNothing
 */
final class RuntimeModeTest extends TestCase
{
    private false|string $originalRuntimeMode;

    private false|string $originalOceanEngineRuntimeMode;

    protected function setUp(): void
    {
        $this->originalRuntimeMode = getenv('WECHATSTORE_RUNTIME_MODE');
        $this->originalOceanEngineRuntimeMode = getenv('OCEANENGINE_RUNTIME_MODE');
        putenv('WECHATSTORE_RUNTIME_MODE');
        putenv('OCEANENGINE_RUNTIME_MODE');
        WechatStoreClient::setRuntimeMode('auto');
    }

    protected function tearDown(): void
    {
        if ($this->originalRuntimeMode === false) {
            putenv('WECHATSTORE_RUNTIME_MODE');
        } else {
            putenv('WECHATSTORE_RUNTIME_MODE=' . $this->originalRuntimeMode);
        }
        if ($this->originalOceanEngineRuntimeMode === false) {
            putenv('OCEANENGINE_RUNTIME_MODE');
        } else {
            putenv('OCEANENGINE_RUNTIME_MODE=' . $this->originalOceanEngineRuntimeMode);
        }
        WechatStoreClient::setRuntimeMode('auto');
    }

    public function testAutomaticallyDetectsCurrentRuntime(): void
    {
        self::assertContains(WechatStoreClient::getRuntimeMode(), ['fpm', 'cli', 'swoole']);
    }

    public function testEnvironmentVariableOverridesAutomaticDetection(): void
    {
        putenv('WECHATSTORE_RUNTIME_MODE=swoole');

        self::assertSame('swoole', WechatStoreClient::getRuntimeMode());
    }

    public function testOceanEngineEnvironmentVariableRemainsSupported(): void
    {
        putenv('OCEANENGINE_RUNTIME_MODE=fpm');

        self::assertSame('fpm', WechatStoreClient::getRuntimeMode());
    }

    public function testManualModeOverridesEnvironmentVariable(): void
    {
        putenv('WECHATSTORE_RUNTIME_MODE=swoole');
        WechatStoreClient::setRuntimeMode('cli');

        self::assertSame('cli', WechatStoreClient::getRuntimeMode());
    }

    public function testInvalidManualModeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        WechatStoreClient::setRuntimeMode('invalid');
    }

    public function testClientPoolIsReusedOutsideSwoole(): void
    {
        WechatStoreClient::setRuntimeMode('cli');

        $firstClient = HttpClientFactory::create(['timeout' => 5]);
        $secondClient = HttpClientFactory::create(['timeout' => 5]);

        self::assertSame($firstClient, $secondClient);
    }

    public function testClientPoolIsBypassedInSwooleMode(): void
    {
        WechatStoreClient::setRuntimeMode('swoole');

        $firstClient = HttpClientFactory::create(['timeout' => 5]);
        $secondClient = HttpClientFactory::create(['timeout' => 5]);

        self::assertNotSame($firstClient, $secondClient);
    }
}
