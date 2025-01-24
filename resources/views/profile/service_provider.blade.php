<form action="{{ route('profile.complete.store') }}" method="POST">
    @csrf
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="service_type" placeholder="Service Type" required>
    <textarea name="service_description" placeholder="Service Description" required></textarea>
    <input type="text" name="service_location" placeholder="Service Location" required>
    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <button type="submit">Complete Profile</button>
</form>
