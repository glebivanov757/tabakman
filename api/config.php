<?php
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

define('DATA_FILE', __DIR__ . '/data.json');

if (!file_exists(DATA_FILE)) {
    $initData = array(
        'categories' => array(
            array('id' => 1, 'name' => 'Одноразовые электронные сигареты', 'icon' => 'fa-bolt', 'sort_order' => 0, 'active' => 1),
            array('id' => 2, 'name' => 'Вейпы и электронные сигареты', 'icon' => 'fa-wind', 'sort_order' => 1, 'active' => 1),
            array('id' => 3, 'name' => 'GLO и нагреватели', 'icon' => 'fa-fire', 'sort_order' => 2, 'active' => 1),
            array('id' => 4, 'name' => 'IQOS и стики', 'icon' => 'fa-temperature-high', 'sort_order' => 3, 'active' => 1),
            array('id' => 5, 'name' => 'Картриджи и испарители', 'icon' => 'fa-fill-drip', 'sort_order' => 4, 'active' => 1),
            array('id' => 6, 'name' => 'Жидкости для вейпа', 'icon' => 'fa-flask', 'sort_order' => 5, 'active' => 1),
            array('id' => 7, 'name' => 'Никотиновые пластинки', 'icon' => 'fa-layer-group', 'sort_order' => 6, 'active' => 1),
            array('id' => 8, 'name' => 'Кальяны', 'icon' => 'fa-wind', 'sort_order' => 7, 'active' => 1),
            array('id' => 9, 'name' => 'Кальянные смеси', 'icon' => 'fa-leaf', 'sort_order' => 8, 'active' => 1),
            array('id' => 10, 'name' => 'Уголь для кальяна', 'icon' => 'fa-fire-alt', 'sort_order' => 9, 'active' => 1),
            array('id' => 11, 'name' => 'Аксессуары для кальяна', 'icon' => 'fa-tools', 'sort_order' => 10, 'active' => 1),
            array('id' => 12, 'name' => 'Сигаретный табак', 'icon' => 'fa-smoking', 'sort_order' => 11, 'active' => 1),
            array('id' => 13, 'name' => 'Трубочный табак', 'icon' => 'fa-smoking', 'sort_order' => 12, 'active' => 1),
            array('id' => 14, 'name' => 'Жевательный табак', 'icon' => 'fa-chew', 'sort_order' => 13, 'active' => 1),
            array('id' => 15, 'name' => 'Нюхательный табак', 'icon' => 'fa-hand-sparkles', 'sort_order' => 14, 'active' => 1),
            array('id' => 16, 'name' => 'Аксессуары для самокруток', 'icon' => 'fa-hand-sparkles', 'sort_order' => 15, 'active' => 1),
            array('id' => 17, 'name' => 'Сигары и сигариллы', 'icon' => 'fa-cigar', 'sort_order' => 16, 'active' => 1),
            array('id' => 18, 'name' => 'Сигареты', 'icon' => 'fa-smoking', 'sort_order' => 17, 'active' => 1),
            array('id' => 19, 'name' => 'Папиросы', 'icon' => 'fa-scroll', 'sort_order' => 18, 'active' => 1),
            array('id' => 20, 'name' => 'Зажигалки и аксессуары', 'icon' => 'fa-fire', 'sort_order' => 19, 'active' => 1),
            array('id' => 21, 'name' => 'Импортные напитки', 'icon' => 'fa-wine-bottle', 'sort_order' => 20, 'active' => 1),
            array('id' => 22, 'name' => 'Курительные трубки', 'icon' => 'fa-smoking', 'sort_order' => 21, 'active' => 1)
        ),
        'products' => array(),
        'experts' => array(
            array('id' => 1, 'name' => 'Михаил', 'role' => 'Сигарный сомелье', 'description' => '15 лет опыта, сертифицированный эксперт', 'icon' => 'fa-user-tie', 'active' => 1),
            array('id' => 2, 'name' => 'Артур', 'role' => 'Кальянный мастер', 'description' => 'Чемпион России по кальянному искусству', 'icon' => 'fa-user', 'active' => 1),
            array('id' => 3, 'name' => 'Елена', 'role' => 'Табачный блендер', 'description' => 'Создаёт уникальные купажи для гурманов', 'icon' => 'fa-user-tie', 'active' => 1),
            array('id' => 4, 'name' => 'Кристина', 'role' => 'Администратор', 'description' => 'Организует идеальное обслуживание', 'icon' => 'fa-user', 'active' => 1)
        ),
        'settings' => array(
            'phone' => '8 903 880 25 63',
            'telegram' => 'kaifueet',
            'address' => 'Москва, Новоясеневский проспект 1к1',
            'work_hours' => 'Круглосуточно',
            'hero_title_line1' => 'Табачный бутик',
            'hero_title_line2' => 'с 2021 года',
            'hero_desc' => 'Для нас дегустация табака — это философия вкуса и стиля. Элитные сигары, кальяны и аксессуары в Москве.',
            'order_badge' => 'Самовывоз круглосуточно',
            'order_subtitle' => 'Заполните форму, и мы подготовим ваш заказ к самовывозу',
            'admin_password' => getenv('ADMIN_PASSWORD_HASH') ?: ''
        )
    );
    file_put_contents(DATA_FILE, json_encode($initData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function getData() {
    $content = file_get_contents(DATA_FILE);
    return json_decode($content, true);
}

function saveData($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function errorResponse($msg, $code = 400) {
    jsonResponse(array('error' => $msg), $code);
}
?>