<?php

use Framework\Session;
?>
<!-- Top Banner -->
    <section style="background-image: linear-gradient(to right, #135058, #0a2e24);" class="text-white py-6 text-center">
      <div class="container mx-auto">
        <h2 class="text-3xl font-semibold"> Delight in every bite </h2>
        <p class="text-lg mt-2">
          Discover the perfect flavor experience for you.
        </p>
      </div>
      <br>
      <?php
// Check if user session exists and user is_staff column is equal to 1
if (Session::has('user') && isset(Session::get('user')['id']) && Session::get('user')['id'] == 1) :
?>
<a href="/cart/all" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded hover:shadow-md transition duration-300">
    <i class="fa fa-shopping-cart"></i> Received Orders
</a>
<?php endif; ?>
    </section>