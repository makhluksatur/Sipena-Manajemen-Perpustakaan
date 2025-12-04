<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    @include('layouts.navigation')

    <main>
        {{ $slot }}
    </main>
    
    <script>
        function markNotificationsAsRead() {
            fetch("{{ route('notifications.markRead') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
            })
            .then(res => res.json())
            .then(data => {
                console.log("Notifikasi dibaca:", data);
            });
        }
    </script>
    
</body>
</html>