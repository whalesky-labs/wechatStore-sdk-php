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
$root = dirname(__DIR__);
$manifest = json_decode((string) file_get_contents($root . '/resources/api-manifest.json'), true, flags: JSON_THROW_ON_ERROR);
$apis = $manifest['apis'] ?? [];
$methods = [];
foreach ($apis as $api) {
    $name = (string) ($api['name'] ?? '');
    if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
        throw new RuntimeException(sprintf('Invalid generated PHP method name [%s].', $name));
    }
    if (isset($methods[strtolower($name)])) {
        throw new RuntimeException(sprintf('Duplicate generated PHP method name [%s].', $name));
    }
    $methods[strtolower($name)] = $name;
}

sort($methods, SORT_NATURAL | SORT_FLAG_CASE);
$output = <<<'PHP'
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

namespace WechatStoreSdk\Generated;

use WechatStoreSdk\Client\PendingRequest;

/** This trait is generated from resources/api-manifest.json. */
trait ApiClientMethods
{
PHP;

$output .= "\n";
foreach ($methods as $name) {
    $output .= sprintf("    public function %s(): PendingRequest\n    {\n        return \$this->createApiRequest('%s');\n    }\n\n", $name, $name);
}
$output .= "    abstract protected function createApiRequest(string \$apiName): PendingRequest;\n}\n";

$path = $root . '/src/Generated/ApiClientMethods.php';
if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0775, true) && ! is_dir(dirname($path))) {
    throw new RuntimeException(sprintf('Could not create generated API directory [%s].', dirname($path)));
}
if (file_put_contents($path, $output) === false) {
    throw new RuntimeException(sprintf('Could not write generated API methods to [%s].', $path));
}
fwrite(STDOUT, sprintf("Generated %d API methods in %s\n", count($methods), $path));
