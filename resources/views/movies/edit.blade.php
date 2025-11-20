<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Movie</title>
</head>

<body>
    <form action="{{ route('movies.update', $movie->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Name:</label><br>
        <input type="text" name="movie_name" value="{{ $movie->movie_name }}"><br><br>

        <label>Description:</label><br>
        <textarea name="movie_description">{{ $movie->movie_description }}</textarea><br><br>

        <label>Genre:</label><br>
        <input type="text" name="movie_gener" value="{{ $movie->movie_gener }}"><br><br>

        <button type="submit">Update Movie</button>
    </form>
</body>

</html>
