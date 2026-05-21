<?php loadPartial('head'); ?>
<?php loadPartial('navbar'); ?>

    <!-- Registration Form Box -->
    <div class="flex justify-center items-center mt-20">
      <div class="bg-white p-8 rounded-lg shadow-md w-full md:w-500 mx-6">
        <h2 class="text-4xl text-center font-bold mb-4">Register</h2>
        <?= loadPartial('errors', [
            'errors' => $errors ?? []
          ]) ?>
        <form method="POST" action="/auth/register">
          <div class="mb-4">
            <input
              type="text"
              name="name"
              placeholder="Full Name"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              value="<?= $user['name'] ?? '' ?>"
            />
          </div>
          <div class="mb-4">
            <input
              type="email"
              name="email"
              placeholder="Email Address"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              value="<?= $user['email'] ?? '' ?>"
            />
          </div>
           <div class="mb-4">
            <input
              type="text"
              name="food_type"
              placeholder="Food_type"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              value="<?= $user['food_type'] ?? '' ?>"
            />
          </div>
           <div class="mb-4">
            <input
              type="text"
              name="state"
              placeholder="State"
              class="w-full px-4 py-2 border rounded focus:outline-none"
              value="<?= $user['state'] ?? '' ?>"
            />
          </div>
          <div class="mb-4">
            <input
              type="password"
              name="password"
              placeholder="Password"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <div class="mb-4">
            <input
              type="password"
              name="password_confirmation"
              placeholder="Confirm Password"
              class="w-full px-4 py-2 border rounded focus:outline-none"
            />
          </div>
          <button
            type="submit" style="background-image: linear-gradient(to right, #006d77, #0c382d); color: white; box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2); transition: box-shadow 0.3s ease-in-out;" class="w-full bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded focus:outline-none"
          >
            Register
          </button>

          <p class="mt-4 text-gray-500">
            Already have an account?
            <a class="text-blue-900" href="/auth/login">Login</a>
          </p>
        </form>
      </div>
    </div>

<?php loadPartial('footer'); ?>