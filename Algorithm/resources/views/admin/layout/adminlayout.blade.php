 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Dashboard</title>
</head>

<body>

    <header class="w-full h-16 bg-blue-500 text-white flex items-center justify-between px-8 shadow-lg">

        <h1 class="text-2xl font-bold">Admin Dashboard</h1>

        <div class="flex items-center gap-4">
            <input
                type="text"
                placeholder="Search"
                class="px-3 py-2 rounded-lg text-black">
            
        </div>

    </header>

   
    <div class="flex">

        
        <aside class="w-64 bg-blue-900 text-white">

            <div class="text-center py-6 text-2xl font-bold border-b border-blue-700">
                Menu
            </div>

            <nav class="p-4 space-y-2">

                <a href="#" class="block p-3 rounded hover:bg-blue-700">
                    Dashboard
                </a>

                <a href="#" class="block p-3 rounded hover:bg-blue-700">
                    Users
                </a>

                <a href="#" class="block p-3 rounded hover:bg-blue-700">
                    Products
                </a>

                <a href="#" class="block p-3 rounded hover:bg-blue-700">
                    Reports
                </a>

                <a href="#" class="block p-3 rounded hover:bg-blue-700">
                    About Us
                </a>

            </nav>

        </aside>
        <div>
            @yield('content')

        </div>

    </div>

</body>
</html