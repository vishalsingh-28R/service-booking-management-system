<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/**
 * Small data-access layer. The intended deployment uses MySQL through PDO.
 * A JSON fallback is included only to make the project previewable on systems
 * where the PDO MySQL driver is not installed (for example, this QA container).
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static bool $jsonMode = false;
    private static bool $initialized = false;
    private static string $jsonFile;

    private const TABLES = [
        'users' => 'users',
        'categories' => 'service_categories',
        'providers' => 'service_providers',
        'bookings' => 'bookings',
    ];

    private const FIELDS = [
        'users' => ['name','email','phone','password','role','created_at'],
        'categories' => ['name','description','icon','created_at'],
        'providers' => ['name','email','phone','category_id','experience_years','service_area','bio','is_active','created_at'],
        'bookings' => ['user_id','provider_id','category_id','scheduled_date','scheduled_time','address','description','status','created_at'],
    ];

    public static function connect(): void
    {
        if (self::$initialized) return;
        self::$initialized = true;
        self::$jsonFile = APP_ROOT . '/storage/demo-data.json';
        $mode = strtolower((string)(getenv('APP_STORAGE') ?: 'auto'));

        if ($mode !== 'json' && extension_loaded('pdo_mysql')) {
            try {
                $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                self::$jsonMode = false;
                return;
            } catch (Throwable $exception) {
                if ($mode === 'mysql') {
                    self::$initialized = false;
                    throw new RuntimeException('MySQL connection failed. Import database.sql and check config/config.php.', 0, $exception);
                }
            }
        } elseif ($mode === 'mysql') {
            self::$initialized = false;
            throw new RuntimeException('PDO MySQL extension is not enabled. Enable pdo_mysql in XAMPP PHP configuration.');
        }

        self::$jsonMode = true;
        self::ensureJsonStore();
    }

    public static function storageMode(): string
    {
        self::connect();
        return self::$jsonMode ? 'JSON demo mode' : 'MySQL';
    }

    private static function ensureJsonStore(): void
    {
        $directory = dirname(self::$jsonFile);
        if (!is_dir($directory)) mkdir($directory, 0775, true);
        if (is_file(self::$jsonFile)) return;

        $now = date('Y-m-d H:i:s');
        $users = [
            ['id'=>1,'name'=>'Vishal Singh','email'=>'vishal@example.com','phone'=>'9876543210','password'=>password_hash('Vishal@123', PASSWORD_DEFAULT),'role'=>'customer','created_at'=>$now],
            ['id'=>2,'name'=>'ServiceHub Administrator','email'=>'admin@servicehub.local','phone'=>'9876500000','password'=>password_hash('Admin@123', PASSWORD_DEFAULT),'role'=>'admin','created_at'=>$now],
        ];
        $categories = [
            ['id'=>1,'name'=>'Plumbing','description'=>'Leak repairs, taps, pipes and bathroom fittings.','icon'=>'fa-faucet','created_at'=>$now],
            ['id'=>2,'name'=>'Electrical','description'=>'Switches, wiring, lights and electrical repairs.','icon'=>'fa-bolt','created_at'=>$now],
            ['id'=>3,'name'=>'AC Repair','description'=>'Air-conditioner servicing and cooling support.','icon'=>'fa-snowflake','created_at'=>$now],
            ['id'=>4,'name'=>'Carpentry','description'=>'Furniture repair, doors and woodwork.','icon'=>'fa-hammer','created_at'=>$now],
            ['id'=>5,'name'=>'Appliance Repair','description'=>'Washing machine, refrigerator and appliance support.','icon'=>'fa-toolbox','created_at'=>$now],
        ];
        $providers = [
            ['id'=>1,'name'=>'Aman Sharma','email'=>'aman.provider@example.com','phone'=>'9876501101','category_id'=>1,'experience_years'=>6,'service_area'=>'Gurdaspur City','bio'=>'Experienced plumber for household repairs and fittings.','is_active'=>1,'created_at'=>$now],
            ['id'=>2,'name'=>'Rohit Kumar','email'=>'rohit.provider@example.com','phone'=>'9876501102','category_id'=>2,'experience_years'=>5,'service_area'=>'Gurdaspur and nearby areas','bio'=>'Electrical maintenance and installation specialist.','is_active'=>1,'created_at'=>$now],
            ['id'=>3,'name'=>'Manpreet Singh','email'=>'manpreet.provider@example.com','phone'=>'9876501103','category_id'=>3,'experience_years'=>8,'service_area'=>'Gurdaspur City','bio'=>'AC servicing, installation and seasonal maintenance.','is_active'=>1,'created_at'=>$now],
            ['id'=>4,'name'=>'Sahil Verma','email'=>'sahil.provider@example.com','phone'=>'9876501104','category_id'=>4,'experience_years'=>4,'service_area'=>'Gurdaspur City','bio'=>'Furniture, door and cabinet repair work.','is_active'=>1,'created_at'=>$now],
            ['id'=>5,'name'=>'Karan Gill','email'=>'karan.provider@example.com','phone'=>'9876501105','category_id'=>5,'experience_years'=>7,'service_area'=>'Gurdaspur and nearby areas','bio'=>'Home appliance inspection and repair support.','is_active'=>1,'created_at'=>$now],
        ];
        $bookings = [
            ['id'=>1,'user_id'=>1,'provider_id'=>1,'category_id'=>1,'scheduled_date'=>date('Y-m-d', strtotime('+2 days')),'scheduled_time'=>'10:00','address'=>'Model Town, Gurdaspur, Punjab','description'=>'Kitchen sink tap is leaking.','status'=>'Confirmed','created_at'=>$now],
            ['id'=>2,'user_id'=>1,'provider_id'=>3,'category_id'=>3,'scheduled_date'=>date('Y-m-d', strtotime('+4 days')),'scheduled_time'=>'15:00','address'=>'Model Town, Gurdaspur, Punjab','description'=>'Routine split AC servicing.','status'=>'Pending','created_at'=>$now],
        ];
        $data = [
            'users'=>$users,'categories'=>$categories,'providers'=>$providers,'bookings'=>$bookings,
            'next_ids'=>['users'=>3,'categories'=>6,'providers'=>6,'bookings'=>3],
        ];
        file_put_contents(self::$jsonFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    private static function readJson(): array
    {
        $contents = @file_get_contents(self::$jsonFile);
        $data = is_string($contents) ? json_decode($contents, true) : null;
        return is_array($data) ? $data : ['users'=>[],'categories'=>[],'providers'=>[],'bookings'=>[],'next_ids'=>[]];
    }

    private static function writeJson(array $data): void
    {
        $temporary = self::$jsonFile . '.tmp';
        file_put_contents($temporary, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
        rename($temporary, self::$jsonFile);
    }

    private static function table(string $key): string
    {
        if (!isset(self::TABLES[$key])) throw new InvalidArgumentException('Unknown data table.');
        return self::TABLES[$key];
    }

    public static function all(string $key): array
    {
        self::connect();
        $table = self::table($key);
        if (self::$jsonMode) return array_values(self::readJson()[$key] ?? []);
        $statement = self::$pdo->query("SELECT * FROM `{$table}` ORDER BY id DESC");
        return $statement->fetchAll();
    }

    public static function find(string $key, int $id): ?array
    {
        self::connect();
        $table = self::table($key);
        if (self::$jsonMode) {
            foreach (self::readJson()[$key] ?? [] as $row) if ((int)$row['id'] === $id) return $row;
            return null;
        }
        $statement = self::$pdo->prepare("SELECT * FROM `{$table}` WHERE id = :id LIMIT 1");
        $statement->execute(['id'=>$id]);
        $row = $statement->fetch();
        return $row ?: null;
    }

    public static function insert(string $key, array $values): int
    {
        self::connect();
        $allowed = self::FIELDS[$key] ?? throw new InvalidArgumentException('Unknown data table.');
        $values = array_intersect_key($values, array_flip($allowed));
        if (self::$jsonMode) {
            $data = self::readJson();
            $id = (int)($data['next_ids'][$key] ?? 1);
            $values = ['id'=>$id] + $values;
            $data[$key][] = $values;
            $data['next_ids'][$key] = $id + 1;
            self::writeJson($data);
            return $id;
        }
        $columns = array_keys($values);
        $quoted = implode(',', array_map(static fn($field) => '`' . $field . '`', $columns));
        $placeholders = implode(',', array_map(static fn($field) => ':' . $field, $columns));
        $statement = self::$pdo->prepare("INSERT INTO `" . self::table($key) . "` ({$quoted}) VALUES ({$placeholders})");
        $statement->execute($values);
        return (int)self::$pdo->lastInsertId();
    }

    public static function update(string $key, int $id, array $changes): bool
    {
        self::connect();
        $allowed = self::FIELDS[$key] ?? throw new InvalidArgumentException('Unknown data table.');
        $changes = array_intersect_key($changes, array_flip($allowed));
        if (!$changes) return false;
        if (self::$jsonMode) {
            $data = self::readJson();
            foreach ($data[$key] ?? [] as $index => $row) {
                if ((int)$row['id'] === $id) {
                    $data[$key][$index] = array_merge($row, $changes);
                    self::writeJson($data);
                    return true;
                }
            }
            return false;
        }
        $sets = implode(',', array_map(static fn($field) => '`' . $field . '` = :' . $field, array_keys($changes)));
        $changes['id'] = $id;
        $statement = self::$pdo->prepare("UPDATE `" . self::table($key) . "` SET {$sets} WHERE id = :id");
        return $statement->execute($changes);
    }

    public static function delete(string $key, int $id): bool
    {
        self::connect();
        if (self::$jsonMode) {
            $data = self::readJson();
            $before = count($data[$key] ?? []);
            $data[$key] = array_values(array_filter($data[$key] ?? [], static fn($row) => (int)$row['id'] !== $id));
            if ($before !== count($data[$key])) self::writeJson($data);
            return $before !== count($data[$key]);
        }
        $statement = self::$pdo->prepare("DELETE FROM `" . self::table($key) . "` WHERE id = :id");
        return $statement->execute(['id'=>$id]);
    }
}
