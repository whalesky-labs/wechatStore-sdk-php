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
use WechatStoreSdk\Callback\EventDispatcher;
use WechatStoreSdk\Client\WechatStoreClient;
use WechatStoreSdk\Exception\ApiException;
use WechatStoreSdk\Exception\ValidationException;
use WechatStoreSdk\Tests\Mock\FakeTransport;

/**
 * @internal
 * @coversNothing
 */
final class WechatStoreClientTest extends TestCase
{
    public function testDocumentedOperationIsCallableAndInjectsAccessToken(): void
    {
        $transport = new FakeTransport();
        $client = new WechatStoreClient('app-id', 'app-secret', ['accessToken' => 'shop-token'], $transport);

        $response = $client->addproduct()->setParams(['title' => '测试商品'])->send();

        self::assertSame(['errcode' => 0, 'errmsg' => 'ok'], $response);
        self::assertSame('POST', $transport->requests[0]['method']);
        self::assertSame('https://api.weixin.qq.com/channels/ec/product/add', $transport->requests[0]['url']);
        self::assertSame(['access_token' => 'shop-token'], $transport->requests[0]['options']['query']);
        self::assertSame(['title' => '测试商品'], $transport->requests[0]['options']['json']);
    }

    public function testAccessTokenEndpointUsesItsDocumentedQueryParameters(): void
    {
        $transport = new FakeTransport();
        $client = new WechatStoreClient('app-id', 'app-secret', [], $transport);

        $client->api('getAccessToken', [
            'appid' => 'app-id',
            'secret' => 'app-secret',
            'grant_type' => 'client_credential',
        ]);

        self::assertSame('GET', $transport->requests[0]['method']);
        self::assertSame([
            'appid' => 'app-id',
            'secret' => 'app-secret',
            'grant_type' => 'client_credential',
        ], $transport->requests[0]['options']['query']);
        self::assertArrayNotHasKey('json', $transport->requests[0]['options']);
    }

    public function testUnknownApiNameIsRejected(): void
    {
        $client = new WechatStoreClient('app-id', 'app-secret', [], new FakeTransport());

        $this->expectException(ValidationException::class);
        $client->call('notAWeChatShopApi');
    }

    public function testPlatformErrorsIncludeRequestId(): void
    {
        $transport = new FakeTransport();
        $transport->response['body'] = '{"errcode":48001,"errmsg":"api unauthorized","rid":"rid-1"}';
        $client = new WechatStoreClient('app-id', 'app-secret', ['accessToken' => 'token'], $transport);

        try {
            $client->call('getproduct', ['product_id' => 'p-1']);
            self::fail('Expected the API error to be thrown.');
        } catch (ApiException $exception) {
            self::assertSame(48001, $exception->apiCode());
            self::assertSame('rid-1', $exception->requestId());
        }
    }

    public function testManifestContainsAllImportedApiOperations(): void
    {
        $client = new WechatStoreClient();
        $manifest = $client->apiManifest();

        self::assertCount(292, $manifest);
        self::assertArrayHasKey('addproduct', $manifest);
        self::assertArrayHasKey('getAccessToken', $manifest);
        foreach ($manifest as $api) {
            self::assertNotEmpty($api['endpoint'] ?? null, $api['name'] . ' endpoint');
            self::assertNotEmpty($api['schemas'] ?? null, $api['name'] . ' request/response schema');
            self::assertTrue(method_exists($client, $api['name']), $api['name'] . ' generated method');
            $requestClass = sprintf('WechatStoreSdk\Api\%s\%s', $api['category'], $api['operation']);
            self::assertTrue(class_exists($requestClass), $api['name'] . ' request definition');
            $request = new $requestClass();
            self::assertSame(parse_url($api['endpoint'], PHP_URL_PATH), $request->getUrl());
            self::assertSame($api['method'], $request->getMethod());
            $expectedContentType = str_contains($request->getUrl(), '/upload') ? 'multipart/form-data' : 'application/json';
            self::assertSame($expectedContentType, $request->getContentType());
        }
    }

    public function testEveryDocumentedApiDispatchesThroughItsGeneratedClientMethod(): void
    {
        $transport = new FakeTransport();
        $client = new WechatStoreClient(options: ['accessToken' => 'test-token'], transport: $transport);
        $manifest = $client->apiManifest();

        foreach ($manifest as $api) {
            $client->{$api['name']}()->send();
            $request = $transport->requests[array_key_last($transport->requests)];

            self::assertSame($api['method'], $request['method'], $api['name'] . ' HTTP method');
            self::assertSame($api['endpoint'], $request['url'], $api['name'] . ' endpoint');
        }

        self::assertCount(count($manifest), $transport->requests);
    }

    public function testCallbackCatalogAndDispatcherCoverDocumentedEvents(): void
    {
        $dispatcher = new EventDispatcher();
        $received = [];
        $dispatcher->on('channels_ec_order_pay', static function (array $event) use (&$received): void {
            $received[] = $event;
        });
        $dispatcher->dispatch(['Event' => 'channels_ec_order_pay', 'OrderId' => 'order-1']);

        self::assertCount(43, $dispatcher->documentedEvents());
        self::assertSame([['Event' => 'channels_ec_order_pay', 'OrderId' => 'order-1']], $received);
    }
}
