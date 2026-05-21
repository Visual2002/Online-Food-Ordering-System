<?php

namespace App\Controllers;

use Framework\Database;
use Framework\Validation;
use Framework\Session;

class UserController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    /**
     * Show the login page
     * 
     * @return void
     */
    public function login()
    {
        loadView('users/login');
    }

    /**
     * Show the register page
     * 
     * @return void
     */
    public function create()
    {
        loadView('users/create');
    }

    /**
     * Store user in database
     * 
     * @return void
     */
    public function store()
    {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $food_type = $_POST['food_type'];
        $state = $_POST['state'];
        $password = $_POST['password'];
        $passwordConfirmation = $_POST['password_confirmation'];

        $errors = [];

        //Validation
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email address';
        }

        if (!Validation::string($name, 2, 50)) {
            $errors['name'] = 'Name must be between 2 and 50 characters';
        }

        if (!Validation::string($password, 6, 50)) {
            $errors['password'] = 'Password must be atleast 6 characters';
        }

        if (!Validation::match($password, $passwordConfirmation)) {
            $errors['password_confirmation'] = 'Passwords do not match';
        }

        if (!empty($errors)) {
            loadView('users/create', [
                'errors' => $errors,
                'user' => [
                    'name' => $name,
                    'email' => $email,
                    'food_type' => $food_type,
                    'state' => $state,
                ]
            ]);
            exit;
        }
        //Check if email exists
        $params = [
            'email' => $email
        ];

        $user = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();

        if ($user) {
            $errors['email'] = 'Email already exists';
            loadView('users/create', [
                'errors' => $errors,
            ]);
            exit;
        }

        //Create user accounr
        $params = [
            'name' => $name,
            'email' => $email,
            'food_type' => $food_type,
            'state' => $state,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        $this->db->query('INSERT INTO users (name, email, food_type, state, password) VALUES (:name, :email, :food_type, :state, :password)', $params);

        //Get new user ID
        $userId = $this->db->conn->lastInsertId();

        //Set user session
        Session::set('user', [
            'id' => $userId,
            'name' => $name,
            'email' => $email,
            'food_type' => $food_type,
            'state' => $state,

        ]);

        redirect('/');
    }
    /**
     * Logout a user and kill session
     * 
     * @return void
     */
    public function logout()
    {
        Session::clearAll();

        $param = session_get_cookie_params();
        setcookie('PHPSESSID', '', time() - 86400, $param['path'], $param['domain']);

        redirect('/');
    }

    /**
     * Authenticate a user with email and password
     * 
     * @return void
     */
    public function authenticate()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $errors = [];

        //Validation
        if (!Validation::email($email)) {
            $errors['email'] = 'Please enter a valid email';
        }

        if (!Validation::string($password, 6, 50)) {
            $errors['password'] = 'Password must be atlest 6 characters';
        }

        //Check for errors
        if (!empty($errors)) {
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //Check for email
        $params = [
            'email' => $email
        ];

        $user = $this->db->query('SELECT * FROM users WHERE email = :email', $params)->fetch();

        if (!$user) {
            $errors['email'] = 'Incorrect credentials';
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //Check if password is correct
        if (!password_verify($password, $user->password)) {
            $errors['email'] = 'Incorrect credentials';
            loadView('users/login', [
                'errors' => $errors,
            ]);
            exit;
        }

        //Set user session
        Session::set('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'food_type' => $user->food_type,
            'state' => $user->state,
        ]);

        redirect('/');
    }
    public function getUserItems($userId)
    {
        // Retrieve cart items for a specific user and group by listing_id
        $query = "SELECT * FROM users WHERE id = '$userId'";
        $stmt = $this->db->query($query); // Execute the query directly

        // Fetch all cart items
        $userItems = $stmt->fetchAll();

        return $userItems;
    }



    public function profilePage()
    {
        // Load the profile page view
        $userId = Session::get('user')['id'];
        $userItems = $this->getUserItems($userId);

        $query = "SELECT o.*, l.*, u.*, o.created_at AS order_created_at FROM orders o LEFT JOIN listings l ON o.listing_id = l.id LEFT JOIN users u ON o.user_id = u.id WHERE o.user_id = '$userId' ORDER BY o.order_group DESC";
        $stmt = $this->db->query($query); // Execute the query directly

        // Fetch all cart items
        $orderItems = $stmt->fetchAll();
        

        loadView('users/profile_page', [
            'userItems' => $userItems,
            'orderItems' => $orderItems
        ]);
    }

    public function profileUpdate()
    {
        // Get the user ID from the session
        $userId = Session::get('user')['id'];

        // Check if a new profile picture is uploaded
        if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] === UPLOAD_ERR_OK) {
            // Retrieve the uploaded image data
            $profilePictureData = base64_encode(file_get_contents($_FILES['profilePicture']['tmp_name']));

            // Prepare the UPDATE query
            $query = "UPDATE users SET profile_picture = '{$profilePictureData}' WHERE id = '{$userId}'";

            // Execute the query
            $this->db->query($query);

            // Update user session with profile picture data
            $userSession = Session::get('user');
            $userSession['profile_picture'] = $profilePictureData;
            Session::set('user', $userSession);
        }

        // Check if name and email are provided
    if (isset($_POST['name']) && isset($_POST['email'])) {
        // Sanitize and retrieve new name and email
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);

        // Prepare the UPDATE query for name and email
        $query = "UPDATE users SET name = '{$name}', email = '{$email}' WHERE id = '{$userId}'";

        // Execute the query for name and email update
        $this->db->query($query);

        // Update user session with new name and email
        $userSession = Session::get('user');
        $userSession['name'] = $name;
        $userSession['email'] = $email;
        Session::set('user', $userSession);
    }

        // Redirect to the profile page
        redirect('/users/profile_page');
    }
}
