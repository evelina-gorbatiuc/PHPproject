<?php
/**
 * Возвращает единственное подключение к базе данных Oracle (Singleton).
 *
 * @return resource Ресурс подключения OCI8
 */
function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = oci_connect('shop_user', 'shop123', 'localhost/ORCLPDB', 'UTF8');
        if (!$conn) {
            $e = oci_error();
            die('Ошибка подключения к базе данных: ' . $e['message']);
        }
    }
    return $conn;
}