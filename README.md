<p align="center">
  <a href="https://github.com/whalesky-labs">
    <img src="https://avatars.githubusercontent.com/u/277389313?s=200&v=4" width="128" height="128" alt="WhaleSky Labs">
  </a>
</p>

<h1 align="center">WeChat Shop SDK for PHP</h1>

<p align="center">微信小店开放平台 PHP SDK</p>

<p align="center">46 个文档分类 · 292 个 API · 43 个回调事件 · Guzzle 7</p>

<p align="center">
  <a href="composer.json"><img src="https://img.shields.io/badge/PHP-%3E%3D8.1-777BB4?logo=php&logoColor=white" alt="PHP >= 8.1"></a>
  <a href="composer.json"><img src="https://img.shields.io/badge/Composer-whalesky--labs%2Fwechatstore--sdk--php-885630?logo=composer&logoColor=white" alt="Composer package"></a>
</p>

`whalesky-labs/wechatstore-sdk-php` 是面向微信小店开放平台的 PHP SDK，提供官方 API 客户端方法、统一 HTTP 传输、Token 注入、服务商授权工具、资源上传及消息回调处理。

微信开放文档是接口名称、地址、参数、权限和业务行为的权威来源。本项目维护 PHP 调用层和从官方文档导入的接口清单。SDK 不会代替微信平台授予应用权限，也不会改变平台的业务校验规则。

当前 API 清单来自微信小店官方文档目录 `/doc/store/shop/API/`，包含 292 个 API 文档页和 46 个文档分类。消息推送清单包含官方回调说明目录中的 43 个事件文档页。完整接口定义位于 [`resources/api-manifest.json`](resources/api-manifest.json)，回调事件定义位于 [`resources/callback-manifest.json`](resources/callback-manifest.json)。

## 运行要求

- PHP 8.1 或更高版本
- JSON、OpenSSL、SimpleXML 扩展
- Composer 2
- 可访问微信开放平台 HTTPS 网关的 HTTP 运行环境

运行时依赖为 Guzzle 7。默认客户端适用于 PHP-FPM、普通 CLI 和长驻进程，可通过 `TransportInterface` 注入项目自己的 HTTP 实现。

### 运行环境自适配

- 默认 `auto`，自动识别 PHP-FPM、CLI 和 Swoole 协程环境。
- FPM 和 CLI 模式下，SDK 默认复用配置相同的 Guzzle Client。
- Swoole 模式下，SDK 默认跳过全局 Client 池，为每个 SDK 客户端创建独立的 Guzzle Client。
- 可通过 `WechatStoreSdk\Client\WechatStoreClient::setRuntimeMode('fpm|cli|swoole|auto')` 手动覆盖运行模式。
- 也可通过环境变量 `WECHATSTORE_RUNTIME_MODE` 设置运行模式，同时兼容 `OCEANENGINE_RUNTIME_MODE`。

手动设置运行模式的示例：

```php
use WechatStoreSdk\Client\WechatStoreClient;

WechatStoreClient::setRuntimeMode('swoole');
```

## 安装

目前 SDK 尚未发布至 Packagist。可在本地项目中配置 Composer path repository：

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "/path/to/wechatStore-sdk-php",
      "options": {
        "symlink": true
      }
    }
  ],
  "require": {
    "whalesky-labs/wechatstore-sdk-php": "dev-main"
  }
}
```

进入 SDK 仓库安装开发依赖并运行测试：

```bash
composer install
composer test
```

SDK 发布到 Packagist 后，项目可使用 `composer require whalesky-labs/wechatstore-sdk-php` 安装。

## 快速开始

接口方法使用官方文档中的英文接口名。客户端为每个接口提供快捷方法，调用返回 `PendingRequest`，通过 `setParams()` 设置业务参数并使用 `send()` 发送请求。

每个接口都有独立请求类，位于 `src/Api/` 下并继承 `WechatStoreSdk\Client\RpcRequest`。请求类声明接口路径、HTTP 方法和内容类型，客户端负责补全微信 API 域名并发送请求，使用者只需传入业务参数。

```php
<?php

declare(strict_types=1);

use WechatStoreSdk\Client\WechatStoreClient;
use WechatStoreSdk\Exception\WechatStoreException;

$client = new WechatStoreClient(
    appId: 'wx-app-id',
    appSecret: 'app-secret',
    options: ['accessToken' => 'shop-access-token'],
);

