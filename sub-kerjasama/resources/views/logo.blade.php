<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Image</title>
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>

<body>
    <form action="{{ route('updateLogo') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="search">Search:</label>
            <input type="text" id="search" onkeyup="filterOptions()" placeholder="Type to search...">
        </div>
        <div>
            <label for="id">Select data to update:</label>
            <select name="id" id="id" required>
                <option value="">Select an item</option>
                @foreach ($dataWithoutImages as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="image">Upload Image:</label>
            <input type="file" name="image" id="image" required>
        </div>
        <button type="submit">Update Image</button>
    </form>
    <script>
        function filterOptions() {
            var input, filter, select, options, option, i;
            input = document.getElementById('search');
            filter = input.value.toUpperCase();
            select = document.getElementById('id');
            options = select.getElementsByTagName('option');

            for (i = 0; i < options.length; i++) {
                option = options[i];
                if (option.text.toUpperCase().indexOf(filter) > -1) {
                    option.classList.remove('hidden');
                } else {
                    option.classList.add('hidden');
                }
            }
        }
    </script>
</body>

</html>
