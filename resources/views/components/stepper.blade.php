@props(['steps' => [], 'active' => 1])

<nav aria-label="Langkah pengajuan" {{ $attributes }}>
    <ol class="flex w-full items-center">
        @foreach ($steps as $index => $step)
            @php
                $number = $index + 1;
                $isDone = $number < $active;
                $isCurrent = $number === $active;

                $circle = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full border text-sm font-semibold transition '
                    .($isDone || $isCurrent
                        ? 'border-brand-navy bg-brand-navy text-white'
                        : 'border-line bg-surface text-muted')
                    .($isCurrent ? ' ring-4 ring-brand-yellow/30' : '');

                $labelClass = $isCurrent
                    ? 'text-brand-navy'
                    : ($isDone ? 'text-ink' : 'text-muted');
            @endphp

            <li class="flex items-center {{ $loop->last ? '' : 'flex-1' }}">
                <div class="flex items-center gap-2.5">
                    <span class="{{ $circle }}">
                        @if ($isDone)
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            {{ $number }}
                        @endif
                    </span>
                    <span class="hidden whitespace-nowrap text-sm font-medium sm:block {{ $labelClass }}">
                        {{ $step }}
                    </span>
                </div>

                @unless ($loop->last)
                    <div class="mx-3 h-1 flex-1 rounded-full {{ $number < $active ? 'bg-brand-yellow' : 'bg-line' }}"></div>
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
