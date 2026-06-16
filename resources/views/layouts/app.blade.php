<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VAT Invoicing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-white shadow mb-6">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap gap-4 items-center justify-between">
        <span class="font-bold text-lg text-gray-800">VAT Invoicing</span>
        <div class="flex flex-wrap gap-3 text-sm">
            <a href="{{ route('invoices.index') }}" class="text-gray-600 hover:text-gray-900">Invoices</a>
            <a href="{{ route('buyers.index') }}" class="text-gray-600 hover:text-gray-900">Buyers</a>
            <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-gray-900">Reports</a>
            <a href="{{ route('settings.edit') }}" class="text-gray-600 hover:text-gray-900">Company</a>
            <a href="{{ route('vat.edit') }}" class="text-gray-600 hover:text-gray-900">VAT Rate</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="text-red-500 hover:text-red-700">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 pb-10">
    @if(session('success'))
        <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif
    @yield('content')
</div>

</body>
</html>