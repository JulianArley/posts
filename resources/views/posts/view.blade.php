<x-app-layout>
    
    <div class="mt-5 ml-60 mr-60 p-16 pb-8 bg-gray-50 rounded-3xl border-2 border-gray-200 
     dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700">
        <div class="mb-2">
            
            <a href="/posts/edit/{{ $post->id }}" 
              class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300
               font-medium rounded-lg text-sm px-5 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 
               focus:outline-none dark:focus:ring-blue-800">Editar</a>

            <a href="/posts/delete/{{ $post->id }}" 
              class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300
               font-medium rounded-lg text-sm px-5 py-2 dark:bg-red-600 dark:hover:bg-red-700 
               focus:outline-none dark:focus:ring-red-800"
              onclick="return confirm('Está seguro de eliminar la publicación?')">Eliminar</a>

        </div>
        <h1 class="text-3xl font-bold pb-4">{{ $post->name }}</h1>
        <h3 class=" text-xl font-bold pb-4">Categoria: {{ $post->category->name }}</h3>
        <p class="pb-1.5">{{ $post->content }}</p>
        <p class="pb-1.5 text-gray-500">Públicada por: {{ $post->user->name }}</p>

        @if($post->uploaded_file)
            <a href="/posts/downloadFile/{{ $post->id }}" class="text-blue-500 underline">Archivo cargado</a>
        @endif

        @if ($post->is_important)
            <span class="font-bold">¡Publicación importante!</span>
        @endif
        <img src="{{ $post->image->url }}" />
    </div>
</x-app-layout>