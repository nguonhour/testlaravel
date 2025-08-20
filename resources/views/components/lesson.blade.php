{{-- if we want to change type --}}
@props(['href'=> '#','active'=>false])

{{-- new in blade --}}
@if ($type === 'a')
@else
@endif


{{-- old php --}}
<?php if ($type === 'a'): ?>
    <a href="{{ $href }}"
        class="{{ $active ? 'text-white bg-blue-700 md:text-blue-700  md:bg-transparent md:dark:text-blue-500' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700' }} block py-2 px-3 md:p-0  rounded-sm"
        aria-current="{{$active ? 'page' : 'false'}}"
        {{-- {{$attributes}} --}}
        {{-- it to call to see attributes of html like class id like that --}}
    >{{$slot}}</a>
<?php else : ?>
    <button href="{{ $href }}"
        class="{{ $active ? 'text-white bg-blue-700 md:text-blue-700  md:bg-transparent md:dark:text-blue-500' : 'text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:hover:text-blue-700 md:dark:hover:text-blue-500 dark:text-white dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent dark:border-gray-700' }} block py-2 px-3 md:p-0  rounded-sm"
        aria-current="{{$active ? 'page' : 'false'}}"
        {{-- {{$attributes}} --}}
        {{-- it to call to see attributes of html like class id like that --}}
    >{{$slot}}</button>
<?php endif?>