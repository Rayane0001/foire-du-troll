<x-layout>
    <h1 class="text-2xl font-bold">Liste des jeux</h1>
    <ul>
        @foreach($games as $game)
            <li>{{ $game['name'] }} ({{ $game['category'] }})</li>
        @endforeach
    </ul>
</x-layout>
