<div class="inline-flex items-center" aria-hidden="true">
    <span class="flex items-center">
        @foreach (range(1, 5) as $index)
            <span
                @class([
                    'inline-flex size-9 animate-pulse rounded-full bg-slate-200/80 ring-2 ring-white motion-reduce:animate-none dark:bg-white/10 dark:ring-[#181f30]',
                    '-ms-2.5' => $index > 1,
                ])
            ></span>
        @endforeach
    </span>
</div>
