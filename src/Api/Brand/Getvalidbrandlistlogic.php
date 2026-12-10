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

namespace WechatStoreSdk\Api\Brand;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 获取生效中的品牌资质列表
 * Class Getvalidbrandlistlogic.
 */
final class Getvalidbrandlistlogic extends RpcRequest
{
    protected string $url = '/channels/ec/brand/valid/list/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
