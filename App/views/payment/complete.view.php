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
        <h2 class="text-4xl text-center font-bold mb-4">Your Order</h2>
        <!-- Include the message partial to display flash messages -->
        <?= loadPartial('message'); ?>

        <h2 class="text-2xl font-bold mb-6 text-center text-gray-500"></h2>
        <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>
       
      

        <?php $totalPrice = 0;
        foreach ($orderItems as $item) :
            // Add item price to total price
            $totalPrice += ($item->price * $item->quantity); ?>
           
                <div class="card mb-3 flex items-center">
                    <img src="data:image/jpeg;base64,<?= base64_encode($item->image_data) ?>" alt="Listing Image" class="mt-4 rounded-md" style="width: 200px; height: auto; margin-right: 20px;"> <!-- Added margin-right -->
                    <div class="card-body flex-grow">
                        <h2 class="card-title font-bold"><?= $item->title; ?>, (<?= $item->quantity; ?>), #<?= $item->order_group; ?></h2>
                        <p style="margin-top: 10px; margin-bottom: 10px;"><?= $item->description; ?></p> <!-- Added margin-top and margin-bottom -->
                    </div>

                    <div class="flex flex-col justify-between" style="margin-left: 20px;"> <!-- Added margin-left -->
                        <p class="font-bold">$<?= $item->price; ?></p>
                    </div>
                </div>
           
        <?php endforeach; ?>
        <div class="text-right w-full"> <!-- Align total price to right -->
            <h2 class="text-2xl text-right font-bold mb-4" style="text-align: right; color: green;">Total: $ <?= number_format($totalPrice, 2); ?></h2>
        </div>

        </section>
    </div>





</section>
<br>
<br>

<?php
loadPartial('footer');
?>