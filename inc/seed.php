<?php
if (!defined('ABSPATH')) { exit; }

// One-time demo data seeder. Runs once, guarded by option.
add_action('init', function () {
    if (get_option('baolog_seeded_v1')) return;
    update_option('baolog_seeded_v1', 1);

    $cats = [];
    foreach (['京东', '淘宝', '红包', '优惠券', '白菜', '苏宁'] as $name) {
        $term = term_exists($name, 'category');
        $cats[$name] = $term ? (int) $term['term_id'] : (int) wp_insert_term($name, 'category')['term_id'];
    }

    $posts = [
        ['京东', '京东 PLUS 会员年卡限时特惠，低至 69 元', '京东 PLUS 会员年卡今日限时活动，原价 149 元，活动价 69 元，另赠 100 元全品类券包。活动截止今晚 24 点，需要的抓紧上车。'],
        ['淘宝', '淘宝百亿补贴：AirPods Pro 2 直降 500', '淘宝百亿补贴频道 AirPods Pro 2 到手价 1399 元，支持分期免息，官方旗舰店发货。'],
        ['红包', '支付宝天天领红包，最高 88 元', '支付宝搜索「天天领红包」即可参与，每日可领，实体店付款直接抵扣。'],
        ['优惠券', '美团外卖大额券汇总，满 30 减 15', '美团外卖今日大额神券，满 30 减 15、满 50 减 25，午餐晚餐都能用，记得先领券再下单。'],
        ['白菜', '拼多多百亿补贴：抽纸 24 包 9.9 元包邮', '拼多多百亿补贴抽纸 24 包到手 9.9 元，平均一包不到 5 毛，囤货党冲。'],
        ['苏宁', '苏宁易购家电补贴，空调低至 1499', '苏宁易购家电以旧换新补贴叠加国家补贴，1.5 匹一级能效空调到手 1499 元起。'],
        ['京东', '京东自营牛奶大促，24 盒 39.9 元', '京东自营纯牛奶 250ml*24 盒活动价 39.9 元，Plus 会员再享 95 折。'],
        ['淘宝', '天猫超市卡充 100 送 10，可叠加满减', '天猫超市购物卡充值活动，充 100 送 10，充 500 送 60，可与满减活动叠加使用。'],
    ];
    foreach ($posts as [$cat, $title, $content]) {
        if (get_page_by_title($title, OBJECT, 'post')) continue;
        wp_insert_post([
            'post_title' => $title,
            'post_content' => '<p>' . $content . '</p><p>线报时效性强，下单前请确认价格与库存。</p>',
            'post_status' => 'publish',
            'post_category' => [$cats[$cat]],
            'tags_input' => [$cat, '优惠'],
        ]);
    }

    $pages = [
        ['登录', 'pages/page-login.php'],
        ['注册', 'pages/page-signup.php'],
        ['投稿', 'pages/page-tougao.php'],
        ['抖音解析', 'pages/page-douyin.php'],
        ['蓝奏解析', 'pages/page-lanzou.php'],
        ['赞助我们', 'pages/page-support.php'],
    ];
    $page_ids = [];
    foreach ($pages as [$title, $template]) {
        $existing = get_page_by_title($title, OBJECT, 'page');
        if ($existing) { $page_ids[$title] = $existing->ID; continue; }
        $id = wp_insert_post(['post_title' => $title, 'post_type' => 'page', 'post_status' => 'publish']);
        update_post_meta($id, '_wp_page_template', $template);
        $page_ids[$title] = $id;
    }

    $menu = wp_get_nav_menu_object('主导航');
    if (!$menu) {
        $menu_id = wp_create_nav_menu('主导航');
        wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => '首页', 'menu-item-url' => home_url('/'), 'menu-item-status' => 'publish']);
        foreach ($cats as $name => $id) {
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => $name, 'menu-item-object' => 'category', 'menu-item-object-id' => $id, 'menu-item-type' => 'taxonomy', 'menu-item-status' => 'publish']);
        }
        foreach (['投稿', '抖音解析', '蓝奏解析', '登录', '注册'] as $title) {
            wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => $title, 'menu-item-object' => 'page', 'menu-item-object-id' => $page_ids[$title], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
        }
        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['menu_primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
});
