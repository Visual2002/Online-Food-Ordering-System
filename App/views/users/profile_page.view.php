<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>
<?php

use Framework\Session;
?>

<section class="flex justify-center items-center mt-20">
    <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-3/4 lg:w-2/3 xl:w-1/2 mx-6">

        <!-- Profile Image -->
        <div class="flex justify-center items-center mb-6">

            <?php if (!empty($userItems[0]->profile_picture)) : ?>
                <img src="data:image/jpeg;base64,<?= $userItems[0]->profile_picture  ?>" alt="Profile Picture" class="mt-4 rounded-md profile-picture-container" style="width: 200px; height: 200px; object-fit: cover;">
            <?php else : ?>
                <img src="https://static.vecteezy.com/system/resources/thumbnails/009/734/564/small_2x/default-avatar-profile-icon-of-social-media-user-vector.jpg" alt="Profile Picture" class="profile-picture-container" style="width: 200px; height: 200px;">
            <?php endif; ?>
        </div>

        <h2 class="text-4xl text-center font-bold mb-4"><?php echo $userItems[0]->name; ?> </h2>




        <!-- Profile Information -->
        <div class="text-center mb-6">
            <p class="text-lg text-gray-700">Email: <?= $userItems[0]->email; ?></p>
            <p class="text-lg text-gray-700">Location: <?= $userItems[0]->city; ?>, <?= $userItems[0]->state; ?></p>


        </div>
        <!-- Upload Form -->
        <form method="POST" action='/users/profile' enctype="multipart/form-data" class="mt-6">
            <!-- Name Input -->
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" value="<?= $userItems[0]->name; ?>" class="appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Email Input -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= $userItems[0]->email; ?>" class="appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

           

            <!-- Profile Picture Input -->
            <div class="mb-4">
                <label for="profilePicture" class="block text-gray-700 font-bold mb-2">Profile Picture</label>
                <input type="file" id="profilePicture" name="profilePicture" accept="image/*" class="appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update Profile
                </button>
            </div>
        </form>
        <br>


        <?php
        // Group order items by order_group
        $groupedItems = [];
        foreach ($orderItems as $item) {
            $groupedItems[$item->order_group][] = $item;
        }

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
                    <h3 class="text-lg font-semibold">#<?= $orderGroup ?> (<?= date('Y-m-d h:i A', strtotime($createdAt)) ?>)</h3>
                </div>
                <div class="p-4">
                    <?php
                    // Display customer profile picture and name details only once per order group
                    foreach ($items as $item) :
                    ?>
                        <!-- Display order item details -->
                        <div class="border border-gray-300 rounded-lg p-4 mb-4">
                            <p>(<?= $item->quantity ?>) <?= $item->title ?></p>
                            <!-- Add input field to change the status of the order -->
                            <!-- <?php if (!empty($item->image_data)) : ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($item->image_data) ?>" alt="Listing Image" class="mt-4" style="width:80px;height:80px;">
                            <?php endif; ?> -->
                            <p>Order Status: <?= $item->order_fulfilled == 0 ? 'Pending' : 'Done' ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<?php loadPartial('footer'); ?>