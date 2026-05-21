<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
  <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
    <h2 class="text-4xl text-center font-bold mb-4">Create Menu Listing</h2>
    <form method="POST" action="/listings" enctype="multipart/form-data">

      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
        Menu Info
      </h2>
      <?= loadPartial('errors', [
        'errors' => $errors ?? []
      ]) ?>
      <div class="mb-4">
        <input type="text" name="title" placeholder="Menu Title" class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['title'] ?? '' ?>" />
      </div>
      <div class="mb-4">
        <textarea name="description" placeholder="Menu Description" class="w-full px-4 py-2 border rounded focus:outline-none">
              <?= $listing['description'] ?? '' ?>
            </textarea>
      </div>
      <div class="mb-4">
        <input type="text" name="price" placeholder="Menu Price" class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing['price'] ?? '' ?>" />
      </div>

      <div class="mb-4">
        <select name="food_type" class="w-full px-4 py-2 border rounded focus:outline-none">
          <option value="">Select Food Type</option>
          <option value="Dessert" <?= ($listing->food_type ?? '') === 'Dessert' ? 'selected' : '' ?>>Dessert</option>
          <option value="Appetizer" <?= ($listing->food_type ?? '') === 'Appetizer' ? 'selected' : '' ?>>Appetizer</option>
          <option value="Main Course" <?= ($listing->food_type ?? '') === 'Main Course' ? 'selected' : '' ?>>Main Course</option>
          <option value="Drink" <?= ($listing->food_type ?? '') === 'Drink' ? 'selected' : '' ?>>Drink</option>
        </select>
      </div>



      <!-- Other form fields -->
      <div class="mb-4">
        <label for="image" class="block mb-2 font-semibold">Upload Image:</label>
        <input type="file" name="image" id="image" accept="image/jpeg, image/png" class="w-full px-4 py-2 border rounded focus:outline-none" onchange="encodeImage(this)">
      </div>
      <!-- Hidden input field to store the base64 encoded image data -->
      <input type="hidden" name="image_data" id="image_data">




      <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
        Save
      </button>
      <a href="/" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">
        Cancel
      </a>
    </form>
  </div>
</section>

<?php loadPartial('bottom-banner'); ?>
<?php loadPartial('footer'); ?>

<script>
    function encodeImage(input) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onloadend = function() {
            const imageData = reader.result.split(',')[1]; // Extract base64 encoded image data
            document.getElementById('image_data').value = imageData; // Set the value of the hidden input field
        };
        reader.readAsDataURL(file);
    }
</script>