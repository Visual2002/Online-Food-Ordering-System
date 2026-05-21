<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;



class CartController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }



    public function addToCart()
    {
        // Retrieve the data sent via AJAX request
        $data = json_decode(file_get_contents('php://input'), true);

        // Extract the listing ID and quantity from the data
        $listingId = $data['listingId'];
        $quantity = 1;

        // Get the current user's ID from the session
        $userId = Session::get('user')['id'];

        // Check if the item already exists in the cart for the user
        $existingQuery = "SELECT * FROM cart WHERE user_id = '$userId' AND listing_id = '$listingId' AND ordered = '0'";
        $existingStmt = $this->db->query($existingQuery);
        $existingItem = $existingStmt->fetch();

        if ($existingItem) {
            // If the item already exists, update the quantity
            $newQuantity = (int)$existingItem->quantity + $quantity;
            $updateQuery = "UPDATE cart SET quantity = '$newQuantity' WHERE user_id = '$userId' AND listing_id = '$listingId' AND ordered = '0'";
            $stmt = $this->db->query($updateQuery);
        } else {
            // If the item does not exist, insert a new record
            $insertQuery = "INSERT INTO cart (user_id, listing_id, quantity) VALUES ('$userId', '$listingId', '$quantity')";
            $stmt = $this->db->query($insertQuery);
        }

        // Return a JSON response indicating whether the item was added successfully
        echo json_encode(['success' => $stmt]);
    }
    //testing update cart

    public function updateCart()
    {
        // Receive JSON data from POST request
        $jsonData = file_get_contents('php://input');
        $formData = json_decode($jsonData, true); // Decode JSON into PHP array

        // Check if the JSON data was successfully decoded
        if ($formData !== null) {
            // Iterate over each item in the decoded JSON array
            foreach ($formData as $item) {
                // Extract listing ID and quantity from each item
                $listingId = $item['listingId'];
                $quantity = $item['quantity'];
                $userId = Session::get('user')['id'];

                // Update the cart table with the new quantities

                $updateQuery = "UPDATE cart SET quantity = $quantity WHERE user_id = '$userId' AND listing_id = '$listingId' AND ordered = '0'";
                $stmt = $this->db->query($updateQuery);



                // Print or log the listing ID and quantity
                error_log("Listing ID: $listingId, Quantity: $quantity");
            }

            // Respond with success status
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
        } else {
            // JSON data could not be decoded
            error_log("Error: Unable to decode JSON data");
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Unable to decode JSON data']);
        }
    }


    public function getCartItems($userId)
    {
        // Retrieve cart items for a specific user and group by listing_id
        $query = "SELECT c.id, c.listing_id, c.quantity AS total_quantity, l.title, l.description, l.price, l.image_data, (c.quantity * l.price) AS total_price
       FROM cart c
       INNER JOIN listings l ON c.listing_id = l.id
       WHERE c.user_id = '$userId' AND c.ordered = '0'";



        $stmt = $this->db->query($query); // Execute the query directly

        // Fetch all cart items
        $cartItems = $stmt->fetchAll();

        return $cartItems;
    }



    public function removeFromCart()
    {
        $jsonData = json_decode(file_get_contents('php://input'), true);
        $listingId = $jsonData['listingId'];
        $userId = Session::get('user')['id'];
        // Prepare the SQL statement using a prepared statement to prevent SQL injection
        $query = "DELETE FROM cart WHERE user_id = '$userId' AND listing_id = '$listingId' AND ordered = '0'";

        // Execute the query using the database instance
        $stmt = $this->db->query($query);

        // Check if the deletion was successful
        if ($stmt->rowCount() > 0) {
            return true; // Item removed from cart successfully
        } else {
            return false; // Failed to remove item from cart
        }
    }

    public function cart()
    {
        // Get the current user's cart items
        $userId = Session::get('user')['id']; // Assuming user is logged in and user_id is stored in session
        if ($userId) {
            $cartItems = $this->getCartItems($userId);
        } else {
            $cartItems = []; // User not logged in or no items in cart
        }

        // Load the cart view with the cart items
        loadView('cart/items', [
            'cartItems' => $cartItems
        ]);
    }

    public function checkOut()
    {

        // Get the current user's cart items
        $userId = Session::get('user')['id']; // Assuming user is logged in and user_id is stored in session
        if ($userId) {
            $cartItems = $this->getCartItems($userId);
        } else {
            $cartItems = []; // User not logged in or no items in cart
        }

        // Load the checkout view
        loadView('cart/checkout', [
            'cartItems' => $cartItems
        ]);
    }

    public function all()
    {

        $query = "SELECT o.*, l.*, u.*, o.created_at AS order_created_at FROM orders o LEFT JOIN listings l ON o.listing_id = l.id LEFT JOIN users u ON o.user_id = u.id ORDER BY o.order_group DESC";
        $stmt = $this->db->query($query); // Execute the query directly

        // Fetch all cart items
        $orderItems = $stmt->fetchAll();


        // Load the checkout view
        loadView('cart/all', [
            'orderItems' => $orderItems
        ]);


    }

    
    public function updateOrderStatus()
{
    // Retrieve the data sent via POST request
    $orderIds = $_POST['order_id'] ?? [];
    $orderStatuses = $_POST['order_status'] ?? [];

    // Validate input data
    if (empty($orderIds) || empty($orderStatuses) || count($orderIds) !== count($orderStatuses)) {
        // Handle invalid input data
        echo "Invalid input data.";
        return;
    }

    // Sanitize and validate individual order IDs and statuses
    foreach ($orderIds as $orderId) {
        if (!is_numeric($orderId)) {
            // Handle invalid order ID
            echo "Invalid order ID.";
            return;
        }
    }

    foreach ($orderStatuses as $orderStatus) {
        if (!in_array($orderStatus, [0, 1])) {
            // Handle invalid order status
            echo "Invalid order status.";
            return;
        }
    }

    // Update the order statuses individually
    foreach ($orderIds as $index => $orderId) {
        $orderStatus = $orderStatuses[$index];

        // Construct the SQL query (assuming data is sanitized)
        $query = "UPDATE orders SET orders.order_fulfilled = '$orderStatus' WHERE orders.id = '$orderId'";

        // Execute the query
        $result = $this->db->query($query);
        

        // Check if the query was successful
        if ($result) {
            echo "Order status updated successfully for order ID: $orderId.";
        } else {
            // Handle the case where the query was not successful
            // Log the error or display a generic error message to the user
            echo "Failed to update order status for order ID: $orderId.";
            // Log database error
        }
    }

    // Redirect back to the cart page
    redirect('/cart/all');
}



}
