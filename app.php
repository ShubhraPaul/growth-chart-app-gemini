# growth-chart-app-gemini
gemini coded Growth Cahrt app based on SMART on FHIR
<?php
// api.php
session_start();
header('Content-Type: application/json; charset=utf-8');

$configFile = __DIR__ . '/config.json';

// Default Config
$defaultConfig = [
    'db_host' => 'localhost',
    'db_name' => 'growth_chart_db',
    'db_user' => 'root',
    'db_pass' => '',
    'footer_left' => '© ২০২৬ শিশু গ্রোথ মনিটরিং সিস্টেম',
    'footer_center' => 'WHO & CDC স্ট্যান্ডার্ড রেফারেন্স ভিত্তিক',
    'footer_right' => 'কারিগরি সহায়তায়: পেডিয়াট্রিক্স বিভাগ'
];

if (!file_exists($configFile)) {
    file_put_contents($configFile, json_encode($defaultConfig, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$config = json_decode(file_get_contents($configFile), true);
$action = $_REQUEST['action'] ?? '';

// Helper: Connect to MySQL
function getDB($cfg) {
    try {
        $dsn = "mysql:host={$cfg['db_host']};dbname={$cfg['db_name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        return null;
    }
}

// Initialize Tables if Connected
function initTables($pdo) {
    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            role ENUM('admin','doctor','parent') NOT NULL,
            username VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(150),
            designation VARCHAR(200),
            phone VARCHAR(50),
            gender ENUM('male','female') DEFAULT 'male',
            height_cm DECIMAL(5,2) NULL,
            spouse_name VARCHAR(150),
            spouse_height_cm DECIMAL(5,2) NULL,
            footer_html TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE IF NOT EXISTS children (
            id INT AUTO_INCREMENT PRIMARY KEY,
            patient_code VARCHAR(50) NULL,
            parent_id INT NULL,
            name VARCHAR(150) NOT NULL,
            gender ENUM('male','female') NOT NULL,
            dob DATE NOT NULL,
            father_name VARCHAR(150),
            father_height_cm DECIMAL(5,2) NULL,
            mother_name VARCHAR(150),
            mother_height_cm DECIMAL(5,2) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

        "CREATE TABLE IF NOT EXISTS measurements (
            id INT AUTO_INCREMENT PRIMARY KEY,
            child_id INT NOT NULL,
            record_date DATE NOT NULL,
            weight_kg DECIMAL(5,2) NOT NULL,
            height_cm DECIMAL(5,2) NOT NULL,
            head_c_cm DECIMAL(5,2) NULL,
            bmi DECIMAL(5,2) NOT NULL,
            FOREIGN KEY (child_id) REFERENCES children(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    ];
    foreach ($queries as $q) {
        $pdo->exec($q);
    }
}

// 1. Get Public Config & Session
if ($action === 'init') {
    $pdo = getDB($config);
    if ($pdo) initTables($pdo);
    echo json_encode([
        'status' => 'success',
        'db_connected' => $pdo !== null,
        'footer' => [
            'left' => $config['footer_left'],
            'center' => $config['footer_center'],
            'right' => $config['footer_right']
        ],
        'user' => $_SESSION['user'] ?? null
    ]);
    exit;
}

// 2. Login (Admin / Doctor / Parent)
if ($action === 'login') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user = $data['username'] ?? '';
    $pass = $data['password'] ?? '';

    // Hardcoded Admin Check as requested
    if ($user === 'admin' && $pass === 'Admin@26') {
        $_SESSION['user'] = ['id' => 0, 'role' => 'admin', 'username' => 'admin', 'full_name' => 'সুপার অ্যাডমিন'];
        echo json_encode(['status' => 'success', 'user' => $_SESSION['user']]);
        exit;
    }

    $pdo = getDB($config);
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $row = $stmt->fetch();
        if ($row && password_verify($pass, $row['password'])) {
            unset($row['password']);
            $_SESSION['user'] = $row;
            echo json_encode(['status' => 'success', 'user' => $row]);
            exit;
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'ভুল ইউজার আইডি অথবা পাসওয়ার্ড!']);
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['status' => 'success']);
    exit;
}

// 3. Admin: Save DB Config & Footer
if ($action === 'save_admin_settings') {
    if (($_SESSION['user']['role'] ?? '') !== 'admin') {
        echo json_encode(['status' => 'error', 'message' => 'অনুমতি নেই']); exit;
    }
    $data = json_decode(file_get_contents('php://input'), true);
    $config['db_host'] = $data['db_host'] ?? $config['db_host'];
    $config['db_name'] = $data['db_name'] ?? $config['db_name'];
    $config['db_user'] = $data['db_user'] ?? $config['db_user'];
    $config['db_pass'] = $data['db_pass'] ?? $config['db_pass'];
    $config['footer_left'] = $data['footer_left'] ?? $config['footer_left'];
    $config['footer_center'] = $data['footer_center'] ?? $config['footer_center'];
    $config['footer_right'] = $data['footer_right'] ?? $config['footer_right'];

    file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Create DB if not exists
    try {
        $pdoRoot = new PDO("mysql:host={$config['db_host']};charset=utf8mb4", $config['db_user'], $config['db_pass']);
        $pdoRoot->exec("CREATE DATABASE IF NOT EXISTS `{$config['db_name']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = getDB($config);
        if ($pdo) initTables($pdo);
        echo json_encode(['status' => 'success', 'message' => 'ডাটাবেজ সংযোগ ও সেটিংস সফলভাবে সংরক্ষিত হয়েছে!']);
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'MySQL সংযোগ ব্যর্থ: ' . $e->getMessage()]);
    }
    exit;
}

