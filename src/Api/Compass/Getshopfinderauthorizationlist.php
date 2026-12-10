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

namespace WechatStoreSdk\Api\Compass;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取授权视频号列表
 * Class Getshopfinderauthorizationlist.
 */
final class Getshopfinderauthorizationlist extends RpcRequest
{
    protected string $url = '/channels/ec/compass/shop/finder/authorization/list/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
