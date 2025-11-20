<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Add Movie</title>
</head>

<body>
    <h1>Add New Movie</h1>

    <form action="{{ route('movies.store') }}" method="POST">
        @csrf
        <label>Name:</label><br>
        <input type="text" name="movie_name"><br><br>

        <label>Description:</label><br>
        <textarea name="movie_description"></textarea><br><br>

        <label>Genre:</label><br>
        <input type="text" name="movie_gener"><br><br>

        <button type="submit">Add Movie</button>
    </form>
</body>

</html>
