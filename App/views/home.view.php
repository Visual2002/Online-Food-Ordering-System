<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('showcase-search'); ?>
<?php loadPartial('top-banner'); ?>
<?php

use Framework\Session;
?>

<!-- Menu Listings -->
<section>
    <div class="container mx-auto p-4 mt-4">
        <div class="text-center text-3xl mb-4 font-bold border border-gray-300 p-3">Recent Menu Items</div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <?php foreach ($listings as $listing) : ?>
                <!-- Food Listing -->
                <div class="rounded-lg shadow-md bg-white">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold"><?= $listing->title ?></h2>
                        <p class="text-gray-700 text-lg mt-2">
                            <?= $listing->description ?>
                        </p>
                        <!-- Display the image -->
                        <?php if (!empty($listing->image_data)) : ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($listing->image_data) ?>" alt="Listing Image" class="mt-4 rounded-md consistent-image-size">
                        <?php endif; ?>
                        <ul class="my-4 bg-gray-100 p-4 rounded">
                            <li class="mb-2"><strong>Price:</strong> <?= formatPrice($listing->price) ?></li>
                            <li class="mb-2">
                                <strong>Food Type:</strong> <?= $listing->food_type ?>
                            </li>
                        </ul>
                        <?php if (Session::has('user')) : ?>
                            <?php if (Session::get('user')['id'] == $listing->user_id) : ?>
                                <!-- Display Details button -->
                                <a href="/listings/<?= $listing->id ?>" class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200">
                                    Details
                                </a>
                            <?php else : ?>
                                <?php if ($listing->in_stock == 1) : ?>
                                    <!-- Display Add to Cart button -->
                                    <button class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-indigo-700 bg-indigo-100 hover:bg-indigo-200 addToCartButton" data-listing-id="<?= $listing->id ?>">
                                        Add to Cart
                                    </button>
                                <?php else : ?>
                                    <button class="block w-full text-center px-5 py-2.5 shadow-sm rounded border text-base font-medium text-red-700 bg-red-100 hover:bg-red-200">
                                        Out of Stock
                                    </button>

                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>



        </div>
        <a href="/listings" class="block text-xl text-center">
            <i class="fa fa-arrow-alt-circle-right"></i>
            Show All Menu Items
        </a>
</section>


<?php loadPartial('bottom-banner'); ?>
<?php loadPartial('footer'); ?>


<script>
    // Attach click event listener to all Add to Cart buttons
    var addToCartButtons = document.querySelectorAll('.addToCartButton');
    addToCartButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // Get the listing ID from the data-listing-id attribute
            var listingId = this.getAttribute('data-listing-id');

            // Send an AJAX request to addToCart endpoint
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "/cart/addToCart", true);
            xhr.setRequestHeader("Content-Type", "application/json");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // Handle the response from the server
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert('Item added to cart successfully!');
                    } else {
                        alert('Failed to add item to cart.');
                    }
                }
            };
            var data = JSON.stringify({
                listingId: listingId
            });
            xhr.send(data);
        });
    });
</script>