@php use LakM\Commenter\Helpers; @endphp

@props(['name', 'icon' => null])
<div class="p-1 space-y-0.5 flex items-center gap-x-2 cursor-pointer">
    <span @class([
        'flex w-full items-center gap-x-3.5 py-2 px-3 font-bold rounded-lg text-sm text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:hover:text-neutral-300 dark:focus:bg-neutral-700' => !Helpers::isFancyTheme(),
        'flex w-full items-center gap-x-2.5 rounded-lg px-2.5 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-900/[0.05] hover:text-slate-900 focus:outline-hidden focus:bg-slate-900/[0.05] dark:text-slate-300 dark:hover:bg-white/[0.06] dark:hover:text-slate-50 dark:focus:bg-white/[0.06]' => Helpers::isFancyTheme(),
    ])>
        @if($icon)
            <x-dynamic-component :component="'commenter::icons.' . $icon" />
        @endif
        {{$name}}
    </span>
</div>
