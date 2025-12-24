<form method="POST" action="{{ route('profile.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="text" name="phone" placeholder="Phone">
    <input type="text" name="address" placeholder="Address">
    <input type="text" name="designation" placeholder="Designation">
    <input type="date" name="dob" placeholder="Date of Birth">
    <input id="photo" type="file" name="photo" accept="image/*" />
    <button type="submit">Save Profile</button>
</form>