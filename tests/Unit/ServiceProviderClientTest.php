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
use WechatStoreSdk\Auth\ServiceProviderClient;
use WechatStoreSdk\Tests\Mock\FakeTransport;

/**
 * @internal
 * @coversNothing
 */
final class ServiceProviderClientTest extends TestCase
{
    public function testAuthorizerTokenExchangeUsesComponentTokenAndRefreshToken(): void
    {
        $transport = new FakeTransport();
        $client = new ServiceProviderClient('component-app', 'component-secret', $transport);

        $client->getAuthorizerAccessToken('component-token', 'authorizer-app', 'refresh-token');

        self::assertSame('https://api.weixin.qq.com/cgi-bin/component/api_authorizer_token', $transport->requests[0]['url']);
        self::assertSame(['component_access_token' => 'component-token'], $transport->requests[0]['options']['query']);
        self::assertSame([
            'component_appid' => 'component-app',
            'authorizer_appid' => 'authorizer-app',
            'authorizer_refresh_token' => 'refresh-token',
        ], $transport->requests[0]['options']['json']);
    }

    public function testBuildsEncodedAuthorizationUrl(): void
    {
        $client = new ServiceProviderClient('component-app', 'component-secret', new FakeTransport());

        self::assertSame(
            'https://mp.weixin.qq.com/cgi-bin/componentloginpage?component_appid=component-app&pre_auth_code=pre-code&redirect_uri=https%3A%2F%2Fexample.com%2Fcallback%3Fx%3D1&auth_type=3',
            $client->buildAuthorizationUrl('pre-code', 'https://example.com/callback?x=1'),
        );
    }
}
