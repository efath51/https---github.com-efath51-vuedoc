<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-md sm:px-6 lg:px-8">
            @if (!Auth::user()->profile_completed)
                <div class="rounded-lg bg-yellow-100 p-4 text-gray-800 dark:bg-yellow-500 dark:text-gray-200 sm:p-8">
                    <h3 class="text-lg font-medium">Profile Incomplete</h3>
                    <p>Please complete your profile by filling out the necessary information.</p>
                    <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline">Complete Profile</a>
                </div>
            @endif

        </div>
    </div>
    <div class="py-6">
        <div class="mx-auto max-w-xl sm:px-6 lg:px-8">

            <div class="w-full md:w-1/2 lg:w-1/4">
                <div
                    class="group my-4 flex flex-col overflow-hidden rounded-xl bg-green-400 px-6 py-10 shadow-lg duration-300 hover:bg-gradient-to-br hover:from-purple-400 hover:via-blue-400 hover:to-blue-500 hover:shadow-2xl">
                    <h1
                        class="mb-3 mt-12 text-3xl font-bold text-white group-hover:text-gray-50 sm:text-4xl xl:text-5xl">
                        Good!
                    </h1>
                    <div class="flex flex-row text-center text-white group-hover:text-gray-200">
                        @if (Auth::user()->role === 'consumer')
                            <p class="text-xl font-bold">
                                There are {{ $activeUsersCount  }} Potential Service Providers Nearby!!!
                            </p>
                        @else
                            <p class="text-xl font-bold">
                                There are {{ $activeUsersCount  }} Potential Customers Nearby!!!
                            </p>
                        @endif
                    </div>
                </div>

                <div
                    class="w-full rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="sm:hidden">
                        <label for="tabs" class="sr-only">Select tab</label>
                        <select id="tabs"
                            class="block w-full rounded-t-lg border-0 border-b border-gray-200 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500">
                            <option>Statistics</option>
                            <option>Services</option>

                        </select>
                    </div>
                    <ul class="hidden divide-x divide-gray-200 rounded-lg text-center text-sm font-medium text-gray-500 dark:divide-gray-600 dark:text-gray-400 sm:flex rtl:divide-x-reverse"
                        id="fullWidthTab" data-tabs-toggle="#fullWidthTabContent" role="tablist">
                        <li class="w-full">
                            <button id="stats-tab" data-tabs-target="#stats" type="button" role="tab"
                                aria-controls="stats" aria-selected="true"
                                class="inline-block w-full rounded-ss-lg bg-gray-50 p-4 hover:bg-gray-100 focus:outline-none dark:bg-gray-700 dark:hover:bg-gray-600">Statistics</button>
                        </li>
                        <li class="w-full">
                            <button id="about-tab" data-tabs-target="#about" type="button" role="tab"
                                aria-controls="about" aria-selected="false"
                                class="inline-block w-full bg-gray-50 p-4 hover:bg-gray-100 focus:outline-none dark:bg-gray-700 dark:hover:bg-gray-600">Services</button>
                        </li>

                    </ul>
                    <div id="fullWidthTabContent" class="border-t border-gray-200 dark:border-gray-600">
                        <div class="hidden rounded-lg bg-white p-4 dark:bg-gray-800 md:p-8" id="stats"
                            role="tabpanel" aria-labelledby="stats-tab">
                            @if (Auth::user()->role === 'service_provider' && $stats)
                            <dl
                                class="mx-auto grid max-w-screen-xl grid-cols-2 gap-8 p-4 text-gray-900 dark:text-white sm:grid-cols-3 sm:p-8 xl:grid-cols-6">
                                <div class="flex flex-col items-center justify-center">
                                    <dt class="mb-2 text-3xl font-extrabold">{{ $stats->jobs_done }}</dt>
                                    <dd class="text-gray-500 dark:text-gray-400">Jobs Done</dd>
                                </div>
                                <div class="flex flex-col items-center justify-center">
                                    <dt class="mb-2 text-3xl font-extrabold">{{ $stats->average_rating }}</dt>
                                    <dd class="text-gray-500 dark:text-gray-400">Rating</dd>
                                </div>
                                <div class="flex flex-col items-center justify-center">
                                    <dt class="mb-2 text-3xl font-extrabold">${{ number_format($stats->total_earned, 2) }}</dt>
                                    <dd class="text-gray-500 dark:text-gray-400">Earned</dd>
                                </div>
                                <div class="flex flex-col items-center justify-center">
                                    <dt class="mb-2 text-3xl font-extrabold">{{ $stats->jobs_failed }}</dt>
                                    <dd class="text-gray-500 dark:text-gray-400">Jobs Failed</dd>
                                </div>
                                <div class="flex flex-col items-center justify-center">
                                    <dt class="mb-2 text-3xl font-extrabold">{{ $stats->acceptance_rate }}%</dt>
                                    <dd class="text-gray-500 dark:text-gray-400">Acceptance Rate</dd>
                                </div>
                            </dl>
                        @endif
                        </div>
                        <div class="hidden rounded-lg bg-white p-4 dark:bg-gray-800 md:p-8" id="about"
                            role="tabpanel" aria-labelledby="about-tab">
                            <h2 class="mb-5 text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white">We
                                invest
                                in the
                                world’s potential</h2>

                        </div>

                    </div>
                </div>
            </div>
        </div>
        @include('bottom-nav')

</x-app-layout>
