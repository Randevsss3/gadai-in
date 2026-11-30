@props(['steps' => [], 'active' => 1, 'alpine' => false])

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
                    <span
                        @if ($alpine)
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border text-sm font-semibold transition"
                            x-bind:class="(step >= {{ $number }} ? 'border-brand-navy bg-brand-navy text-white' : 'border-line bg-surface text-muted') + (step === {{ $number }} ? ' ring-4 ring-brand-yellow/30' : '')"
                        @else
                            class="{{ $circle }}"
                        @endif
                    >
                        @if ($alpine)
                            <template x-if="step > {{ $number }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </template>
                            <template x-if="step <= {{ $number }}">
                                <span x-text="{{ $number }}"></span>
                            </template>
                        @elseif ($isDone)
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            {{ $number }}
                        @endif
                    </span>

                    <span
                        @if ($alpine)
                            class="hidden whitespace-nowrap text-sm font-medium sm:block"
                            x-bind:class="step === {{ $number }} ? 'text-brand-navy' : (step > {{ $number }} ? 'text-ink' : 'text-muted')"
                        @else
                            class="hidden whitespace-nowrap text-sm font-medium sm:block {{ $labelClass }}"
                        @endif
                    >
                        {{ $step }}
                    </span>
                </div>

                @unless ($loop->last)
                    <div
                        @if ($alpine)
                            class="mx-3 h-1 flex-1 rounded-full"
                            x-bind:class="step > {{ $number }} ? 'bg-brand-yellow' : 'bg-line'"
                        @else
                            class="mx-3 h-1 flex-1 rounded-full {{ $number < $active ? 'bg-brand-yellow' : 'bg-line' }}"
                        @endif
                    ></div>
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
