<?php
class Conexion {
    private function cargarEnv(): array {
        $ruta = __DIR__ . '/../.env';
        $vars = [];
        if (!is_readable($ruta)) return $vars;
        foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
            $linea = trim($linea);
            if ($linea === '' || $linea[0] === '#' || strpos($linea, '=') === false) continue;
            [$k, $v] = explode('=', $linea, 2);
            $vars[trim($k)] = trim($v, " \t\"'");
        }
        return $vars;
    }

    public function conectar(): PDO {
        $e    = $this->cargarEnv();
        $host = $e['DB_HOST'] ?? 'localhost';
        $port = $e['DB_PORT'] ?? '3306';
        $user = $e['DB_USER'] ?? 'root';
        $pass = $e['DB_PASSWORD'] ?? ($e['DB_PASS'] ?? '');
        $name = $e['DB_NAME'] ?? 'clinica';

        $opts = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        if (($e['DB_SSL'] ?? 'false') === 'true') {
            $sslCaAttr = class_exists(\Pdo\Mysql::class)
                ? \Pdo\Mysql::ATTR_SSL_CA
                : PDO::MYSQL_ATTR_SSL_CA;
            $sslVerifyAttr = class_exists(\Pdo\Mysql::class)
                ? \Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT
                : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;

            $opts[$sslCaAttr] = $e['DB_SSL_CA'] ?? (__DIR__ . '/../ca.pem');
            $opts[$sslVerifyAttr] = false;
        }

        try {
            return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, $opts);
        } catch (PDOException $ex) {
            error_log('Error de conexión: ' . $ex->getMessage());
            die('No se pudo conectar a la base de datos.');
        }
    }
}