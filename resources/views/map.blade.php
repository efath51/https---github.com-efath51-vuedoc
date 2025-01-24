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
    <div id="userModal" tabindex="-1" aria-hidden="true" class="fixed inset-0 z-50 flex items-center justify-center hidden p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-800">
                <!-- Modal Header -->
                <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-700">
                    <h3 id="modalUserName" class="text-xl font-semibold text-gray-900 dark:text-white"></h3>
                    <button type="button" id="closeModal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <p id="modalUserDetails" class="text-sm text-gray-700 dark:text-gray-400"></p>
                    <button id="contactButton" class="w-full px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded-lg dark:bg-blue-500 dark:hover:bg-blue-600">
                        Contact
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Drawer for User Contact -->
    <div id="userDrawer" tabindex="-1" aria-labelledby="drawer-label" class="fixed top-0 left-0 z-40 h-screen p-4 overflow-y-auto bg-white w-96 dark:bg-gray-800 hidden">
        <h5 id="drawer-label" class="inline-flex items-center mb-4 text-base font-semibold text-gray-500 dark:text-gray-400">
            <svg class="w-4 h-4 mr-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 1 1 1 1v4h1a1 1 0 1 1 0 2Z"/>
            </svg>
            Contact User
        </h5>
        <button type="button" id="closeDrawer" class="absolute top-2.5 right-2.5 p-1.5 text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 dark:hover:bg-gray-600 dark:hover:text-white">
            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

        const loggedInUsers = @json($loggedInUsers);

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
            document.getElementById('modalUserName').textContent = user.name;
            document.getElementById('modalUserDetails').innerHTML = `
                <p><strong>Latitude:</strong> ${user.latitude}</p>
                <p><strong>Longitude:</strong> ${user.longitude}</p>
                <p>Additional details about the user go here...</p>
            `;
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
            if (user.latitude && user.longitude) {
                L.marker([user.latitude, user.longitude])
                    .addTo(map)
                    .bindTooltip(user.name, { permanent: true, direction: 'top', offset: [0, -10] })
                    .on('click', () => showModal(user));
            }
        });
    </script>

    @include('bottom-nav')
</x-app-layout>
