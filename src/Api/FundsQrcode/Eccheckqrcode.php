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

namespace WechatStoreSdk\Api\FundsQrcode;

use WechatStoreSdk\Client\RpcRequest;

/** 查询扫码状态。 */
final class Eccheckqrcode extends RpcRequest
{
    protected string $url = '/shop/funds/qrcode/check';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