try {
    $order = $client->getorder()
        ->setParams(['order_id' => '3700000000000000001'])
        ->send();

    print_r($order);
} catch (WechatStoreException $exception) {
    echo $exception->getMessage();
}
```

也可以使用官方接口英文名直接调用：

```php
$order = $client->api('getorder', [
    'order_id' => '3700000000000000001',
]);
```

API 字段名称和嵌套结构遵循官方文档。每个 API 的参数及响应字段可以在接口清单中检索，平台的权限要求和业务必填条件仍以相应接口文档为准。

### 本地接口调试

复制 `.env.example` 为 `.env`，填写小店 AppID、AppSecret 和 access_token。设置 `WECHATSTORE_API_NAME` 为要调用的官方接口英文名，并将业务参数写入 `WECHATSTORE_API_PARAMS_JSON`。然后执行：

```bash
php examples/local-api-call.php
```

例如，查询订单时可以设置 `WECHATSTORE_API_NAME=Getorder`，并将 `WECHATSTORE_API_PARAMS_JSON` 设置为 `{"order_id":"3700000000000000001"}`。本地 `.env` 已加入 Git 忽略规则，不会被提交。

## 商家自研接入

商家自研模式使用小店 `access_token`。初始化客户端时设置默认 Token，SDK 会按接口定义将其放入请求查询参数。

```php
$client = new WechatStoreClient(
    appId: 'wx-shop-app-id',
    appSecret: $shopAppSecret,
    options: [
        'accessToken' => 'shop-access-token',
        'timeout' => 30,
    ],
);
```

SDK 封装了普通 Token 和稳定版 Token 接口。以下示例获取稳定版 Token：

```php
$token = $client->getStableAccessToken()
    ->setParams([
        'grant_type' => 'client_credential',
        'appid' => 'wx-shop-app-id',
        'secret' => 'shop-app-secret',
    ])
    ->send();
```

SDK 不会隐式缓存 Token。应用应按自身运行环境保存 Token，并在创建客户端时通过 `accessToken` 注入。

## 第三方服务商接入

`ServiceProviderClient` 提供组件 Token、预授权码、授权地址、授权结果查询、授权账号列表和商家授权 Token 获取能力。商家 Token 可用于后续微信小店 API 调用。

```php
<?php

use WechatStoreSdk\Auth\ServiceProviderClient;
use WechatStoreSdk\Client\WechatStoreClient;

$serviceProvider = new ServiceProviderClient(
    'component-app-id',
    'component-app-secret',
);

$componentToken = $serviceProvider->getComponentAccessToken($componentVerifyTicket);
$preAuthCode = $serviceProvider->createPreAuthorizationCode(
    $componentToken['component_access_token'],
);
$authorizationUrl = $serviceProvider->buildAuthorizationUrl(
    $preAuthCode['pre_auth_code'],
    'https://example.com/wechat/callback',
);

// 授权完成后，使用回调中的 authorization_code 查询授权信息。
$authorization = $serviceProvider->queryAuthorization(
    $componentToken['component_access_token'],
    $authorizationCode,
);
$authorizer = $authorization['authorization_info'];
$token = $serviceProvider->getAuthorizerAccessToken(
    $componentToken['component_access_token'],
    $authorizer['authorizer_appid'],
    $authorizer['authorizer_refresh_token'],
);

$shopClient = new WechatStoreClient(
    appId: $authorizer['authorizer_appid'],
    options: ['authorizerAccessToken' => $token['authorizer_access_token']],
);
```

`authorizer_refresh_token` 应由应用持久化，并用于后续刷新商家授权 Token。服务商的 `component_verify_ticket` 由微信回调推送，应用需完成回调接收、解密和持久化。

## 文件上传

文件上传接口使用 multipart 请求。`upload()` 会读取本地文件并作为接口的 `media` 参数提交。

```php
$image = $client->upload('img_upload', '/path/to/product-image.jpg');
```

需要上传图片 URL 或额外参数时，直接调用对应接口并传入官方字段：

```php
$image = $client->img_upload()
    ->setParams([
        'upload_type' => 1,
        'img_url' => 'https://example.com/product-image.jpg',
    ])
    ->send();
```

视频上传按官方流程分别调用初始化、分片上传、完成上传和获取临时 URL 接口。

## 消息回调

`MessageCrypto` 支持普通回调签名校验、加密消息签名校验、AES 解密和 XML 解析。解密后的事件可通过 `EventDispatcher` 按 `Event` 或 `InfoType` 分发。

```php
use WechatStoreSdk\Callback\EventDispatcher;
use WechatStoreSdk\Callback\MessageCrypto;

$crypto = new MessageCrypto($token, $encodingAesKey, $appId);
$envelope = $crypto->parseXml($requestBody);
$encryptedMessage = (string) ($envelope['Encrypt'] ?? '');

