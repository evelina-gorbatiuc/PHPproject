<?php
require_once __DIR__ . '/../predis-2.2.2/autoload.php';

/**
 * Возвращает единственное подключение к Redis (Singleton).
 *
 * @return Predis\Client
 */
function getRedis(): Predis\Client {
    static $redis = null;
    if ($redis === null) {
        $redis = new Predis\Client([
            'scheme' => 'tcp',
            'host'   => '127.0.0.1',
            'port'   => 6379,
        ]);
    }
    return $redis;
}