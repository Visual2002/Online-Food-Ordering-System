<?php

use Framework\Session;
?>
<header style="background-image: linear-gradient(to right, #135058, #0a2e24);" class="text-white p-4">
  <div class="container mx-auto flex justify-between items-center">
    <h1 class="text-3xl font-semibold">
      <a href="/">Cozy Corner Cafe</a>

    </h1>

    <nav class="space-x-4">
      <?php if (Session::has('user')) : ?>
        <div class="flex justify-between items-center gap-4">
          <div>
            <a href="/users/profile_page">
              Welcome <?= Session::get('user')['name'] ?>
            </a>
          </div>
          <form method="POST" action="/auth/logout">
            <button type="submit" class="text-white inline hover:underline">Logout</button>
          </form>
          <?php
// Check if user session exists and user is_staff column is equal to 1
if (Session::has('user') && isset(Session::get('user')['id']) && Session::get('user')['id'] != 1) :
?>
<a href="/cart/items" class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 rounded hover:shadow-md transition duration-300">
    <i class="fa fa-shopping-cart"></i> Your Cart
</a>
<?php endif; ?>

        </div>
      <?php else : ?>
        <a href="/auth/login" class="text-white hover:underline">Login</a>
        <a href="/auth/register" class="text-white hover:underline">Register</a>
      <?php endif; ?>

    </nav>
  </div>
</header>