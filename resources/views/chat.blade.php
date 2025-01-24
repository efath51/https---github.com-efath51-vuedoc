<x-app-layout>
    <div class="flex h-auto items-start justify-start bg-gray-800">

        {{-- selected user --}}
        <div class="w-1/2" id="selected_user_div">

            {{-- user details --}}
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-md">
                <h5 class="mb-4 text-center text-lg font-semibold text-gray-800">Service Details</h5>
                <ul class="space-y-2 text-gray-700">
                    <li>
                        <span class="font-normal">Name: <strong id="user_name"></strong></span>
                    </li>
                    <li>
                        <span class="font-normal">Service Type:<strong id="user_service_type"></strong></span>
                    </li>
                    <li>
                        <span class="font-normal">Location:<strong id="user_location"></strong></span>
                    </li>
                    <li>
                        <span class="font-normal">Phone:<strong id="user_phone"></strong></span>
                    </li>
                    <li>
                        <span class="font-normal">Rating:</span>
                        4.8 / 5
                    </li>
                    <li>
                        <span class="font-normal">Pricing:</span>
                        $50 - $100 per hour
                    </li>
                    <li>
                        <span class="font-normal">Total Services Done:</span>
                        152
                    </li>
                </ul>
            </div>

            <!-- Chat Section -->
            <div class="mt-3 h-full rounded-lg bg-gray-700 shadow-lg" id="selected_user_chat_box">
                <!-- Chat Body -->
                <div class="h-96 space-y-4 overflow-y-auto p-4" id="chat_box">
                    <!-- Received Message (Left) -->
                    <div class="flex items-start space-x-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-500">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div class="max-w-xs rounded-lg bg-gray-600 px-4 py-2 text-white">
                            <p>Hello! How can I assist?</p>
                        </div>
                    </div>
                    <!-- Send Message (Right) -->
                    <div class="flex items-start justify-end space-x-3">
                        <div class="max-w-xs rounded-lg bg-blue-500 px-4 py-2 text-white">

                            <p>I need my service.</p>
                        </div>
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-500">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    </div>

                </div>

                <!-- Chat Input Section -->
                <div class="border-t border-gray-500 bg-gray-600 p-4">

                    <div class="flex items-center space-x-2">
                        <div class="flex-1">
                            <x-input-label for="message" :value="__('Message')" />
                            <x-text-input id="message" name="message" type="text" class="mt-1 block w-full"
                                placeholder="Type your message here..." required />
                            <x-input-error class="mt-2" :messages="$errors->get('message')" />
                        </div>
                        <button type="button" onclick="SendMessage()"
                            class="rounded-lg bg-blue-500 px-4 py-2 text-white hover:bg-blue-600">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- user select --}}
        <div class="relative ms-4 mt-6 overflow-x-auto">
            <table class="w-full table-auto rounded-lg bg-white text-left text-sm text-gray-500 shadow-lg"
                id="user_table">
                <thead class="bg-gray-50 uppercase text-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Name</th>
                        <th scope="col" class="px-6 py-3">ID</th>
                        <th scope="col" class="px-6 py-3">Phone</th>
                        <th scope="col" class="px-6 py-3">Role</th>
                        <th scope="col" class="px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody id="tbody">

                </tbody>
            </table>
        </div>

        @include('bottom-nav')

    </div>
</x-app-layout>

<script>
    LoadUserList();
    async function LoadUserList() {
        try {
            let tableBody = $('#tbody');
            tableBody.empty(); // Clear any existing rows

            let res = await axios.get('/service-provider-list');

            // console.log(res.data);

            // Iterate through the data and create table rows
            res['data'].forEach((item) => {
                let row = `
                <tr class="bg-white border-b hover:bg-gray-100">
                    <td class="px-6 py-4">${item.name || 'N/A'}</td>
                    <td class="px-6 py-4">${item.id}</td>
                    <td class="px-6 py-4">${item.phone_number || 'N/A'}</td>
                    <td class="px-6 py-4">${item.role || 'N/A'}</td>
                    <td class="px-6 py-4">
                        <!-- Select Button -->
                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 focus:ring-4 focus:outline-none focus:ring-blue-300"
                            onclick="LoadSelectedUser(${item.id})">
                            Select
                        </button>
                        <!-- Show Button -->
                        <button
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 ml-2"
                            onclick="alert('Showing User ID: ${item.id}')">
                            Show
                        </button>
                    </td>
                </tr>
            `;
                tableBody.append(row); // Append the row to the table body
            });
        } catch (error) {
            console.log("Error fetching user data:", error);
        }
    }



    async function LoadSelectedUser(id) {


        let res = await axios.get(`/service-provider-by-id/${id}`);
        // console.log(res['data']);

        let user = res['data'];

        document.getElementById('user_name').innerText = user['full_name'];
        document.getElementById('user_location').innerText = user['service_location'];
        document.getElementById('user_service_type').innerText = user['service_type'];
        document.getElementById('user_phone').innerText = user['phone_number'];


        let receiver_id = id;
        let msg = await axios.get(`/get-message-by-receiver-id/${id}`);
        console.log(msg['data']);

        // Construct the chat body dynamically
        let chatHTML = '';

        // Sort messages by created_at timestamp
        const sortedMessages = msg['data'].sort((a, b) => new Date(a.created_at) - new Date(b.created_at));

        sortedMessages.forEach((message) => {
            // Check if the message is sent or received
            if (message.sender_id === receiver_id) {
                // Received message (Left side)
                chatHTML += `
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 bg-gray-500 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-white"></i>
            </div>
            <div class="bg-gray-600 text-white px-4 py-2 rounded-lg max-w-xs">
                <p>${message.message}</p>
            </div>
        </div>
       `;
            } else {
                // Sent message (Right side)
                chatHTML += `
        <div class="flex items-start space-x-3 justify-end">
            <div class="bg-blue-500 text-white px-4 py-2 rounded-lg max-w-xs">
                <p>${message.message}</p>
            </div>
            <div class="w-10 h-10 bg-gray-500 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-white"></i>
            </div>
        </div>
       `;
            }
        });

        // Render the chat messages and input box
        document.getElementById('selected_user_chat_box').innerHTML = `
    <!-- Chat Body -->
    <div class="p-4 h-96 overflow-y-auto space-y-4" id="chat_box">
        ${chatHTML}
    </div>

    <!-- Chat Input Section -->
    <div class="p-4 bg-gray-600 border-t border-gray-500">
        <div class="flex items-center space-x-2">
            <div class="flex-1">
                <x-input-label for="message" :value="__('Message')" />
                <x-text-input id="message" name="message" type="text" class="mt-1 block w-full" placeholder="Type your message here..." required />
                <x-input-error class="mt-2" :messages="$errors->get('message')" />
            </div>
            <button type="button" onclick="SendMessage(${receiver_id})" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
`;

    }

    async function SendMessage(receiver_id) {
        try {
            // let receiver_id= receiver_id;
            let message = document.getElementById('message').value;

            let formData = new FormData();
            formData.append('receiver_id', receiver_id);
            formData.append('message', message);

            let res = await axios.post('/message-create', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });
            if (res.status === 200) {
                await LoadSelectedUser(receiver_id);
                // alert('Message Send');
            } else {
                // alert('Not Created');
            }
        } catch (error) {
            // errorToast('Something went wrong: ' + error.message);
            console.log(error.message);
        }
    }
</script>
