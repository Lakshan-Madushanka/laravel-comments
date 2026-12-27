@php use LakM\Commenter\Helpers; @endphp

@props([
    'type' => 'text',
    'shouldDisable' => false,
])

<input
    @disabled($shouldDisable)
    type="{{ $type }}"
    {{ $attributes->class([
        'py-2 px-4 block w-full border-2 border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-slate-900 dark:border-gray-700 dark:text-white dark:focus:ring-gray-600' => !Helpers::isFancyTheme(),
        'py-2 px-3.5 block w-full rounded-[10px] border border-slate-900/[0.08] bg-white text-slate-900 placeholder:text-slate-400 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 disabled:opacity-50 disabled:pointer-events-none dark:bg-[#181f30] dark:border-white/[0.08] dark:text-slate-50 dark:placeholder:text-slate-500 dark:focus:border-indigo-400 dark:focus:ring-indigo-500/15 transition-all' => Helpers::isFancyTheme(),
    ]) }}
/>
