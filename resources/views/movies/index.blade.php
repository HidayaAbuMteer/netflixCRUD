<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Netflix </title>
    <style>
        .button {
            background-color: gray;
            border: none;
            color: white;
            padding: 15px 10px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            float: right;
            cursor: pointer;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }
    </style>
</head>

<body>
    <h1>All Movies</h1>

    <a href="{{ route('movies.create') }}" class="button">Add New Movie</a>

    <table style="width:100%">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Genre</th>
            <th>Actions</th>
        </tr>
        @if (isset($movies) and !empty($movies))
            @foreach ($movies as $movie)
                <tr>
                    <td>{{ $movie->id }}</td>
                    <td>{{ $movie->movie_name }}</td>
                    <td>{{ $movie->movie_description }}</td>
                    <td>{{ $movie->movie_gener }}</td>
                    <td>
                        <a href="{{ route('movies.edit', $movie->id) }}" class="button">Edit</a>

                        <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        @endif
    </table>
</body>

</html>