if (!$crypto->verify($_GET, $encryptedMessage)) {
    http_response_code(403);
    exit;
}

$event = $crypto->decrypt($encryptedMessage);
$dispatcher = new EventDispatcher();
$dispatcher->on('product_spu_update', static function (array $event): void {
    // 处理商品更新事件
});
$dispatcher->dispatch($event);
```

微信要求应用根据回调协议返回确认内容。业务系统应自行实现 HTTP 路由、事件幂等处理、确认响应和失败重试策略。

## 配置

客户端构造函数接受应用凭据、选项及可选的自定义传输实现。

```php
$client = new WechatStoreClient(
    appId: $appId,
    appSecret: $appSecret,
    options: [
        'accessToken' => $accessToken,
        'baseUrl' => 'https://api.weixin.qq.com',
        'connectTimeout' => 10,
        'timeout' => 30,
        'userAgent' => 'MyApplication/1.0',
    ],
);
```

| 配置项 | 类型 | 默认值 | 说明 |
| --- | --- | --- | --- |
| `accessToken` | `string` | 空字符串 | 商家自研模式的默认 Token |
| `authorizerAccessToken` | `string` | 空字符串 | 服务商模式的商家授权 Token |
| `baseUrl` | `string` | 使用官方接口域名 | 统一覆盖 API 网关域名 |
| `connectTimeout` | `float` | `10` | HTTP 连接超时，单位秒 |
| `timeout` | `float` | `30` | HTTP 请求总超时，单位秒 |
| `userAgent` | `string` | `WechatStoreSdk-PHP/1.0` | HTTP User-Agent |

如需自定义 HTTP 行为，可实现 `WechatStoreSdk\Transport\TransportInterface` 并作为构造函数参数传入。服务商 Token 接口也支持注入同一传输接口。

## 异常处理

```php
use WechatStoreSdk\Exception\ApiException;
use WechatStoreSdk\Exception\TransportException;
use WechatStoreSdk\Exception\ValidationException;

try {
    $response = $client->getorder()
        ->setParams(['order_id' => '3700000000000000001'])
        ->send();
} catch (ApiException $exception) {
    $apiCode = $exception->apiCode();
    $requestId = $exception->requestId();
    $responseData = $exception->response();
} catch (TransportException | ValidationException $exception) {
    $message = $exception->getMessage();
}
```

| 异常 | 含义 |
| --- | --- |
| `ApiException` | 微信 API 返回错误码或 HTTP 错误 |
| `TransportException` | HTTP 连接、超时或传输失败 |
| `ValidationException` | 未知 API、清单异常或参数配置问题 |
| `WechatStoreException` | SDK 异常基类 |

## API 清单维护

接口定义由 `resources/api-manifest.json` 驱动。文档导入脚本读取官方接口导航及 Markdown 接口页面，提取接口英文名、地址、HTTP 方法、权限集、参数和响应结构。客户端方法由同一清单生成。

```bash
composer docs:import
```

单独重新生成客户端方法：

```bash
composer generate:api-client
```

当前导入清单包括 292 个 API 文档页。接口文档、权限集和请求字段会随微信开放平台更新，重新导入后请检查清单变更并运行测试。

## 项目结构

```text
src/
├── Auth/              # 微信服务商授权接口
├── Callback/          # 回调验签、解密、事件分发
├── Client/            # 客户端与待发送请求
├── Exception/         # SDK 异常类型
├── Generated/         # 根据接口清单生成的 292 个客户端方法
└── Transport/         # HTTP 传输抽象与 Guzzle 实现
resources/
├── api-manifest.json       # 官方 API 接口定义
└── callback-manifest.json  # 官方回调事件定义
scripts/
├── import-api-docs.py              # 导入官方 API 和事件文档
└── generate-api-client-methods.php # 生成客户端快捷方法
tests/
└── Unit/                         # 离线单元测试
```

## 测试

默认测试使用模拟 HTTP 传输，不需要真实微信凭据，也不会调用微信网关。

```bash
composer install
composer test
```

验证 Composer 元数据和 PHP 语法：

```bash
composer validate --no-check-publish
find src tests scripts -name '*.php' -print0 | xargs -0 -n1 php -l
composer cs-check
```

代码风格沿用 oceanengine SDK 的 PHP CS Fixer 规则，并在当前仓库配置了项目头注释及本地文件查找范围。检查或修复代码风格：

```bash
composer cs-check
composer cs-fix
```

## 协议与项目声明

Composer 元数据当前声明 MIT License。SDK 是社区维护项目，不代表微信官方背书、认证或支持。微信及相关标识归其权利人所有。
