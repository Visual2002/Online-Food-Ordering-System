<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>
<?php loadPartial('top-banner'); ?>

<section class="flex justify-center items-center mt-20">
  <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-600 mx-6">
    <h2 class="text-4xl text-center font-bold mb-4">Edit Menu Items</h2>
    <form method="POST" action="/listings/<?= $listing->id ?>" enctype="multipart/form-data">
      <input type="hidden" name="_method" value="PUT">
      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
        Menu Info
      </h2>
      <?= loadPartial('errors', [
        'errors' => $errors ?? []
      ]) ?>
      <div class="mb-4">
        <input type="text" name="title" placeholder="Menu Title" class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->title ?? '' ?>" />
      </div>
      <div class="mb-4">
        <textarea name="description" placeholder="Menu Description" class="w-full px-4 py-2 border rounded focus:outline-none">
              <?= $listing->description ?? '' ?>
            </textarea>
      </div>

      <!-- Add input field for image upload -->
      <div class="mb-4">
        <label for="image" class="block mb-2 font-semibold">Upload Image:</label>
        <input type="file" name="image" id="image" accept="image/jpeg, image/png" class="w-full px-4 py-2 border rounded focus:outline-none">
      </div>
      <!-- Display existing image if it exists -->
      <?php if (!empty($listing->image_data)) : ?>
        <div class="mb-4">
          <label class="block mb-2 font-semibold">Existing Image:</label>
          <img src="data:image/jpeg;base64,<?= base64_encode($listing->image_data) ?>" alt="Listing Image" class="w-full max-w-sm">
        </div>
      <?php endif; ?>


      <div class="mb-4">
        <input type="text" name="price" placeholder="Annual Price" class="w-full px-4 py-2 border rounded focus:outline-none" value="<?= $listing->price ?? '' ?>" />
      </div>


      <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">
        Category
      </h2>

      <div class="mb-4">
        <select name="in_stock" class="w-full px-4 py-2 border rounded focus:outline-none">
          <!-- <option value="" <?= ($listing->in_stock ?? '') === '' ? 'selected' : '' ?>>Select Stock Status</option> -->
          <option value="1" <?= ($listing->in_stock ?? '') === '1' ? 'selected' : '' ?>>In Stock</option>
          <option value="0" <?= ($listing->in_stock ?? '') === '0' ? 'selected' : '' ?>>Out of Stock</option>
        </select>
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

      <button class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none">
        Save
      </button>
      <a href="/listings/<?= $listing->id ?>" class="block text-center w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded focus:outline-none">
        Cancel
      </a>
    </form>
  </div>
</section>
<br>
<br>
<br>
<br>
<br>

<?php loadPartial('footer'); ?>