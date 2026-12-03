<div>
    @if ($upload_marii_cas_method == 'pdf')
        <form wire:submit="uploadMariiCas"
            class="xl:max-w-3/5 mx-auto mb-6 flex w-full flex-col justify-between rounded-xl bg-[#141414] p-3 sm:w-3/4 sm:p-6">
            <p class="my-4 text-sm text-center text-white md:text-base">Upload File (PDF)</p>
            <label for="marii_cas_qr" class="">
                <div
                    class="mx-auto flex aspect-square w-1/2 cursor-pointer flex-col items-center justify-center gap-1 rounded-xl bg-[#1C1C1D] p-3 sm:w-1/3">
                    <img src="{{ asset('img/upload_pdf.png') }}" alt="Upload PDF"
                        class="w-8 h-8 text-primary-berp filter-primary-berp sm:h-12 sm:w-12">
                </div>
                <input type="file" name="marii_cas_qr" id="marii_cas_qr" wire:model.live='marii_cas_qr' required
                    accept="application/pdf" onchange="previewPdf(); showLoading();"
                    class="mt-2 hidden w-full rounded-md border border-gray-300 bg-[#1C1C1D] p-2 font-light text-white shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            </label>
            @error('marii_cas_qr')
                <span class="block text-red-600">{{ $message }}</span>
            @enderror

            @if ($marii_cas_qr)
                <button type="submit" onclick="showLoading()"
                    class="px-4 py-3 mx-auto mt-6 w-2/3 font-semibold text-white rounded-md cursor-pointer bg-primary-berp">Submit</button>
            @endif
        </form>
        <div class="mt-4 w-full">
            <iframe wire:ignore.self id="marii_cas_qr_preview" style="display: none" width="100%"
                height="500"></iframe>
        </div>
</div>
@else
<div class="xl:max-w-3/5 mx-auto mb-6 flex w-full flex-col justify-between rounded-xl bg-[#141414] p-3 sm:w-3/4 sm:p-6">
    <div id="qr-reader" class="">
        <p class="text-sm text-center text-white md:text-base">Click here to scan your MARiiCas QR Code</p>
        <div
            class="mx-auto mt-4 flex aspect-square w-1/2 cursor-pointer flex-col items-center justify-center gap-1 rounded-xl bg-[#1C1C1D] p-3 sm:w-1/3">
            <img src="{{ asset('img/camera.svg') }}" alt="Scan QR"
                class="w-8 h-8 text-primary-berp filter-primary-berp sm:h-12 sm:w-12">
        </div>
    </div>
    <p class="mt-12 mb-4 text-xs font-light text-center text-white">Got a MariiCas QR code in PDF format? <a
            target="_blank" href="{{ route('lp.solo1', ['upload_marii_cas_method' => 'pdf']) }}"
            class="underline hover:text-primary-berp"> Click here to upload</a></p>
</div>
@endif
<div class="mt-4">
    <p class="text-sm text-center text-white">
        <span class="font-bold">Don't have MariiCas yet?</span>
        <br>
        <span>No worries -- you can register with the link below:</span>
        <br>
        <a href="https://insentif.marii.my/user/register" target="_blank"
            class="cursor-pointer text-primary-berp hover:underline">https://insentif.marii.my/user/register</a>

        <span class="block mt-4 italic">Approval typically takes 1-3 working days</span>
    </p>
</div>
<div class="mt-12">
    <p class="text-sm text-center text-white">
        <span class="font-bold">What's next?</span>
        <br>
        <span>Once you have obtained the MARiiCas-approved QR code, please log back into this site and scan the QR
            code.</span>
        <br>
        <br>
        <span>Once your QR code has been verified, you will receive a status update via WhatsApp and the Blueshark
            App
        </span>
    </p>
</div>
<div id="qr-reader-results"></div>
</div>
