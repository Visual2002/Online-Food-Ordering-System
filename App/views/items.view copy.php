<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
  <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
    <h2 class="text-4xl text-center font-bold mb-4">Order</h2>
    <form id="orderForm">
      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500"></h2>
      <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>

      <?php if (!empty($cartItems)) : ?>
        <div class="container">
          <div class="row">
          <?php $finalPrice = 0; ?>
            <?php foreach ($cartItems as $item) : ?>
              <div class="col-md-12">
                <div class="card mb-3">
                  <div class="card-body">
                    <br>
                    <h2 class="card-title"><?php echo $item->title; ?></h2>
                    <br>
                    <br>
                    <!-- Display the image -->
                    <?php if (!empty($item->image_data)): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($item->image_data) ?>" alt="Listing Image" class="mt-4 rounded-md consistent-image-size">
                    <?php endif; ?>
                    <br>
                    <p class="card-text">Price: <?php echo $item->price; ?></p>
                    <br>
                    <!-- Add an oninput event to the quantity input field -->
                    Quantity: <input type="number" id="quantity_<?php echo $item->listing_id; ?>" name="quantity" class="form-control" value="<?php echo $item->total_quantity; ?>" min="1" required oninput="updateTotalPrice(<?php echo $item->listing_id; ?>, <?php echo $item->price; ?>)">
                    <br>
                    <br>
                    <!-- Add a span to display the updated total price -->
                    <span id="totalPrice_<?php echo $item->listing_id; ?>">Total Price: <?php echo $item->total_price; ?></span>
                    <br>
                    <br>
                    <!-- Delete Button -->
                    <form action="/delete_item" method="POST" style="display: inline;">
                      <input type="hidden" name="id" value="<?php echo $item->id; ?>">
                      <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded">Delete</button>
                    </form>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <hr> <!-- Divider between items -->
              </div>
              <?php $finalPrice += ($item->price) * ($item->total_quantity); ?>
            <?php endforeach; ?>
          </div>
        </div>

        <!--Display Checkout Price -->
        <h2 id="checkoutPrice">Checkout Price: <?php echo number_format($finalPrice, 2); ?></h2>


        <button class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">Save</button>
        <a href="/" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">Cancel</a>
        <script>
          function updateTotalPrice(listingId, pricePerItem) {
            const quantityInput = document.getElementById('quantity_' + listingId);
            const totalPriceSpan = document.getElementById('totalPrice_' + listingId);
            const checkoutPriceSpan = document.getElementById('checkoutPrice');
            const quantity = parseInt(quantityInput.value);
            const totalPrice = pricePerItem * quantity;
            totalPriceSpan.textContent = 'Total Price: $' + totalPrice.toFixed(2);

            // Recalculate checkout price
            let checkoutPrice = 0;
            <?php foreach ($cartItems as $item) : ?>
              const quantity_<?php echo $item->listing_id; ?> = parseInt(document.getElementById('quantity_<?php echo $item->listing_id; ?>').value);
              const price_<?php echo $item->listing_id; ?> = <?php echo $item->price; ?>;
              checkoutPrice += quantity_<?php echo $item->listing_id; ?> * price_<?php echo $item->listing_id; ?>;
            <?php endforeach; ?>
            checkoutPriceSpan.textContent = 'Checkout Price: $' + checkoutPrice.toFixed(2);
          }
        </script>
        
      <?php else : ?>
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Your cart is empty.</h2>
        <a href="/" style="background-image: linear-gradient(to right, #006d77, #0c382d); color: white; box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2); transition: box-shadow 0.3s ease-in-out;" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">Browse Menu</a>
      <?php endif; ?>
    </form>
  </div>
</section>

<?php loadPartial('footer'); ?>
