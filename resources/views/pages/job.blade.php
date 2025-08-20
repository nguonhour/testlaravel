<x-navbar>
    <h1 class="text-4xl text-center">{{ $job['title'] }}</h1>
    <p class="text-2xl text-center">This job pays {{ $job['salary'] }} per year.</p>
    <div class="mt-6 text-center">
        <x-button href="/pages/service/{{ $job['id'] }}/edit">Edit</x-button>
    </div>
</x-navbar>
