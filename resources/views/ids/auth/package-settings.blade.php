</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }} | Settings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/css/intlTelInput.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#0B0506]">
    <div class="flex flex-col items-center p-2 md:p-6">
        <h1 class="my-4 text-center text-xl font-bold text-white md:text-3xl">IDS Package Settings</h1>
        <div class="h-full w-full max-w-4xl rounded-lg bg-[#141414] p-8 shadow-lg">
            <form action="{{ route('package_settings.store') }}" id="package-settings-form" method="POST"
                enctype="multipart/form-data" autocomplete="nope" class="grid grid-cols-3 gap-4 md:gap-6">
                @csrf
                @if (session('message'))
                    <div class="relative mb-4 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
                        role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                @endif
                <h1 class="col-span-full text-lg font-bold text-white">Global</h1>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_background_color" class="mb-2 block text-sm text-white">Background
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_background_color" name="auth_background_color"
                            value="{{ $page_settings['auth_background_color'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_background_color"
                            default="{{ config('ids-login.ids_auth_page.auth_background_color') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_background_color']) != strtoupper(config('ids-login.ids_auth_page.auth_background_color')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_color_theme" class="mb-2 block text-sm text-white">Accent
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_color_theme" name="auth_color_theme"
                            value="{{ $page_settings['auth_color_theme'] }}" accept="image/*"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_color_theme"
                            default="{{ config('ids-login.ids_auth_page.auth_color_theme') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_color_theme']) != strtoupper(config('ids-login.ids_auth_page.auth_color_theme')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="button_color_label" class="mb-2 block text-sm text-white">Button Label
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="button_color_label" name="button_color_label"
                            value="{{ $page_settings['button_color_label'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="button_color_label"
                            default="{{ config('ids-login.ids_auth_page.button_color_label') }}"
                            class="reset-button {{ strtoupper($page_settings['button_color_label']) != strtoupper(config('ids-login.ids_auth_page.button_color_label')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_primary_text_color" class="mb-2 block text-sm text-white">Primary
                        Text
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_primary_text_color" name="auth_primary_text_color"
                            value="{{ $page_settings['auth_primary_text_color'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_primary_text_color"
                            default="{{ config('ids-login.ids_auth_page.auth_primary_text_color') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_primary_text_color']) != strtoupper(config('ids-login.ids_auth_page.auth_primary_text_color')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_secondary_text_color" class="mb-2 block text-sm text-white">Secondary
                        Text
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_secondary_text_color" name="auth_secondary_text_color"
                            value="{{ $page_settings['auth_secondary_text_color'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_secondary_text_color"
                            default="{{ config('ids-login.ids_auth_page.auth_secondary_text_color') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_secondary_text_color']) != strtoupper(config('ids-login.ids_auth_page.auth_secondary_text_color')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_form_dark_mode" class="mb-2 block text-sm text-white">Form Dark
                        Mode</label>
                    <div class="flex items-center gap-1">
                        <div class="flex items-center justify-center gap-x-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_form_dark_mode" value="1"
                                    {{ (bool) $page_settings['auth_form_dark_mode'] ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    ON
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_form_dark_mode" value="0"
                                    {{ (bool) $page_settings['auth_form_dark_mode'] ? '' : 'checked' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    OFF
                                </div>
                            </label>
                        </div>
                        {{-- <button type="button" key="auth_form_dark_mode"
                            default="{{ config('ids-login.ids_auth_page.auth_form_dark_mode') }}"
                            class="reset-button {{ (bool) strtoupper($page_settings['auth_form_dark_mode']) != (bool) strtoupper(config('ids-login.ids_auth_page.auth_form_dark_mode')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button> --}}
                    </div>
                </div>
                <hr class="col-span-full h-1">
                <h1 class="col-span-full text-lg font-bold text-white">Page Header</h1>
                <div class="col-span-full md:col-span-2">
                    <label for="auth_logo" class="mb-2 block text-sm text-white">Logo</label>
                    <input type="file" id="auth_logo" name="auth_logo"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                </div>
                <div></div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_logo_width" class="mb-2 block text-sm text-white">Logo Width
                        (%)</label>
                    <input type="number" min="1" id="auth_logo_width" name="auth_logo_width"
                        value="{{ $page_settings['auth_logo_width'] }}"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                        placeholder="Logo Width">
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_logo_height" class="mb-2 block text-sm text-white">Logo Height
                        (%)</label>
                    <input type="number" min="1" id="auth_logo_height" name="auth_logo_height"
                        value="{{ $page_settings['auth_logo_height'] }}"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                        placeholder="Logo Height">
                </div>
                <div></div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_show_logo" class="mb-2 block text-sm text-white">Show Logo</label>
                    <div class="flex items-center gap-1">
                        <div class="flex items-center justify-center gap-x-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_show_logo" value="1"
                                    {{ (bool) $page_settings['auth_show_logo'] ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    ON
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_show_logo" value="0"
                                    {{ (bool) $page_settings['auth_show_logo'] ? '' : 'checked' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    OFF
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_secondary_text_color" class="mb-2 block text-sm text-white">Header
                        Alignment</label>
                    <div class="flex items-center gap-1">
                        <div class="flex flex-wrap items-center gap-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_header_alignment" type="radio" class="peer sr-only"
                                    name="auth_header_alignment" value="start"
                                    {{ $page_settings['auth_header_alignment'] == 'start' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Left
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_header_alignment"
                                    value="center"
                                    {{ $page_settings['auth_header_alignment'] == 'center' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Center
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_header_alignment"
                                    value="end"
                                    {{ $page_settings['auth_header_alignment'] == 'end' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Right
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_header_alignment"
                                    value="between"
                                    {{ $page_settings['auth_header_alignment'] == 'between' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Justify
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_secondary_text_color" class="mb-2 block text-sm text-white">Header
                        Direction</label>
                    <div class="flex items-center gap-1">
                        <div class="flex flex-wrap items-center gap-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_header_direction" type="radio" class="peer sr-only"
                                    name="auth_header_direction" value="row"
                                    {{ $page_settings['auth_header_direction'] == 'row' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Normal
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_header_direction"
                                    value="row-reverse"
                                    {{ $page_settings['auth_header_direction'] == 'row-reverse' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Reverse
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_title1" class="mb-2 block text-sm text-white">Title 1</label>
                    <input type="text" id="auth_title1" name="auth_title1"
                        value="{{ $page_settings['auth_title1'] }}"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                        placeholder="Title 1">
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_title2" class="mb-2 block text-sm text-white">Title 2</label>
                    <input type="text" id="auth_title2" name="auth_title2"
                        value="{{ $page_settings['auth_title2'] }}"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                        placeholder="Title 2">
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_subtitle" class="mb-2 block text-sm text-white">Subtitle</label>
                    <input type="text" id="auth_subtitle" name="auth_subtitle"
                        value="{{ $page_settings['auth_subtitle'] }}"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50"
                        placeholder="Subtitle">
                </div>

                <hr class="col-span-full h-1">
                <h1 class="col-span-full text-lg font-bold text-white">QR Container</h1>

                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_horizontal_alignment" class="mb-2 block text-sm text-white">QR
                        Horizontal Alignment</label>
                    <div class="flex items-center gap-1">
                        <div class="flex items-center justify-center gap-x-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_qr_horizontal_alignment" type="radio" class="peer sr-only"
                                    name="auth_qr_horizontal_alignment" value="start"
                                    {{ $page_settings['auth_qr_horizontal_alignment'] == 'start' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Left
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_qr_horizontal_alignment"
                                    value="center"
                                    {{ $page_settings['auth_qr_horizontal_alignment'] == 'center' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Center
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_qr_horizontal_alignment"
                                    value="end"
                                    {{ $page_settings['auth_qr_horizontal_alignment'] == 'end' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Right
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_vertical_alignment" class="mb-2 block text-sm text-white">QR
                        Vertical Alignment</label>
                    <div class="flex items-center gap-1">
                        <div class="flex items-center justify-center gap-x-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_qr_vertical_alignment" type="radio" class="peer sr-only"
                                    name="auth_qr_vertical_alignment" value="start"
                                    {{ $page_settings['auth_qr_vertical_alignment'] == 'start' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Top
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_qr_vertical_alignment"
                                    value="center"
                                    {{ $page_settings['auth_qr_vertical_alignment'] == 'center' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Center
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_qr_vertical_alignment"
                                    value="end"
                                    {{ $page_settings['auth_qr_vertical_alignment'] == 'end' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Bottom
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_box_color" class="mb-2 block text-sm text-white">QR Box Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_qr_box_color" name="auth_qr_box_color"
                            value="{{ $page_settings['auth_qr_box_color'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_qr_box_color"
                            default="{{ config('ids-login.ids_auth_page.auth_qr_box_color') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_qr_box_color']) != strtoupper(config('ids-login.ids_auth_page.auth_qr_box_color')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_background_type" class="mb-2 block text-sm text-white">Background
                        Type</label>
                    <div class="flex items-center gap-1">
                        <div class="flex items-center justify-center gap-x-1">
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_qr_background_type" type="radio" class="peer sr-only"
                                    name="auth_qr_background_type" value="default"
                                    {{ $page_settings['auth_qr_background_type'] == 'default' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Default
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input type="radio" class="peer sr-only" name="auth_qr_background_type"
                                    value="image"
                                    {{ $page_settings['auth_qr_background_type'] == 'image' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Image
                                </div>
                            </label>
                            <label
                                class="relative flex cursor-pointer overflow-hidden rounded-full border border-gray-200">
                                <!-- Peer input -->
                                <input id="auth_qr_background_type" type="radio" class="peer sr-only"
                                    name="auth_qr_background_type" value="color"
                                    {{ $page_settings['auth_qr_background_type'] == 'color' ? 'checked' : '' }} />
                                <div
                                    class="bg-[#1C1C1D] px-4 py-1 text-sm font-medium text-white transition-colors duration-200 peer-checked:bg-[{{ $page_settings['auth_color_theme'] }}] peer-checked:text-[{{ $page_settings['button_color_label'] }}]">
                                    Color
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_background_image" class="mb-2 block text-sm text-white">Background
                        Image</label>
                    <input type="file" id="auth_qr_background_image" name="auth_qr_background_image"
                        class="block w-full rounded-lg border border-gray-200 bg-[#1C1C1D] px-4 py-2.5 text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                </div>
                <div class="col-span-full md:col-span-1">
                    <label for="auth_qr_background_color" class="mb-2 block text-sm text-white">Background
                        Color</label>
                    <div class="flex items-center gap-1">
                        <input type="color" id="auth_qr_background_color" name="auth_qr_background_color"
                            value="{{ $page_settings['auth_qr_background_color'] }}"
                            class="inline-block w-[70%] bg-[#1C1C1D] text-sm text-gray-200 focus:border-[{{ $page_settings['auth_color_theme'] }}] focus:ring-[{{ $page_settings['auth_color_theme'] }}] disabled:pointer-events-none disabled:opacity-50">
                        <button type="button" key="auth_qr_background_color"
                            default="{{ config('ids-login.ids_auth_page.auth_qr_background_color') }}"
                            class="reset-button {{ strtoupper($page_settings['auth_qr_background_color']) != strtoupper(config('ids-login.ids_auth_page.auth_qr_background_color')) ? '' : 'hidden' }} hover:bg-[{{ $page_settings['auth_color_theme'] }}]/80 my-auto inline-block rounded bg-[{{ $page_settings['auth_color_theme'] }}] px-1.5 py-1 align-middle text-xs text-white">Reset</button>
                    </div>
                </div>
                <!-- End Form Group -->

                <div class="col-span-full my-4">
                    <button type="submit"
                        class="w-full rounded-md bg-[{{ $page_settings['auth_color_theme'] }}] p-3 text-sm text-white hover:bg-[{{ $page_settings['auth_color_theme'] }}] focus:outline-none focus:ring-2 focus:ring-[{{ $page_settings['auth_color_theme'] }}] md:text-base">
                        Save
                    </button>
                </div>

            </form>
        </div>
        <div class="mt-auto p-4 text-center text-xs text-[#3B3B3B]">
            Powered by IDS {{ get_package_version() }}
        </div>
    </div>
    </div>

    <!-- Footer -->
    <script type="module">
        import preline from 'https://cdn.jsdelivr.net/npm/preline@2.6.0/+esm';
        // You can now use Preline features in your script
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.8.2/build/js/intlTelInput.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- <script src="{{ url('ids-login/echo.js') }}"></script> --}}
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script>
        document.addEventListener('click', function(event) {
            const el = event.target;
            if (el.className.includes('reset-button')) {
                const input = document.getElementById(el.getAttribute('key'));
                input.value = el.getAttribute('default');
                el.classList.add('hidden');
                console.log(el.getAttribute('default'))
            }
        });

        document.addEventListener('change', function(event) {
            const el = event.target;

            if (el.getAttribute('type') == 'color') {
                const resetButton = document.querySelector(`button[key="${el.getAttribute('id')}"]`);
                resetButton.classList.remove('hidden');
            }
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
</body>

</html>
