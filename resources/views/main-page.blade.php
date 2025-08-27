<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Export Excel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="flex flex-col items-center justify-center h-screen bg-gray-100 ">
        <div class="text-center">
            <h1 class="text-2x1 font-semibold mb-6 text-gray-700">Export Disini</h1>
        </div>

        <a href="{{ route('downloads') }}">
            <button class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 hover:scale-105 transform transition duration-200">
                Export Excel
            </button>
        </a>
    </div>
</body>
</html>