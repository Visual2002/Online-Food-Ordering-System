<?php

use Framework\Session;
?>

<!-- Bottom Banner -->
<section style="background-image: linear-gradient(to right, #135058, #0a2e24);" class="container mx-auto my-6">
  <div class="bg-green-800 text-white rounded p-4 flex items-center justify-between">
    <?php
    // Check if user session exists and user is_staff column is equal to 1
    if (Session::has('user') && isset(Session::get('user')['id']) && Session::get('user')['id'] == 1) :
    ?>

      <a href="/listings/create" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded hover:shadow-md transition duration-300">
        <i class="fa fa-edit"></i> Add Menu Item
      </a>
    <?php else : ?>
      <div>

        <h2 class="text-xl font-semibold">Looking to order?</h2>
        <p class="text-gray-200 text-lg mt-2">
          Order now and get it delivered to your doorstep.
        </p>
      </div>

    <?php endif; ?>
  </div>
</section>