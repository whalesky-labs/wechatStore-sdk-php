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

/**
 * Name 获取二维码
 * Class Ecgetqrcode.
 */
final class Ecgetqrcode extends RpcRequest
{
    protected string $url = '/shop/funds/qrcode/get';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
