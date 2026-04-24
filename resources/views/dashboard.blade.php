<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            
            <a href="{{ route('articles.create') }}"
               style="background:#3b82f6; color:white; padding:10px 20px; border-radius:6px; display:inline-block; margin-bottom:20px; text-decoration:none;">
                 Créer un article
            </a>

            @forelse(auth()->user()->articles()->with('type')->latest()->get() as $article)
                <div style="background:white; padding:24px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); margin-bottom:16px;">
                    <h2 style="font-size:1.25rem; font-weight:bold;">{{ $article->title }}</h2>
                    <p style="color:#6b7280; font-size:0.875rem;">
                        Type : <strong>{{ $article->type->name }}</strong> |
                        {{ $article->created_at->format('d/m/Y') }}
                    </p>
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}"
                             alt="couverture"
                             style="width:200px; height:130px; object-fit:cover; border-radius:6px; margin:10px 0;">
                    @endif
                    <p style="margin-top:8px;">{{ Str::limit($article->content, 150) }}</p>

                   
                    <div style="display:flex; gap:10px; margin-top:16px;">
                        <a href="{{ route('articles.edit', $article) }}"
                           style="background:#f59e0b; color:white; padding:8px 16px; border-radius:6px; text-decoration:none;">
                             Modifier
                        </a>
                        <form action="{{ route('articles.destroy', $article) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:#ef4444; color:white; padding:8px 16px; border-radius:6px; border:none; cursor:pointer;"
                                    onclick="return confirm('Supprimer cet article ?')">
                                 Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="background:white; padding:24px; border-radius:8px; color:#6b7280;">
                    Vous n'avez pas encore d'articles. Créez votre premier article !
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>