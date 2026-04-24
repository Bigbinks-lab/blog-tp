<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Créer un article
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                @if($errors->any())
                    <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Titre</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full border rounded px-3 py-2" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Contenu</label>
                        <textarea name="content" rows="6"
                                  class="w-full border rounded px-3 py-2" required>{{ old('content') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Type</label>
                        <select name="type_id" class="w-full border rounded px-3 py-2" required>
                            <option value="">-- Choisir un type --</option>
                            @foreach($types as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Image de couverture</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-blue-500 text-gray px-4 py-2 rounded">
                            Publier
                        </button>
                        <a href="{{ route('articles.index') }}"
                           class="bg-gray-300 text-gray-800 px-4 py-2 rounded">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>