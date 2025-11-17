<?php
require_once 'session.php';

// Iniciar el carrito en la sesión si no existe
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/**
 * Obtiene el contenido del carrito desde la sesión.
 * @return array
 */
function get_cart_contents() {
    return $_SESSION['cart'];
}

/**
 * Agrega un producto al carrito.
 * @param string $productId
 * @param string $name
 * @param float $price
 * @param string $image
 * @param int $quantity
 */
function add_to_cart($productId, $name, $price, $image, $quantity = 1) {
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = [
            'id' => $productId,
            'name' => $name,
            'price' => (float)$price,
            'image' => $image,
            'quantity' => $quantity
        ];
    }
}

/**
 * Actualiza la cantidad de un producto en el carrito.
 * @param string $productId
 * @param int $quantity
 */
function update_cart_item($productId, $quantity) {
    if (isset($_SESSION['cart'][$productId])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
        } else {
            remove_from_cart($productId);
        }
    }
}

/**
 * Elimina un producto del carrito.
 * @param string $productId
 */
function remove_from_cart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

/**
 * Limpia todo el carrito.
 */
function clear_cart() {
    $_SESSION['cart'] = [];
}

/**
 * Devuelve el contenido del carrito como JSON.
 */
function get_cart_json() {
    header('Content-Type: application/json');
    echo json_encode(array_values(get_cart_contents()));
    exit;
}

/**
 * Maneja las peticiones AJAX para el carrito.
 */
function handle_cart_request() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        $action = $data['action'] ?? '';

        switch ($action) {
            case 'add':
                $productId = $data['product_id'] ?? 'product_' . uniqid();
                add_to_cart($productId, $data['name'], $data['price'], $data['image']);
                break;
            case 'update':
                update_cart_item($data['product_id'], $data['quantity']);
                break;
            case 'remove':
                remove_from_cart($data['product_id']);
                break;
            case 'clear':
                clear_cart();
                break;
        }
    }
    
    get_cart_json();
}

// Si este archivo es llamado directamente, se asume que es una petición API.
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    handle_cart_request();
}
