@unless ($breadcrumbs->isEmpty())
    <nav aria-label="Breadcrumb" class="py-1">
        <ol class="flex items-center flex-wrap gap-x-2 gap-y-1 text-[11px] sm:text-xs font-medium uppercase tracking-[0.1em] sm:tracking-[0.14em] text-soxnsox-muted" v-pre>
            @foreach ($breadcrumbs as $breadcrumb)
                @if (
                    $breadcrumb->url 
                    && ! $loop->last
                )
                    <li class="flex items-center gap-x-2">
                        <a 
                            href="{{ $breadcrumb->url }}" 
                            class="hover:text-soxnsox-teal transition-colors duration-200"
                        >
                            {{ $breadcrumb->title }}
                        </a>

                        <span class="text-[10px] text-soxnsox-muted/60 select-none">/</span>
                    </li>
                @else
                    <li 
                        class="text-soxnsox-charcoal font-semibold leading-snug" 
                        aria-current="page"
                    >
                        {{ $breadcrumb->title }}
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endunless

