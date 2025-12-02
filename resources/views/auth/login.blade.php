<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laundry | Login Page</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="max-w-1/4 sm:max-w-2/4 lg:max-w-1/4 mx-auto h-screen flex justify-center items-center ">



    <div
        class="w-full mt-7 bg-white border border-gray-200 rounded-xl shadow-2xs dark:bg-neutral-900 dark:border-neutral-700">
        <div class="p-4 sm:p-7">
            <div class="text-center">
                <h1 class="block text-2xl font-bold text-gray-800 dark:text-white">Sign in</h1>
                <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">
                    Don't have an account yet?
                    <a class="text-blue-600 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium dark:text-blue-500"
                        href={{ route('register') }}>
                        Sign up here
                    </a>
                </p>
            </div>

            <div class="mt-8">
                @if (session('success'))
                <div class="mb-5 mt-2 bg-teal-100 border border-teal-200 text-sm text-teal-800 rounded-lg p-4 dark:bg-teal-800/10 dark:border-teal-900 dark:text-teal-500"
                    role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
                    <span id="hs-soft-color-success-label" class="font-bold">Success</span> {{ session('success') }}
                </div>
                @endif

               @if (session('error'))
                <div class="mb-5 mt-2 bg-red-100 border border-red-200 text-sm text-red-800 rounded-lg p-4 dark:bg-red-800/10 dark:border-red-900 dark:text-red-500"
                    role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
                    <span id="hs-soft-color-success-label" class="font-bold">Error</span> {{ session('error') }}
                </div>
                @endif

                

                <!-- Form -->
                <form action={{ route('login.auth') }} method="POST">
                    @csrf
                    <div class="grid gap-y-4">
                        <!-- Form Group -->
                        <div>
                            <label for="email" class="block text-sm mb-2 dark:text-white">Email address</label>
                            <div class="relative">
                                <input type="email" id="email" name="email" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600 
                                    @error('email')
                                        border-red-500
                                    @enderror " value="{{ old('email') }}" required aria-describedby="email-error"
                                    required>
                                <div class="hidden absolute inset-y-0 end-0 pointer-events-none pe-3">
                                    <svg class="size-5 text-red-500" width="16" height="16" fill="currentColor"
                                        viewBox="0 0 16 16" aria-hidden="true">
                                        <path
                                            d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8 4a.905.905 0 0 0-.9.995l.35 3.507a.552.552 0 0 0 1.1 0l.35-3.507A.905.905 0 0 0 8 4zm.002 6a1 1 0 1 0 0 2 1 1 0 0 0 0-2z" />
                                    </svg>
                                </div>
                            </div>
                            @error('email')
                            <p class="text-xs text-red-600 mt-2" id="email-error">{{ $message }}</p>
                            @enderror

                        </div>
                        <!-- End Form Group -->

                        <!-- Form Group -->

                        <div>
                            <div>
                                <label for="password" class="block text-sm mb-2 dark:text-white">Password</label>
                                <div class="relative">
                                    <input value="{{ old('password') }}" type="password" id="password" name="password"
                                        class="py-2.5 sm:py-3 px-4 pe-11 block w-full border-gray-200 rounded-lg sm:text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600 
                                        @error('password')
                                            border-red-500
                                        @enderror" placeholder="xxxxxx" required>
                                    {{-- nanti belajar lagi buat yg hide show pass --}}

                                    <!-- Icon -->
                                    <div class="absolute inset-y-0 end-0 flex items-center cursor-pointer z-20 pe-4"
                                        id="toggle-password">

                                        <div class="hs-tooltip" id="hs-password-tooltip">
                                            <svg id="passwordhide"
                                                class="shrink-0 size-6 text-gray-700 dark:text-neutral-500"
                                                xmlns="http://www.w3.org/2000/svg" width="512" height="512"
                                                viewBox="0 0 512 512">
                                                <path fill="currentColor"
                                                    d="M432 448a15.92 15.92 0 0 1-11.31-4.69l-352-352a16 16 0 0 1 22.62-22.62l352 352A16 16 0 0 1 432 448M248 315.85l-51.79-51.79a2 2 0 0 0-3.39 1.69a64.11 64.11 0 0 0 53.49 53.49a2 2 0 0 0 1.69-3.39m16-119.7L315.87 248a2 2 0 0 0 3.4-1.69a64.13 64.13 0 0 0-53.55-53.55a2 2 0 0 0-1.72 3.39" />
                                                <path fill="currentColor"
                                                    d="M491 273.36a32.2 32.2 0 0 0-.1-34.76c-26.46-40.92-60.79-75.68-99.27-100.53C349 110.55 302 96 255.68 96a226.5 226.5 0 0 0-71.82 11.79a4 4 0 0 0-1.56 6.63l47.24 47.24a4 4 0 0 0 3.82 1.05a96 96 0 0 1 116 116a4 4 0 0 0 1.05 3.81l67.95 68a4 4 0 0 0 5.4.24a343.8 343.8 0 0 0 67.24-77.4M256 352a96 96 0 0 1-93.3-118.63a4 4 0 0 0-1.05-3.81l-66.84-66.87a4 4 0 0 0-5.41-.23c-24.39 20.81-47 46.13-67.67 75.72a31.92 31.92 0 0 0-.64 35.54c26.41 41.33 60.39 76.14 98.28 100.65C162.06 402 207.92 416 255.68 416a238.2 238.2 0 0 0 72.64-11.55a4 4 0 0 0 1.61-6.64l-47.47-47.46a4 4 0 0 0-3.81-1.05A96 96 0 0 1 256 352" />
                                            </svg>
                                            <svg id="passwordshow"
                                                class="hidden shrink-0 size-6 text-gray-700 dark:text-neutral-500"
                                                xmlns="http://www.w3.org/2000/svg" width="512" height="512"
                                                viewBox="0 0 512 512">
                                                <path fill="currentColor"
                                                    d="M0 226v32c128 192 384 192 512 0v-32C384 34 128 34 0 226m256 144c-70.7 0-128-57.3-128-128s57.3-128 128-128s128 57.3 128 128s-57.3 128-128 128m0-200c0-8.3 1.7-16.1 4.3-23.6c-1.5-.1-2.8-.4-4.3-.4c-53 0-96 43-96 96s43 96 96 96s96-43 96-96c0-1.5-.4-2.8-.4-4.3c-7.4 2.6-15.3 4.3-23.6 4.3c-39.8 0-72-32.2-72-72" />
                                            </svg>
                                            <span
                                                class="hs-tooltip-content hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-xs font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700"
                                                role="tooltip" id="tooltip-name">
                                                Show
                                            </span>
                                        </div>

                                    </div>
                                </div>
                                @error('password')
                                <p class="text-xs text-red-600 mt-2" id="password-error">{{ $message }}
                                </p>
                                @enderror
                            </div>




                        </div>
                        <!-- End Form Group -->

                        <!-- Checkbox -->
                        <div class="flex items-center">
                            <div class="flex">
                                <input id="remember-me" name="remember-me" type="checkbox"
                                    class="shrink-0 mt-0.5 border-gray-200 rounded-sm text-blue-600 focus:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                            </div>
                            <div class="ms-3">
                                <label for="remember-me" class="text-sm dark:text-white">Remember me</label>
                            </div>
                        </div>
                        <!-- End Checkbox -->

                        <button type="submit"
                            class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">Sign
                            in</button>
                    </div>
                </form>
                <!-- End Form -->
            </div>
        </div>
    </div>


    @livewireScripts
    <script>
        const showHidePassword = document.getElementById('toggle-password');
        
        showHidePassword.addEventListener('click', function(){
            const password = document.getElementById('password'); 
            const tooltipName = document.getElementById('tooltip-name')
            const type = password.getAttribute('type');
            const iconShow = document.getElementById('passwordshow');
            const iconHide = document.getElementById('passwordhide');
            if(type == 'password') {
                password.setAttribute('type', 'text');
                tooltipName.innerHTML = 'Hide';
                iconShow.classList.remove('hidden');
                iconHide.classList.add('hidden');
            } else {
                password.setAttribute('type', 'password');
                tooltipName.innerHTML = 'Show';
                iconShow.classList.add('hidden');
                iconHide.classList.remove('hidden');
            }
        })
    </script>
</body>

</html>