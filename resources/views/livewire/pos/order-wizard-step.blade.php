@vite('resources/css/app.css')
<div class="top-0 mb-6 flex w-full justify-center">
    <div class="flex gap-x-4 rounded-xl bg-white px-4 py-2 text-sm shadow">
        @foreach ($steps as $step)
            @if ($step->isCurrent())
                <div
                    class="bg-primary-600 w-24 cursor-pointer rounded-lg px-2 py-3 text-center font-semibold text-white transition-all">
                    {{ $step->label }}
                </div>
            @elseif($step->isPrevious())
                <div wire:click="{{ $step->show() }}"
                    class="w-24 cursor-pointer rounded-lg bg-gray-100 px-2 py-3 text-center font-semibold text-neutral-600 transition-all">
                    {{ $step->label }}
                </div>
            @else
                <div
                    class="w-24 cursor-pointer rounded-lg px-2 py-3 text-center font-semibold text-neutral-600 transition-all hover:bg-gray-100">
                    {{ $step->label }}
                </div>
            @endif
        @endforeach
    </div>
</div>
