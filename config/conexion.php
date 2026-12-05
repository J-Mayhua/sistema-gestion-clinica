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
        $e = $this->cargarEnv();
        $get = function ($k, $def = null) use ($e) {
            $v = getenv($k);
            return $v !== false && $v !== '' ? $v : ($e[$k] ?? $def);
        };

        $host = $get('DB_HOST', 'localhost');
        $port = $get('DB_PORT', '3306');
        $user = $get('DB_USER', 'root');
        $pass = $get('DB_PASSWORD', $get('DB_PASS', ''));
        $name = $get('DB_NAME', 'clinica');

        $opts = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        if ($get('DB_SSL', 'false') === 'true') {
            $ca = $get('DB_SSL_CA', __DIR__ . '/../ca.pem');
            $pem = $get('DB_CA');
            if ($pem) {
                $ca = sys_get_temp_dir() . '/aiven-ca.pem';
                if (!is_file($ca)) file_put_contents($ca, str_replace('\n', "\n", $pem));
            } elseif (!is_file($ca)) {
                $ca = __DIR__ . '/../' . $ca;
            }
            $optCa  = class_exists('Pdo\Mysql') ? \Pdo\Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
            $optVer = class_exists('Pdo\Mysql') ? \Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
            $opts[$optCa]  = $ca;
            $opts[$optVer] = false;
        }

        try {
            return new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, $opts);
        } catch (PDOException $ex) {
            error_log('Error de conexión: ' . $ex->getMessage());
            die('No se pudo conectar a la base de datos.');
        }
    }
}