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
require dirname(__DIR__) . '/vendor/autoload.php';

use WechatStoreSdk\Client\WechatStoreClient;
use WechatStoreSdk\Exception\WechatStoreException;

$root = dirname(__DIR__);
$envPath = $root . '/.env';
$environment = is_file($envPath) ? parse_ini_file($envPath, false, INI_SCANNER_RAW) : false;
if (! is_array($environment)) {
    fwrite(STDERR, "Could not read .env. Copy .env.example to .env and configure credentials.\n");
    exit(1);
}

foreach ($environment as $name => $value) {
    if (is_string($value)) {
        putenv($name . '=' . $value);
    }
}

$apiName = getenv('WECHATSTORE_API_NAME') ?: '';
if ($apiName === '') {
    fwrite(STDERR, "Set WECHATSTORE_API_NAME in .env.\n");
    exit(1);
}

$paramsJson = getenv('WECHATSTORE_API_PARAMS_JSON') ?: '{}';
$params = json_decode($paramsJson, true);
if (! is_array($params)) {
    fwrite(STDERR, "WECHATSTORE_API_PARAMS_JSON must be a JSON object or array.\n");
    exit(1);
}

$timeout = (float) (getenv('WECHATSTORE_TIMEOUT') ?: 30);
$runtimeMode = getenv('WECHATSTORE_RUNTIME_MODE') ?: 'auto';
WechatStoreClient::setRuntimeMode($runtimeMode);

$client = new WechatStoreClient(
    appId: getenv('WECHATSTORE_APP_ID') ?: '',
    appSecret: getenv('WECHATSTORE_APP_SECRET') ?: '',
    options: [
        'accessToken' => getenv('WECHATSTORE_ACCESS_TOKEN') ?: '',
        'baseUrl' => getenv('WECHATSTORE_BASE_URL') ?: 'https://api.weixin.qq.com',
        'timeout' => $timeout,
    ],
);

try {
    $result = $client->api($apiName, $params);
    fwrite(STDOUT, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n");
} catch (WechatStoreException $exception) {
    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
