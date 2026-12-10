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
$classes = [];
foreach ($apis as $api) {
    $name = (string) ($api['name'] ?? '');
    $operation = (string) ($api['operation'] ?? '');
    $category = (string) ($api['category'] ?? 'Other');
    if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name) || ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $operation) || ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $category)) {
        throw new RuntimeException(sprintf('Invalid generated API identifier [%s].', $name));
    }
    if (isset($methods[strtolower($name)])) {
        throw new RuntimeException(sprintf('Duplicate generated PHP method name [%s].', $name));
    }
    $methods[strtolower($name)] = ['name' => $name, 'category' => $category, 'operation' => $operation];
    $classes[] = $api;
}

uksort($methods, 'strnatcasecmp');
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
foreach ($methods as $method) {
    $class = sprintf('WechatStoreSdk\Api\%s\%s', $method['category'], $method['operation']);
    $output .= sprintf("    public function %s(): PendingRequest\n    {\n        return \$this->createApiRequest('%s', '%s');\n    }\n\n", $method['name'], $method['name'], $class);
}
$output .= "    abstract protected function createApiRequest(string \$apiName, string \$requestClass): PendingRequest;\n}\n";

$path = $root . '/src/Generated/ApiClientMethods.php';
if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0775, true) && ! is_dir(dirname($path))) {
    throw new RuntimeException(sprintf('Could not create generated API directory [%s].', dirname($path)));
}
if (file_put_contents($path, $output) === false) {
    throw new RuntimeException(sprintf('Could not write generated API methods to [%s].', $path));
}

foreach ($classes as $api) {
    $category = (string) $api['category'];
    $operation = (string) $api['operation'];
    $path = $root . '/src/Api/' . $category . '/' . $operation . '.php';
    if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0775, true) && ! is_dir(dirname($path))) {
        throw new RuntimeException(sprintf('Could not create generated API directory [%s].', dirname($path)));
    }
    $endpoint = (string) ($api['endpoint'] ?? '');
    $url = parse_url($endpoint, PHP_URL_PATH) ?: '/';
    $query = parse_url($endpoint, PHP_URL_QUERY);
    if (is_string($query) && $query !== '') {
        $url .= '?' . $query;
    }
    $method = strtoupper((string) ($api['method'] ?? 'POST'));
    $title = (string) ($api['title'] ?? '');
    $contentType = str_contains($url, '/upload') ? 'multipart/form-data' : 'application/json';
    $classOutput = "<?php\n\ndeclare(strict_types=1);\n/**\n * This file is part of WeChat Shop SDK for PHP.\n *\n * @link     https://github.com/whalesky-labs/wechatStore-sdk-php\n * @document https://developers.weixin.qq.com/doc/store/shop/dev_before/guide.html\n * @contact  westng\n * @license  MIT\n */\n\nnamespace WechatStoreSdk\\Api\\{$category};\n\nuse WechatStoreSdk\\Client\\RpcRequest;\n\n/**\n * Name {$title}\n * Class {$operation}.\n */\nfinal class {$operation} extends RpcRequest\n{\n    protected string \$url = '{$url}';\n\n    protected string \$method = '{$method}';\n\n    protected string \$content_type = '{$contentType}';\n}\n";
    if (file_put_contents($path, $classOutput) === false) {
        throw new RuntimeException(sprintf('Could not write API definition to [%s].', $path));
    }
}
fwrite(STDOUT, sprintf("Generated %d API methods and %d API definitions.\n", count($methods), count($classes)));
