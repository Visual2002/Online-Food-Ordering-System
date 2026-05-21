<?php
loadPartial('head');
loadPartial('navbar');
loadPartial('top-banner');
?>
<?php

use Framework\Session;
?>

<section class="flex justify-center items-center mt-20">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-800 mx-6"> <!-- Increased width to md:w-800 -->
        <h2 class="text-4xl text-center font-bold mb-4">Checkout</h2>

        <h2 class="text-2xl font-bold mb-6 text-center text-gray-500"></h2>
        <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>
        <!-- <h1>THIS IS THE CHECKOUT PAGE</h1> -->

        <?php $totalPrice = 0;
        foreach ($cartItems as $item) :
            // Add item price to total price
            $totalPrice += ($item->price * $item->total_quantity); ?>
            <div class="col-md-12">
                <div class="card mb-3 flex items-center">
                    <img src="data:image/jpeg;base64,<?= base64_encode($item->image_data) ?>" alt="Listing Image" class="mt-4 rounded-md" style="width: 200px; height: auto; margin-right: 20px;"> <!-- Added margin-right -->
                    <div class="card-body flex-grow">
                        <h2 class="card-title font-bold"><?= $item->title; ?>, (<?= $item->total_quantity; ?>)</h2>
                        <p style="margin-top: 10px; margin-bottom: 10px;"><?= $item->description; ?></p> <!-- Added margin-top and margin-bottom -->
                    </div>

                    <div class="flex flex-col justify-between" style="margin-left: 20px;"> <!-- Added margin-left -->
                        <p class="font-bold">$<?= $item->price; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="text-right w-full"> <!-- Align total price to right -->
            <h2 class="text-2xl text-right font-bold mb-4" style="text-align: right; color: green;">Total: $ <?= number_format($totalPrice, 2); ?></h2>
        </div>
    </div>
</section>




<section class="flex justify-center items-center mt-20">

    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-800 mx-6">
        <!-- Include the message partial to display flash messages -->
        <?= loadPartial('message'); ?>
        


        <h2 class="text-4xl text-center font-bold mb-4">Payment</h2>





        <!-- Payment Form -->
        <form action="/payment/charge" method="POST" class="mt-8" id="payment-form">
            <label for="card_number" class="block text-sm font-medium text-gray-700">Card Number</label>
            <div id="card_number" class="mt-1 p-2 border border-gray-300 rounded-md w-full"></div>

            <label for="expiration_date" class="block mt-4 text-sm font-medium text-gray-700">Expiration Date</label>
            <div id="expiration_date" class="mt-1 p-2 border border-gray-300 rounded-md w-full"></div>

            <label for="cvv" class="block mt-4 text-sm font-medium text-gray-700">CVV</label>
            <div id="cvv" class="mt-1 p-2 border border-gray-300 rounded-md w-full"></div>

            <!-- Visa and Mastercard icons -->
            <div class="flex justify-center mt-4">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/1280px-Visa_Inc._logo.svg.png" alt="Visa" style="width: 50px; margin-right: 10px;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/MasterCard_Logo.svg/1280px-MasterCard_Logo.svg.png" alt="Mastercard" style="width: 50px; margin-left: 10px;">
            </div>

            <button type="submit" class="mt-6 bg-green-500 text-white font-semibold py-2 px-4 rounded hover:bg-green-600" id="submit-payment">Submit Payment</button>
        </form>
    </div>




</section>
<br>
<br>

<?php
loadPartial('footer');
?>

<script src="https://js.stripe.com/v3/"></script>
<script>
    var stripe = Stripe('pk_test_iO0OmHJjHiksR0HjyoUOSMNS0017Q3B9xA'); // Replace with your Stripe publishable key
    var elements = stripe.elements();

    var cardNumber = elements.create('cardNumber');
    cardNumber.mount('#card_number');

    var cardExpiry = elements.create('cardExpiry');
    cardExpiry.mount('#expiration_date');

    var cardCvc = elements.create('cardCvc');
    cardCvc.mount('#cvv');

    var form = document.getElementById('payment-form');

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        stripe.createToken(cardNumber).then(function(result) {
            if (result.error) {
                // Show error message to user
                console.error(result.error.message);
            } else {
                // Token created, submit form with token
                var token = result.token;
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);
                form.submit();
            }
        });
    });
</script>