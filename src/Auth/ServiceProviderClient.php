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

namespace WechatStoreSdk\Auth;

use GuzzleHttp\ClientInterface;
use WechatStoreSdk\Client\HttpClientFactory;
use WechatStoreSdk\Exception\ApiException;
use WechatStoreSdk\Exception\TransportException;
use WechatStoreSdk\Exception\ValidationException;
use WechatStoreSdk\Transport\GuzzleTransport;
use WechatStoreSdk\Transport\TransportInterface;

final class ServiceProviderClient
{
    private readonly TransportInterface $transport;

    public function __construct(
        private readonly string $componentAppId,
        private readonly string $componentAppSecret,
        ?TransportInterface $transport = null,
        ?ClientInterface $httpClient = null,
    ) {
        $this->transport = $transport ?? new GuzzleTransport($httpClient ?? HttpClientFactory::create(['timeout' => 30]));
    }

    /** @return array<string, mixed> */
    public function getComponentAccessToken(string $componentVerifyTicket): array
    {
        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_component_token', [], [
            'component_appid' => $this->componentAppId,
            'component_appsecret' => $this->componentAppSecret,
            'component_verify_ticket' => $componentVerifyTicket,
        ]);
    }

    /** @return array<string, mixed> */
    public function createPreAuthorizationCode(string $componentAccessToken): array
    {
        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_create_preauthcode', [
            'component_access_token' => $componentAccessToken,
        ], ['component_appid' => $this->componentAppId]);
    }

    public function buildAuthorizationUrl(string $preAuthorizationCode, string $redirectUri, int $authType = 3, ?string $businessAppId = null): string
    {
        $query = [
            'component_appid' => $this->componentAppId,
            'pre_auth_code' => $preAuthorizationCode,
            'redirect_uri' => $redirectUri,
            'auth_type' => $authType,
        ];
        if ($businessAppId !== null && $businessAppId !== '') {
            $query['biz_appid'] = $businessAppId;
        }

        return 'https://mp.weixin.qq.com/cgi-bin/componentloginpage?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }

    /** @return array<string, mixed> */
    public function queryAuthorization(string $componentAccessToken, string $authorizationCode): array
    {
        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_query_auth', [
            'component_access_token' => $componentAccessToken,
        ], [
            'component_appid' => $this->componentAppId,
            'authorization_code' => $authorizationCode,
        ]);
    }

    /** @return array<string, mixed> */
    public function getAuthorizerAccessToken(string $componentAccessToken, string $authorizerAppId, string $authorizerRefreshToken): array
    {
        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_authorizer_token', [
            'component_access_token' => $componentAccessToken,
        ], [
            'component_appid' => $this->componentAppId,
            'authorizer_appid' => $authorizerAppId,
            'authorizer_refresh_token' => $authorizerRefreshToken,
        ]);
    }

    /** @return array<string, mixed> */
    public function getAuthorizerInfo(string $componentAccessToken, string $authorizerAppId): array
    {
        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_get_authorizer_info', [
            'component_access_token' => $componentAccessToken,
        ], [
            'component_appid' => $this->componentAppId,
            'authorizer_appid' => $authorizerAppId,
        ]);
    }

    /** @return array<string, mixed> */
    public function getAuthorizerList(string $componentAccessToken, int $offset = 0, int $count = 500): array
    {
        if ($offset < 0 || $count < 1 || $count > 500) {
            throw new ValidationException('Authorizer list offset must be non-negative and count must be between 1 and 500.');
        }

        return $this->post('https://api.weixin.qq.com/cgi-bin/component/api_get_authorizer_list', [
            'component_access_token' => $componentAccessToken,
        ], [
            'component_appid' => $this->componentAppId,
            'offset' => $offset,
            'count' => $count,
        ]);
    }

    /** @param array<string, mixed> $query
     * @param array<string, mixed> $body
     * @return array<string, mixed>
     */
    private function post(string $url, array $query, array $body): array
    {
        $response = $this->transport->send('POST', $url, ['query' => $query, 'json' => $body]);
        $decoded = json_decode($response['body'], true);
        if (! is_array($decoded)) {
            throw new TransportException('The WeChat service provider endpoint returned an invalid JSON response.');
        }
        if ((int) ($decoded['errcode'] ?? 0) !== 0) {
            throw new ApiException(
                (string) ($decoded['errmsg'] ?? 'WeChat service provider request failed.'),
                $decoded['errcode'] ?? null,
                isset($decoded['rid']) ? (string) $decoded['rid'] : null,
                $decoded,
            );
        }

        return $decoded;
    }
}
