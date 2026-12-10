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

namespace WechatStoreSdk\Api\HomepageBackground;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 撤销主页背景图申请
 * Class Cancelbackgroundapply.
 */
final class Cancelbackgroundapply extends RpcRequest
{
    protected string $url = '/channels/ec/basics/homepage/background/apply/cancel';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
