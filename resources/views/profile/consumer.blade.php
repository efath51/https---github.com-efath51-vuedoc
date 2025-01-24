<form action="{{ route('profile.complete.store') }}" method="POST">
    @csrf
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="phone_number" placeholder="Phone Number" required>
    <button type="submit">Complete Profile</button>
</form>
