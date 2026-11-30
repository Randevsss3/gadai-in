@props(['head' => []])

<div {{ $attributes->only('class') }}>
    <div class="overflow-x-auto rounded-2xl border border-line bg-surface shadow-card">
        <table {{ $attributes->except(['class'])->merge(['class' => 'min-w-full divide-y divide-line text-left text-sm']) }}>
            @if (! empty($head))
                <thead class="bg-canvas">
                    <tr>
                        @foreach ($head as $column)
                            <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-semibold uppercase tracking-wide text-muted">
                                {{ $column }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-line">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