// 4. Admin: Export Database (SQL/JSON)
if ($action === 'export_db') {
    if (($_SESSION['user']['role'] ?? '') !== 'admin') exit;
    $pdo = getDB($config);
    if (!$pdo) exit;
    $dump = [
        'users' => $pdo->query("SELECT * FROM users")->fetchAll(),
        'children' => $pdo->query("SELECT * FROM children")->fetchAll(),
        'measurements' => $pdo->query("SELECT * FROM measurements")->fetchAll()
    ];
    header('Content-Disposition: attachment; filename="growth_chart_backup_' . date('Y-m-d') . '.json"');
    echo json_encode($dump, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// 5. Admin: Import Database
if ($action === 'import_db') {
    if (($_SESSION['user']['role'] ?? '') !== 'admin') exit;
    $pdo = getDB($config);
    $json = json_decode(file_get_contents($_FILES['backup_file']['tmp_name']), true);
    if ($pdo && $json) {
        $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
        $pdo->exec("TRUNCATE TABLE measurements");
        $pdo->exec("TRUNCATE TABLE children");
        $pdo->exec("TRUNCATE TABLE users");

        foreach ($json['users'] ?? [] as $u) {
            $stmt = $pdo->prepare("INSERT INTO users (id, role, username, password, full_name, designation, phone, gender, height_cm, spouse_name, spouse_height_cm, footer_html) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute(array_values($u));
        }
        foreach ($json['children'] ?? [] as $c) {
            $stmt = $pdo->prepare("INSERT INTO children (id, patient_code, parent_id, name, gender, dob, father_name, father_height_cm, mother_name, mother_height_cm, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute(array_values($c));
        }
        foreach ($json['measurements'] ?? [] as $m) {
            $stmt = $pdo->prepare("INSERT INTO measurements (id, child_id, record_date, weight_kg, height_cm, head_c_cm, bmi) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute(array_values($m));
        }
        $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
        echo json_encode(['status' => 'success', 'message' => 'ডাটাবেজ সফলভাবে ইমপোর্ট হয়েছে!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ফাইল সঠিক নয় বা ডাটাবেজ সংযুক্ত নেই।']);
    }
    exit;
}

// 6. Save Child & Initial Measurement
if ($action === 'save_child') {
    $pdo = getDB($config);
    $d = json_decode(file_get_contents('php://input'), true);
    $parentId = ($_SESSION['user']['role'] ?? '') === 'parent' ? $_SESSION['user']['id'] : null;

    if ($pdo) {
        $stmt = $pdo->prepare("INSERT INTO children (patient_code, parent_id, name, gender, dob, father_name, father_height_cm, mother_name, mother_height_cm) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([
            $d['patient_code'] ?: 'PT-' . rand(1000, 9999),
            $parentId,
            $d['name'],
            $d['gender'],
            $d['dob'],
            $d['father_name'] ?? '',
            $d['father_height_cm'] ?: null,
            $d['mother_name'] ?? '',
            $d['mother_height_cm'] ?: null
        ]);
        $childId = $pdo->lastInsertId();

        if (!empty($d['weight_kg']) && !empty($d['height_cm'])) {
            $h_m = $d['height_cm'] / 100;
            $bmi = round($d['weight_kg'] / ($h_m * $h_m), 1);
            $stmtM = $pdo->prepare("INSERT INTO measurements (child_id, record_date, weight_kg, height_cm, head_c_cm, bmi) VALUES (?,?,?,?,?,?)");
            $stmtM->execute([$childId, $d['record_date'] ?? date('Y-m-d'), $d['weight_kg'], $d['height_cm'], $d['head_c_cm'] ?: null, $bmi]);
        }
        echo json_encode(['status' => 'success', 'child_id' => $childId]);
    } else {
        echo json_encode(['status' => 'offline_mode']);
    }
    exit;
}

// 7. Add New Anthropometry Measurement
if ($action === 'add_measurement') {
    $pdo = getDB($config);
    $d = json_decode(file_get_contents('php://input'), true);
    $h_m = $d['height_cm'] / 100;
    $bmi = round($d['weight_kg'] / ($h_m * $h_m), 1);

    if ($pdo) {
        $stmt = $pdo->prepare("INSERT INTO measurements (child_id, record_date, weight_kg, height_cm, head_c_cm, bmi) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$d['child_id'], $d['record_date'], $d['weight_kg'], $d['height_cm'], $d['head_c_cm'] ?: null, $bmi]);
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'offline_mode']);
    }
    exit;
}

// 8. Fetch All Children & Measurements
if ($action === 'get_children') {
    $pdo = getDB($config);
    if (!$pdo) {
        echo json_encode(['status' => 'offline_mode', 'children' => []]);
        exit;
    }
    $role = $_SESSION['user']['role'] ?? 'guest';
    if ($role === 'parent') {
        $stmt = $pdo->prepare("SELECT * FROM children WHERE parent_id = ? ORDER BY id DESC");
        $stmt->execute([$_SESSION['user']['id']]);
    } else {
        $stmt = $pdo->query("SELECT * FROM children ORDER BY id DESC");
    }
    $children = $stmt->fetchAll();
    foreach ($children as &$c) {
        $stmtM = $pdo->prepare("SELECT * FROM measurements WHERE child_id = ? ORDER BY record_date ASC");
        $stmtM->execute([$c['id']]);
        $c['measurements'] = $stmtM->fetchAll();
    }
    echo json_encode(['status' => 'success', 'children' => $children]);
    exit;
}

// 9. Register / Update Doctor or Parent
if ($action === 'save_user') {
    $pdo = getDB($config);
    $d = json_decode(file_get_contents('php://input'), true);
    if (!$pdo) { echo json_encode(['status' => 'error', 'message' => 'MySQL সংযুক্ত নেই']); exit; }

    if (!empty($d['id'])) {
        $stmt = $pdo->prepare("UPDATE users SET full_name=?, designation=?, phone=?, gender=?, height_cm=?, spouse_name=?, spouse_height_cm=?, footer_html=? WHERE id=?");
        $stmt->execute([$d['full_name'], $d['designation']??'', $d['phone']??'', $d['gender']??'male', $d['height_cm']?:null, $d['spouse_name']??'', $d['spouse_height_cm']?:null, $d['footer_html']??'', $d['id']]);
    } else {
        $hash = password_hash($d['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (role, username, password, full_name, designation, phone, gender, height_cm, spouse_name, spouse_height_cm, footer_html) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$d['role'], $d['username'], $hash, $d['full_name'], $d['designation']??'', $d['phone']??'', $d['gender']??'male', $d['height_cm']?:null, $d['spouse_name']??'', $d['spouse_height_cm']?:null, $d['footer_html']??'']);
    }
    echo json_encode(['status' => 'success']);
    exit;
}
?>
