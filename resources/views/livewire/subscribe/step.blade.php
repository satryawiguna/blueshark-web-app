<div class="z-50 flex w-full flex-col overflow-hidden rounded-xl shadow-lg shadow-black">
    <div class="z-50 flex w-full flex-col overflow-hidden rounded-t-xl shadow-lg shadow-black">
        <div
            class="flex flex-col justify-between bg-gradient-to-r from-[#AF185B] to-[#0870BF] px-4 py-4 sm:flex-row sm:items-center sm:px-8 sm:py-4">
            <img src="{{ asset('logo_white.png') }}" alt="" class="absolute z-10 w-8 sm:w-12">
            <h1 class="mx-auto text-lg font-bold text-white sm:text-2xl">{{ $title ?? 'Subscription' }}</h1>
        </div>
    </div>
    <div class="flex items-start justify-between bg-[#141414] px-8 py-4">
        @foreach ($steps as $idx => $step)
            <div
                class="{{ $step->isPrevious() || $step->isCurrent() ? 'text-white' : 'text-[#676C7F]' }} flex flex-col items-center space-y-2">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-[#1F2128] bg-gradient-to-br from-[#17181B] to-[#1F2128]">
                    <!-- Icon: Payment -->
                    {{-- <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 576 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path fill="{{ $step->isPrevious() ? '#ffffff' : '#676C7F' }}"
                            d="M64 64C28.7 64 0 92.7 0 128L0 384c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-256c0-35.3-28.7-64-64-64L64 64zm64 320l-64 0 0-64c35.3 0 64 28.7 64 64zM64 192l0-64 64 0c0 35.3-28.7 64-64 64zM448 384c0-35.3 28.7-64 64-64l0 64-64 0zm64-192c-35.3 0-64-28.7-64-64l64 0 0 64zM288 160a96 96 0 1 1 0 192 96 96 0 1 1 0-192z" />
                    </svg> --}}
                    <span
                        class="{{ $step->isPrevious() || $step->isCurrent() ? 'text-white' : 'text-[#676C7F]' }} text-xl font-bold">{{ $idx + 1 }}</span>
                </div>
                <span class="text-xs sm:text-sm">{{ $step->label }}</span>
            </div>
            @if ($idx < count($steps) - 1)
                <div class="mt-5 h-1 flex-1 border-2 border-neutral-800 bg-neutral-800"></div>
            @endif
        @endforeach
    </div>
</div>
