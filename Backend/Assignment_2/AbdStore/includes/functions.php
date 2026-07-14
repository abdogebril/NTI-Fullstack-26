<?php

function getProducts()
{
    return [
        "Classic Leather Jacket" => [
            "price" => 620,
            "img"   => "images/1.jpg",
            "desc"  => "A timeless leather jacket crafted for everyday comfort and style."
        ],
        "Wireless Headphones" => [
            "price" => 780,
            "img"   => "images/2.jpg",
            "desc"  => "Premium wireless headphones with noise cancellation and deep bass."
        ],
        "Running Sneakers" => [
            "price" => 450,
            "img"   => "images/3.jpg",
            "desc"  => "Lightweight running sneakers designed for maximum comfort."
        ],
        "Smart Watch" => [
            "price" => 999,
            "img"   => "images/4.jpg",
            "desc"  => "Track your fitness and stay connected with this sleek smart watch."
        ],
        "Travel Backpack" => [
            "price" => 350,
            "img"   => "images/5.jpg",
            "desc"  => "Durable and stylish backpack, perfect for work, travel, or school."
        ],
        "Sunglasses" => [
            "price" => 220,
            "img"   => "images/6.jpg",
            "desc"  => "UV-protected sunglasses that combine fashion with function."
        ],
    ];
}

/**
 * Safely escapes a string before printing it in HTML.
 * Helps prevent XSS (Cross-Site Scripting) attacks.
 *
 * @param string $string
 * @return string
 */
function e($string)
{
    return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
}
