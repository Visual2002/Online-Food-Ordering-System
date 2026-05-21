<?php

namespace App\Controllers;

use Framework\Database; //Open the Framework namespace and import the Database class.
use Framework\Session; // Session class  imported from the Framework namespace.

class HomeController
{
    protected $db; //To retain the database connection, declare a protected property.

    public function __construct()
    {
        $config = require basePath('config/db.php'); //Open a file to load the database configuration.
        $this->db = new Database($config); //Using the configuration, create a new instance of the Database class.
    }

    public function index()
    {
        //Get the most recent six listings from the database in the order that they were created.
        $listings = $this->db->query('SELECT * FROM listings ORDER BY created_at DESC LIMIT 6')->fetchAll();

        //Open the 'home' view and feed it the listings data.
        loadView('home', [
            'listings' => $listings,
         
        ]);

        //Note: Since we have loaded the view and rendered the response, the code execution will terminate here.
        //This marks the end of the method and any code written after this will not be executed.
     
    }
    
}
