<head>
    <script src="https://cdn.tailwindcss.com"></script>
    @if(route('actors.index'))
        <title>Actors List</title>
    @elseif(route('actors.create'))
        <title>Create Actor</title>
    @endif
</head>