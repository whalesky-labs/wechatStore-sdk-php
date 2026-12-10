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

namespace WechatStoreSdk\Api\HomepageBanner;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 提交精选展示位申请
 * Class Submitbannerapply.
 */
final class Submitbannerapply extends RpcRequest
{
    protected string $url = '/channels/ec/basics/homepage/banner/apply/submit';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
