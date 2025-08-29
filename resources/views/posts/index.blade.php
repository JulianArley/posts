<x-app-layout>

    <div class="grid grid-cols-3 gap-4 m-3">
    
        @foreach ($posts as $post)
            <a href="/posts/{{ $post->id }}">
                <div class="bg-gray-100 rounded-lg relative h-max min-h-48 border-2 
                 border-gray-300 dark:bg-gray-800 dark:text-gray-100 dark:border-gray-700 hover:dark:border-gray-500" >
                    
                    <div class="bg-gray-300 dark:bg-gray-600 h-max rounded-t-lg pl-3">
                        <span> {{ $post->category->name }} </span>
                    </div>

                    <div class="p-2">
                        <h1 class="text-3xl font-bold">{{ $post->name }}</h1>
                        <p>{{ $post->content }}</p>
                        <img class="max-h-52 mb-8" src="{{ $post->image->url }}" />
                        <p class="absolute bottom-1.5">Públicada por: {{ $post->user->name }}</p>

                    </div>

                </div>    
            </a>
            
        @endforeach
        
    </div>
</x-app-layout>
