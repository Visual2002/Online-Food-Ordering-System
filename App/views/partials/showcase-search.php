    <!-- Showcase -->
    <section
      class="showcase relative bg-cover bg-center bg-no-repeat h-72 flex items-center"
    >
      <div class="overlay"></div>
      <div class="container mx-auto text-center z-10">
        <h2 class="text-4xl text-white font-bold mb-4">Satisfy your inner foodie!</h2>
        <form method="GET" action="/listings/search" class="mb-4 block mx-5 md:mx-auto">
          <input
            type="text"
            name="keywords"
            placeholder="Keywords"
            class="w-full md:w-auto mb-2 px-4 py-2 focus:outline-none"
          />
    
    
        <select name="food_type" class="w-full md:w-auto mb-2 px-4 py-2 focus:outline-none">
            <option value="" disabled selected >Type</option>
            <option value="Dessert">Dessert</option>
            <option value="Appetizer">Appetizer</option>
            <option value="Main Course">Main Course</option>
            <option value="Drink">Drink</option>
         </select>

          <button
            class="w-full md:w-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 focus:outline-none"
            style="background-image: linear-gradient(to right, #006d77, #0c382d); color: white; box-shadow: 0px 8px 12px rgba(0, 0, 0, 0.2); transition: box-shadow 0.3s ease-in-out;"
          >
          <i class="fa fa-search"></i> Search
          </button>
        </form>
      </div>
    </section>