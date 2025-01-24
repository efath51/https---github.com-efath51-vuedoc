<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Services') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-full sm:px-6 lg:px-8">
            <div class="overflow-hidden shadow-sm sm:rounded-lg">
                <div class="mb-4 rounded-lg bg-gray-100 p-4 shadow-md">
                    <h3 class="text-lg font-semibold text-gray-700">Logged-In Users debug:</h3>
                    <ul class="list-inside list-disc text-gray-600">
                        @forelse ($loggedInUsers as $user)
                            <li>{{ $user->name }}</li>
                        @empty
                            <li>No users currently logged in.</li>
                        @endforelse
                    </ul>
                </div>
                <div id="map" class="h-96"></div>
            </div>
        </div>
    </div>

    <!-- Modal for User Details -->
    <div id="userModal" tabindex="-1" aria-hidden="true"
        class="fixed inset-0 z-50 flex hidden h-[calc(100%-1rem)] max-h-full items-center justify-center overflow-y-auto overflow-x-hidden p-4 md:inset-0">
        <div class="relative max-h-full w-full max-w-3xl"> <!-- Set max width to 3xl for a bigger modal -->
            <div class="relative rounded-lg bg-white shadow dark:bg-gray-800">
                <!-- Modal Header -->
                <div class="flex items-start justify-between rounded-t border-b p-4 dark:border-gray-700">
                    <h3 id="modalUserName" class="text-2xl font-semibold text-gray-900 dark:text-white"></h3>
                    <button type="button" id="closeModal"
                        class="ml-auto inline-flex items-center rounded-lg bg-transparent p-1.5 text-sm text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="space-y-4 p-6">
                    <p id="modalUserDetails" class="text-sm text-gray-700 dark:text-gray-400">
                        <!-- Dynamically populated user details -->
                    </p>

                    <button id="contactButton"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600">
                        Contact
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Drawer for User Contact -->
    <div id="userDrawer" tabindex="-1" aria-labelledby="drawer-label"
        class="fixed left-0 top-0 z-40 hidden h-screen w-96 overflow-y-auto bg-white p-4 dark:bg-gray-800">
        <h5 id="drawer-label"
            class="mb-4 inline-flex items-center text-base font-semibold text-gray-500 dark:text-gray-400">
            <svg class="mr-2.5 h-4 w-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 1 1 1 1v4h1a1 1 0 1 1 0 2Z" />
            </svg>
            Contact User
        </h5>
        <button type="button" id="closeDrawer"
            class="absolute right-2.5 top-2.5 rounded-lg bg-transparent p-1.5 text-gray-400 hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-600 dark:hover:text-white">
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            <span class="sr-only">Close drawer</span>
        </button>
        <div id="drawerContent" class="mt-4"></div>
    </div>

    <!-- Leaflet Map Script -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        const map = L.map('map');
        const defaultLocation = [51.505, -0.09]; // Default to London if geolocation fails
        const defaultZoom = 13;

        // Set default view
        map.setView(defaultLocation, defaultZoom);

        // Add OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const loggedInUsers = @json(
            $loggedInUsers->map(function ($user) {
                return array_merge($user->toArray(), ['service_provider' => $user->serviceProvider]);
            }));

        const userModal = document.getElementById('userModal');
        const userDrawer = document.getElementById('userDrawer');

        // Geolocation: Center map near user's location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;

                    // Center the map on user's location
                    map.setView([userLat, userLng], defaultZoom);

                    // Add a marker for the user
                    L.marker([userLat, userLng])
                        .addTo(map)
                        .bindPopup('You are here.')
                        .openPopup();
                },
                () => {
                    console.error('Unable to retrieve location. Using default location.');
                }
            );
        } else {
            console.error('Geolocation is not supported. Using default location.');
        }

        // Show modal
        const showModal = (user) => {
            // Check if service_provider data exists
            if (!user.service_provider) {
                console.error('Service provider details are missing for this user.');
                return;
            }

            const provider = user.service_provider;

            // Populate the modal header with the service provider's name
            document.getElementById('modalUserName').textContent = provider.full_name;

            // Populate the modal body with all service provider details
            document.getElementById('modalUserDetails').innerHTML = `
        <p><strong>ID:</strong> ${provider.id}</p>
        <p><strong>User ID:</strong> ${provider.user_id}</p>
        <p><strong>Full Name:</strong> ${provider.full_name}</p>
        <p><strong>Service Type:</strong> ${provider.service_type}</p>
        <p><strong>Service Description:</strong> ${provider.service_description || 'N/A'}</p>
        <p><strong>Service Location:</strong> ${provider.service_location}</p>
        <p><strong>Phone Number:</strong> ${provider.phone_number}</p>
        <p><strong>Starting Price:</strong> $${provider.starting_price || 'N/A'}</p>
        <p><strong>Per Hour Charge:</strong> $${provider.per_hour_charge || 'N/A'}</p>
        <p><strong>Is Per Hour:</strong> ${provider.is_per_hour ? 'Yes' : 'No'}</p>
        <p><strong>Created At:</strong> ${provider.created_at}</p>
        <p><strong>Updated At:</strong> ${provider.updated_at}</p>
    `;

            // Show the modal
            userModal.classList.remove('hidden');
        };


        // Show drawer
        const showDrawer = (user) => {
            document.getElementById('drawerContent').innerHTML = `
                <h2 class="text-xl font-semibold">${user.name}</h2>
                <p><strong>Latitude:</strong> ${user.latitude}</p>
                <p><strong>Longitude:</strong> ${user.longitude}</p>
                <p>Add more user details here...</p>
            `;
            userDrawer.classList.remove('hidden');
        };

        // Event for the "Contact" button in the modal
        document.getElementById('contactButton').addEventListener('click', () => {
            userModal.classList.add('hidden'); // Close modal
            showDrawer(); // Show drawer
        });

        // Hide modal
        document.getElementById('closeModal').addEventListener('click', () => {
            userModal.classList.add('hidden');
        });

        // Hide drawer
        document.getElementById('closeDrawer').addEventListener('click', () => {
            userDrawer.classList.add('hidden');
        });

        // Add markers for logged-in users
        loggedInUsers.forEach(user => {
            // Check if user has latitude and longitude directly
            if (user.latitude && user.longitude) {
                L.marker([user.latitude, user.longitude])
                    .addTo(map)
                    .bindTooltip(user.name || user.full_name, { // Ensure tooltip works with name or full_name
                        permanent: true,
                        direction: 'top',
                        offset: [0, -10]
                    })
                    .on('click', () => showModal(user)); // Pass user details to showModal function
            }
            // Check if the user has a service_provider relationship with latitude and longitude
            else if (user.service_provider && user.service_provider.latitude && user.service_provider.longitude) {
                const provider = user.service_provider;
                L.marker([provider.latitude, provider.longitude])
                    .addTo(map)
                    .bindTooltip(provider.full_name, {
                        permanent: true,
                        direction: 'top',
                        offset: [0, -10]
                    })
                    .on('click', () => showModal(user)); // Pass user details to showModal function
            }
        });
    </script>

    @include('bottom-nav')
</x-app-layout>
