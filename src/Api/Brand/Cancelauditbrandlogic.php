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
 * Name 撤回品牌资质审核
 * Class Cancelauditbrandlogic.
 */
final class Cancelauditbrandlogic extends RpcRequest
{
    protected string $url = '/shop/ec/brand/audit/cancel';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
