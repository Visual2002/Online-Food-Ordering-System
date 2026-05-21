<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
  <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
    <h2 class="text-4xl text-center font-bold mb-4">Your Cart</h2>
    <form id="orderForm" action="/cart/update-cart" method="POST">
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
                    <?php if (!empty($item->image_data)) : ?>
                      <img src="data:image/jpeg;base64,<?= base64_encode($item->image_data) ?>" alt="Listing Image" class="mt-4 rounded-md consistent-image-size">
                    <?php endif; ?>
                    <br>
                    <p class="card-text">Price: <?php echo $item->price; ?></p>
                    <br>
                    <!-- Add an oninput event to the quantity input field -->

                    Quantity: <input type="number" name="quantity_<?php echo $item->listing_id; ?>" class="form-control" value="<?php echo $item->total_quantity; ?>" min="1" required oninput="updateTotalPrice(<?php echo $item->listing_id; ?>, <?php echo $item->price; ?>)">
                    <br>
                    <br>
                    <!-- Add a span to display the updated total price -->
                    <span id="totalPrice_<?php echo $item->listing_id; ?>">Total Price: <?php echo $item->total_price; ?></span>
                    <br>
                    <br>
                    <!-- Hidden input field to hold the listing ID -->
                    <input type="hidden" name="listing_id[]" value="<?php echo $item->listing_id; ?>">
                    <!-- Delete Button -->

                    <input type="hidden" name="id" value="<?php echo $item->listing_id; ?>">
                    <button type="button" class="delete-btn px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded" data-listing-id="<?php echo $item->listing_id; ?>">Delete</button>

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

        <!-- Submit button -->
        <button type="button" onclick="saveForm()" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">Save</button>
        <a href="/" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">Cancel</a>
        <br>
        <a href="/cart/checkout" style="background-image: linear-gradient(to right, #006d77, #0c382d); color: white; box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2); transition: box-shadow 0.3s ease-in-out;" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">Proceed to Checkout</a>

        <script>
          function updateTotalPrice(listingId, pricePerItem) {
            const quantityInput = document.querySelector('input[name="quantity_' + listingId + '"]');
            const totalPriceSpan = document.getElementById('totalPrice_' + listingId);
            const checkoutPriceSpan = document.getElementById('checkoutPrice');
            const quantity = parseInt(quantityInput.value);
            const totalPrice = pricePerItem * quantity;
            totalPriceSpan.textContent = 'Total Price: $' + totalPrice.toFixed(2);

            // Recalculate checkout price
            let checkoutPrice = 0;
            <?php foreach ($cartItems as $item) : ?>
              const quantity_<?php echo $item->listing_id; ?> = parseInt(document.querySelector('input[name="quantity_<?php echo $item->listing_id; ?>"]').value);
              const price_<?php echo $item->listing_id; ?> = <?php echo $item->price; ?>;
              checkoutPrice += quantity_<?php echo $item->listing_id; ?> * price_<?php echo $item->listing_id; ?>;
            <?php endforeach; ?>
            checkoutPriceSpan.textContent = 'Checkout Price: $' + checkoutPrice.toFixed(2);
          }

          function saveForm() {
            // Initialize an array to store quantity per listing
            const quantityPerListing = [];

            // Iterate over each input field with name starting with 'quantity_'
            document.querySelectorAll('input[name^="quantity_"]').forEach(input => {
              // Extract the listing ID from the input name
              const listingId = input.name.replace('quantity_', '');

              // Get the quantity value
              const quantity = input.value;

              // Push the quantity and listing ID as an object to the array
              quantityPerListing.push({
                listingId,
                quantity
              });
            });

            console.log('Form Data:', quantityPerListing);

            const jsonData = JSON.stringify(quantityPerListing);

            console.log(jsonData);

            // Send form data via AJAX
            fetch('/cart/update-cart', {
                method: 'POST',
                body: jsonData,
                headers: {
                  'Content-Type': 'application/json'
                }
              })

              .then(response => response.json())
              .then(data => {
                if (data.success) {
                  // Handle success
                  console.log('Form submitted successfully');
                } else {
                  // Handle failure
                  console.error('Form submission failed');
                }
              })
              .catch(error => {
                console.error('Error occurred:', error);
              });
          }

         

          // Function to update checkout price
          function updateCheckoutPrice() {
            let checkoutPrice = 0;
            let inputElement; // Declare inputElement variable outside the loop

            <?php foreach ($cartItems as $item) : ?>
              // Construct the selector for the input field and directly use it in querySelector
              inputElement = document.querySelector('input[name="quantity_<?php echo $item->listing_id; ?>"]');

              // Check if the input element exists and if its value is a valid number
              if (inputElement && !isNaN(inputElement.value)) {
                // Retrieve quantity and price for the current item
                const quantity = parseInt(inputElement.value);
                const price = <?php echo $item->price; ?>;

                // Update checkout price
                checkoutPrice += quantity * price;
              } else {
                console.error('Input element not found or value is not a valid number');
              }
            <?php endforeach; ?>

            // Update checkout price in the DOM
            const checkoutPriceSpan = document.getElementById('checkoutPrice');
            checkoutPriceSpan.textContent = 'Checkout Price: $' + checkoutPrice.toFixed(2);
          }



          // Add event listeners to all delete buttons
          document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
              const cardElement = this.closest('.card');

              if (cardElement) {
                // Retrieve the listing ID from the card element
                const listingId = this.dataset.listingId;

                console.log('Listing ID:', listingId);
                // Remove the corresponding item from the DOM
                cardElement.remove();


                // post to removeFromCart()
                // Send a POST request to remove the item from the cart
                fetch('/cart/remove-cart', {
                    method: 'POST',
                    headers: {
                      'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                      listingId: listingId
                    })
                  })
                  .then(response => {
                    if (!response.ok) {
                      throw new Error('Network response was not ok');
                    }
                    // Recalculate checkout price
                    updateCheckoutPrice();
                  })
                  .catch(error => {
                    console.error('Error removing item from cart:', error);
                  });

              }
            });
          });
        </script>
      <?php else : ?>
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Your cart is empty.</h2>
        <a href="/" style="background-image: linear-gradient(to right, #006d77, #0c382d); color: white; box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2); transition: box-shadow 0.3s ease-in-out;" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">Browse Menu</a>
      <?php endif; ?>
    </form>
  </div>
</section>

<?php loadPartial('footer'); ?>