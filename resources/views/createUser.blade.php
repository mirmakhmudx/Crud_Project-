<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create User</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="{{ asset('css/create-user.css') }}">
</head>

<body>

<div class="container form-container">

    <div class="form-wrapper">

        <h2 class="form-title">Add New User</h2>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-row">

                <div class="form-group col-md-6">
                    <label for="first_name">First Name</label>

                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-control"
                        placeholder="Enter first name"
                        value="{{ old('first_name') }}"
                        required
                    >
                </div>

                <div class="form-group col-md-6">
                    <label for="last_name">Last Name</label>

                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-control"
                        placeholder="Enter last name"
                        value="{{ old('last_name') }}"
                        required
                    >
                </div>

            </div>

            <div class="form-group">
                <label for="birth_date">Birth Date</label>

                <input
                    type="date"
                    id="birth_date"
                    name="birth_date"
                    class="form-control"
                    value="{{ old('birth_date') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="status">Status</label>

                <select id="status" name="status" class="form-control">
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

            <div class="form-group photo-upload">
                <label for="photo">User Photo</label>

                <div class="photo-box">
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        class="photo-input"
                        accept="image/*"
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="about">About User</label>

                <textarea
                    id="about"
                    name="about"
                    rows="4"
                    class="form-control"
                    placeholder="Write something about user"
                >{{ old('about') }}</textarea>
            </div>

            <div class="form-buttons d-flex justify-content-between">

                <a href="{{ route('users.index') }}" class="btn cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="btn create-btn">
                    Create User
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>