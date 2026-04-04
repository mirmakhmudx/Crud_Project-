<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
</head>

<body>

<div class="container user-container">

    <div class="table-wrapper">

        <div class="table-header d-flex justify-content-between align-items-center">
            <h2 class="title">User Management</h2>

            <a href="{{ route('users.create') }}" class="btn add-user-btn">
                <i class="material-icons">person_add</i>
                Add User
            </a>
        </div>

        <table class="table table-hover user-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Birth Date</th>
                    <th>Status</th>
                    <th width="120">Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)
                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="user-info">
                            <img
                                src="{{ asset('storage/' . $user->photo) }}"
                                alt="User Photo"
                                class="avatar"
                            >
                            {{ $user->first_name }}
                        </td>

                        <td>{{$user->getAge()}}</td>
                        <td class="status {{ $user->status }}">
                            • {{ ucfirst($user->status) }}
                        </td>

                        <td class="actions">

                            <a href="{{ route('users.edit', $user->id) }}" class="edit-btn">
                                <i class="material-icons edit-icon">edit</i>
                            </a>

                            <form
                                action="{{ route('users.destroy', $user->id) }}"
                                method="POST"
                                class="d-inline"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this user?')"
                                >
                                    <i class="material-icons delete-icon">delete</i>
                                </button>

                            </form>

                        </td>

                    </tr>
                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No users found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
