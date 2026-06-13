<?php
require_once __DIR__ . '/../../database/db.php';

// user session and helper functions used by pages across the site
function is_user_logged_in() {
    return !empty($_SESSION['user_id']);
}

function current_user() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'avatar' => $_SESSION['user_avatar'] ?? 'uploads/profiles/p.jpg'
    ];
}

function require_user() {
    if (!is_user_logged_in()) {
        flash_message('Please log in to continue.');
        redirect('login.php');
    }
}

function get_categories() {
    // loads categories once so the site can show them in dropdowns and menus
    return fetch_all(query('SELECT * FROM categories ORDER BY name'));
}

function get_category_icon($categoryName) {
    $iconMap = [
        'electronics' => 'fa-laptop',
        'fashion' => 'fa-shirt',
        'books' => 'fa-book',
        'textbooks' => 'fa-book',
        'course materials' => 'fa-graduation-cap',
        'furniture' => 'fa-chair',
        'sports' => 'fa-dumbbell',
        'home & garden' => 'fa-leaf',
        'kitchen' => 'fa-utensils',
        'music' => 'fa-music',
        'art supplies' => 'fa-palette',
        'toys' => 'fa-puzzle-piece',
        'tools' => 'fa-wrench',
        'gaming' => 'fa-gamepad',
        'phones' => 'fa-mobile',
        'cameras' => 'fa-camera',
        'accessories' => 'fa-tag',
        'other' => 'fa-box'
    ];
    
    $categoryLower = strtolower($categoryName);
    return $iconMap[$categoryLower] ?? 'fa-box';
}

function get_product_images($productId) {
    return fetch_all(query('SELECT * FROM product_images WHERE product_id = ' . (int)$productId));
}

function get_product_main_image($productId) {
    // chooses a main image for product cards and fallback to a default picture
    $image = fetch_one(query('SELECT image_path FROM product_images WHERE product_id = ' . (int)$productId . ' ORDER BY id ASC LIMIT 1'));
    return $image['image_path'] ?? 'uploads/products/bag1.jpg';
}

function get_flash() {
    return flash_message();
}
