<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Orders</h2>

        <h2 class="text-2xl font-bold mb-6 text-center text-gray-500"></h2>
        <?= loadPartial('errors', ['errors' => $errors ?? []]) ?>

        <?php
        // Group order items by order_group
        $groupedItems = [];
        foreach ($orderItems as $item) {
            $groupedItems[$item->order_group][] = $item;
        }

        // Loop through each group
        foreach ($groupedItems as $orderGroup => $items) : ?>
            <div class="border border-gray-300 rounded-lg mb-4">
                <div class="bg-gray-100 p-4 rounded-t-lg">
                    <!-- Display order group and its creation date -->
                    <?php
                    // Retrieve the creation date for the order group
                    $createdAt = ''; // Assuming it's empty if not available
                    foreach ($items as $item) {
                        $createdAt = $item->order_created_at; // Retrieve the first creation date
                        break; // Stop the loop after getting the first creation date
                    }
                    ?>
                    <h3 class="text-lg font-semibold">#<?= $orderGroup ?> (<?= date('Y-m-d h:i A', strtotime($createdAt)) ?>) </h3>
                </div>
                <div class="p-4">
                    <?php
                    // Display customer profile picture and name details only once per order group
                    $customerProfileDisplayed = false;
                    foreach ($items as $item) :
                        if (!$customerProfileDisplayed) : ?>
                            <!-- Display the image -->
                            <?php if (!empty($item->profile_picture)) : ?>
                                <img src="data:image/jpeg;base64,<?= $item->profile_picture ?>" alt="Profile Picture" class="mt-4 rounded-md profile-picture-container" style="width: 80px; height: 80px; object-fit: cover;">
                            <?php else : ?>
                                <img src="https://static.vecteezy.com/system/resources/thumbnails/009/734/564/small_2x/default-avatar-profile-icon-of-social-media-user-vector.jpg" alt="Profile Picture" class="profile-picture-container" style="width: 80px; height: 80px;">
                            <?php endif; ?>
                            <p>Customer: <?= $item->name ?></p>
                            <p>Email: <?= $item->email ?></p>
                            <br>
                            <?php $customerProfileDisplayed = true; ?>
                        <?php endif; ?>
                        <!-- Display order item details -->
                        <div class="border border-gray-300 rounded-lg p-4 mb-4">
                            <p>(<?= $item->quantity ?>) <?= $item->title ?></p>
                            <!-- Add input field to change the status of the order -->
                         
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
