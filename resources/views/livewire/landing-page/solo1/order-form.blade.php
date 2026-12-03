@auth
    {{-- <h1 class="mb-6 text-xl font-bold text-center text-white">Order Form</h1> --}}
    <form method="post" class="flex flex-col gap-y-6" wire:submit.prevent='createSoloOrder'>
        {{-- @if (!Auth::user()->extension?->nric) --}}
        <label for="nric" class="">
            <span class="text-white">NRIC <span class="text-red-600">*</span></span>
            <input type="text" name="nric" id="nric" required autocomplete="nric" wire:model.live='nric'
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            @error('nric')
                <span class="block text-red-600">{{ $message }}</span>
            @enderror
        </label>
        {{-- @endif --}}
        <label for="channel_source" class="">
            <span class="text-white">Select Your Channel Source <span class="text-red-600">*</span></span>
            <select name="channel_source" id="channel_source" required wire:model.live='channel_source'
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="" disabled selected class="text-gray-400">Select Channel Source
                </option>
                @foreach ($channel_sources as $channel_source)
                    <option value="{{ $channel_source }}">{{ $channel_source }}</option>
                @endforeach
            </select>
            @error('channel_source')
                <span class="block text-red-600">{{ $message }}</span>
            @enderror
        </label>
        @if ($nric && $channel_source)
            <div class="flex flex-col col-span-full">
                <p class="col-span-full text-sm text-white">By submitting, I hereby agree to the
                    <a target="_blank" href="https://blueshark.com.my/about-us/terms-conditions"
                        class="text-primary-berp hover:underline">Terms &
                        Conditions</a>
                </p>
                <button type="submit"
                    class="col-span-full px-4 py-2.5 mt-4 mb-auto w-full font-semibold text-white rounded-md cursor-pointer bg-primary-berp">Submit</button>
            </div>
        @endif
    </form>
@else
    {{-- <h1 class="mb-6 text-xl font-bold text-center text-white">Order Form</h1> --}}
    <form id="register" method="post" class="grid grid-cols-1 gap-6 text-sm sm:text-base lg:grid-cols-2" wire:ignore>
        <label for="fullname" class="col-span-full">
            <span class="text-white">Full Name (as per NRIC) <span class="text-red-600">*</span></span>
            <input type="text" name="fullname" id="fullname" required
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </label>
        <label for="phone_no" class="">
            <span class="inline-block mb-1 text-white">Phone Number <span class="text-red-600">*</span></span>
            <input type="number" name="phone_no" id="phone_no" required autocomplete="phone_no"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </label>
        <label for="nric" class="">
            <span class="text-white">NRIC <span class="text-red-600">*</span></span>
            <input type="text" name="nric" id="nric" required autocomplete="nric"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </label>
        <label for="email" class="">
            <span class="text-white">Email (Optional) </span>
            <input type="email" name="email" id="email" autocomplete="email"
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </label>
        <label for="password" class="">
            <span class="text-white">Create your password <span class="text-red-600">*</span></span>
            <input type="password" name="password" id="password" required
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
        </label>
        <label for="channel_source" class="col-span-full">
            <span class="text-white">How did you hear about us? <span class="text-red-600">*</span></span>
            <select name="channel_source" id="channel_source" required
                class="mt-1 block w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                <option value="" disabled selected class="text-gray-400">Select Channel Source</option>
                @foreach ($channel_sources as $channel_source)
                    <option value="{{ $channel_source }}">{{ $channel_source }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex flex-col col-span-full">
            <p class="col-span-full text-sm text-white">By submitting, I hereby agree to the
                <a target="_blank" href="https://blueshark.com.my/about-us/terms-conditions"
                    class="text-primary-berp hover:underline">Terms &
                    Conditions</a>
            </p>
            <button type="submit"
                class="px-4 py-2.5 mt-4 w-full font-semibold text-white rounded-md cursor-pointer bg-primary-berp">Submit</button>
        </div>
    </form>
@endauth
