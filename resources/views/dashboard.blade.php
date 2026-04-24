<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            
            <a href="{{ route('articles.create') }}"
               class="bg-blue-500 text-gray px-4 py-2 rounded mb-6 inline-block">
                 Créer un article
            </a>

            
            @forelse(auth()->user()->articles()->with('type')->latest()->get() as $article)
                <div class="bg-white p-6 rounded shadow mb-4">
                    <h2 class="text-xl font-bold">{{ $article->title }}</h2>
                    <p class="text-gray-500 text-sm">
                        Type : <strong>{{ $article->type->name }}</strong> |
                        {{ $article->created_at->format('d/m/Y') }}
                    </p>
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}"
                             alt="couverture"
                             class="w-48 h-32 object-cover my-2 rounded">
                    @endif
                    <p class="mt-2">{{ Str::limit($article->content, 150) }}</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('articles.edit', $article) }}"
                           class="bg-yellow-400 text-white px-3 py-1 rounded">
                            Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white p-6 rounded shadow text-gray-500">
                    Vous n'avez pas encore d'articles. Créez votre premier article !
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>