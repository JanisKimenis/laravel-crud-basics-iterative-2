<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-navigation></x-navigation>

    <main>
        <h1>Products</h1>
        <hr>

        @if (session('success'))
            <div class="notification notification-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="notification notification-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
