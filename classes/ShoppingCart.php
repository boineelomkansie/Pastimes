<?php

class ShoppingCart
{
    private $cart = [];

    // Add item to cart
    public function AddItem($productId, $name, $price, $quantity = 1)
    {
        if (isset($_SESSION['cart'][$productId]))
        {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        }
        else
        {
            $_SESSION['cart'][$productId] = [
                'id' => $productId,
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
    }

    // Remove item
    public function RemoveItem($productId)
    {
        if (isset($_SESSION['cart'][$productId]))
        {
            unset($_SESSION['cart'][$productId]);
        }
    }

    public function UpdateQuantity($productId, $quantity)
    {
        if (isset($_SESSION['cart'][$productId]))
        {
            $_SESSION['cart'][$productId]['quantity'] = $quantity;
        }
    }

    // Empty cart
    public function EmptyCart()
    {
        unset($_SESSION['cart']);
    }

    // Checkout
    public function Checkout()
    {
        if (!empty($_SESSION['cart']))
        {
            $_SESSION['checkout_complete'] = true;
            return true;
        }

        return false;
    }

    // Login function
    public function Login($username)
    {
        $_SESSION['logged_in_user'] = $username;
    }

    // Process Input
    public function ProcessInput($action)
    {
        return trim($action);
    }

    // Get cart items
    public function GetItems()
    {
        return $_SESSION['cart'] ?? [];
    }

    // Calculate total
    public function GetTotal()
    {
        $total = 0;

        if (!empty($_SESSION['cart']))
        {
            foreach ($_SESSION['cart'] as $item)
            {
                $total += $item['price'] * $item['quantity'];
            }
        }

        return $total;
    }
}
?>