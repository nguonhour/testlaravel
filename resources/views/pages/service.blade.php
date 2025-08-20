{{-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />

    <title>Service page</title>
</head>

<body>
    @include('components.navbar');
   
    <h1 class="text-center">hello Service</h1>
</body>
<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

</html> --}}
<x-navbar>
    <div class="mt-5 ms-3">
        <x-button href="/pages/service/create">Create Job</x-button>
        {{-- <a href="/pages/service/create" class="bg-blue-500 text-white px-4 py-2 rounded right-0">Create Job</a> --}}
    </div>
    <h1 class="text-4xl text-center">hello service</h1>
    <p class="text-2xl text-center hover:underline-offset-2">Job List</p>
    <div class="space-y-4 p-5">
        @foreach ($jobs as $job)
            <a href="/pages/service/{{ $job['id'] }}" class="block px-4 py-6 border border-gray-200 rounded-lg">
                <div class="text-blue-400">
                    {{$job->employer->name}}
                </div>
                <div>
                    <li><strong>{{$job['title']}}:</strong> pay {{$job['salary']}} per year.</li>
                </div>
            </a>
        @endforeach

        <div>
            {{ $jobs->links() }}
        </div>
    </div>


    {{-- or --}}
    <?php
        // foreach ($jobs as $job) {
        //     echo $job['title'];
        // }
    ?>
</x-navbar>