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

namespace WechatStoreSdk\Api\ApimgntResource;

use WechatStoreSdk\Client\RpcRequest;

/**
 * Name 上传图片V2
 * Class ImgUploadv2.
 */
final class ImgUploadv2 extends RpcRequest
{
    protected string $url = '/shop/ec/basics/img/uploadv2';

    protected string $method = 'POST';

    protected string $content_type = 'multipart/form-data';
}
