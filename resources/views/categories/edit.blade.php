<x-app-layout>
  <div class="mt-5 ml-60 mr-60 p-16 pb-8 bg-gray-50 rounded-3xl border-2 border-gray-200
 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">

    <h1 class="text-3xl font-bold pb-4">Editar categoría</h1>
    <form action="/categories/update/{{ $category->id }}" method="POST" >
        @csrf
        @method('PUT')
        <div class="mt-5 relative z-0 w-full mb-5 group">
            <input 
              type="text" 
              name="name" 
              id="name" 
              value="{{ $category->name }}"
              class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent 
                border-0 border-b-2 border-gray-300 appearance-none dark:text-white 
                dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none 
                focus:ring-0 focus:border-blue-600 peer" 
              placeholder=" " 
              required />
            <label 
              for="name" 
              class="peer-focus:font-medium absolute text-sm text-gray-500 
                dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 
                top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 
                rtl:peer-focus:left-auto peer-focus:text-blue-600 peer-focus:dark:text-blue-500 
                peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 
                peer-focus:scale-75 peer-focus:-translate-y-6">
              Nombre
            </label>
        </div>
        <div class="mt-5 relative z-0 w-full mb-5 group">
            <input 
              name="description" 
              id="description" 
              value="{{ $category->description }}"
              class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent 
                border-0 border-b-2 border-gray-300 appearance-none dark:text-white 
                dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none 
                focus:ring-0 focus:border-blue-600 peer" 
              placeholder=" " 
              required />
            <label 
              for="description" 
              class="peer-focus:font-medium absolute text-sm text-gray-500 
                dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 
                top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 
                rtl:peer-focus:left-auto peer-focus:text-blue-600 peer-focus:dark:text-blue-500 
                peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 
                peer-focus:scale-75 peer-focus:-translate-y-6">
              Descripción
            </label>
        </div>

        <button 
          type="submit" 
          class=" mt-5 text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none 
          focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center 
          dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Guardar</button>
    </form>
  </div>
</x-app-layout>