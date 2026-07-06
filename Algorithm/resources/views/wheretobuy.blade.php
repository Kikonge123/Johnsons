

<html>
<head> 
    <meta charset="UTF-8">
    <meta name="viewport"content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="./src/output.css"rel="stylesheet">
    <title>yyyy</title>
</head>
<body>
<div class="bg-blue-600 h-10  text-white font-bold text-shadow-amber-700">
    <div class="flex justify-end items-center h-10 px-10 mx-auto space-x-4">
        <a href=""> Email Signup & Reward

        </a>
        <a href=""> Language</a>

    </div>
</div>
<header class=" bg-white px-10 py-5 ">
    <div class="flex justify-between items-center px-8 h-15 mx-auto space-x-4 capitalize text-sm font-bold">
        <nav>
            <ul class="flex flex-row space-x-6 h-10 py-9 px-10 mx-auto">
                    <li><a   href=""><img src="/images/logo.png" alt="logo" class="h-11"></a></li>
                    <li><a href="">products</a></li>
                    <li><a href="">Baby tips</a></li>
                    <li><a href="">About us</a></li>
                </ul>
            </nav>
            <div class="flex flex-row space-x-7 h-10 px-10 mx-auto">
            <div><button>search</button></div>
    <div class="px-5 bg-blue-600  rounded-2xl py-3"> <button class="text-white rounded-2xl"> Where to buy </button></div>
    </div>   
    </div>
</header>
<section class="bg-white px-8 py-12 md:px-16 lg:px-24">
  <div class="mx-auto max-w-7xl">
    
    <!-- Breadcrumb Navigation -->
    <nav class="mb-10 flex items-center space-x-6 text-[11px] tracking-wider text-gray-500">
      <a href="#" class="transition-colors hover:text-gray-900">Home</a>
      <a href="#" class="font-bold text-[#002b49]">Where to Buy</a>
    </nav>

    <!-- Main Section Heading -->
    <h1 class="font-serif text-4xl font-normal tracking-tight text-[#002b49] sm:text-5xl">
      Where to Buy
    </h1>
    
  </div>
</section>
<section class="min-h-screen bg-white flex items-center justify-center p-4 font-sans text-gray-700 antialiased selection:bg-blue-100">
  <div class="w-full max-w-[1000px] bg-white border border-gray-200 shadow-sm flex flex-col">
    
    <!-- Top Search Header -->
    <div class="px-6 py-4 border-b border-gray-100 flex justify-start">
      <div class="relative w-full max-w-xs">
        <input 
          type="text" 
          placeholder="Find a specific product" 
          class="w-full border border-gray-300 rounded px-3 py-1.5 text-xs text-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 placeholder:text-gray-400"
        />
        <button class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-blue-600">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Instructions Bar -->
    <div class="bg-gray-50 px-6 py-2 border-b border-gray-100">
      <p class="text-[11px] text-gray-500 font-medium">
        Select your favorite retailer or search above to find a specific JOHNSON'S® Baby product.
      </p>
    </div>

    <!-- Map & Locator Navigation Bar -->
    <div class="bg-[#1e4eb8] text-white px-6 py-2 flex items-center justify-between text-xs font-semibold tracking-wide">
      <div class="flex gap-6 items-center">
        <button class="hover:text-gray-200 border-b-2 border-white pb-0.5">FIND ONLINE</button>
        <button class="hover:text-gray-200 pb-0.5 opacity-80">FIND NEARBY</button>
      </div>
      <div class="relative w-full max-w-xs">
        <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400">
          <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
          </svg>
        </span>
        <input 
          type="text" 
          value="Fort Portal, Kabarole" 
          class="w-full bg-white text-gray-800 pl-8 pr-8 py-1 rounded text-xs focus:outline-none"
        />
        <button class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- Main Content Body Split -->
    <div class="grid grid-cols-1 md:grid-cols-2">
      
      <!-- Retailers List Panel -->
      <div class="divide-y divide-gray-100 px-6">
        <!-- Walmart -->
        <div class="flex items-center justify-between py-3.5">
          <span class="font-bold text-lg tracking-tight text-blue-800">Walmart<span class="text-orange-500">*</span></span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- Target -->
        <div class="flex items-center justify-between py-3.5">
          <span class="font-black text-red-600 tracking-tight text-lg">🎯 TARGET</span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- Amazon -->
        <div class="flex items-center justify-between py-3.5">
          <div class="flex flex-col leading-none">
            <span class="font-bold text-base tracking-tight text-gray-900">amazon</span>
            <span class="text-orange-400 text-xs font-bold -mt-1">➔</span>
          </div>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- Walgreens -->
        <div class="flex items-center justify-between py-3.5">
          <span class="font-serif italic text-red-600 font-bold text-lg">Walgreens</span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- CVS Pharmacy -->
        <div class="flex items-center justify-between py-3.5">
          <span class="font-bold text-red-600 text-sm flex items-center gap-1">❤️ cvs<span class="font-normal text-xs text-gray-500">pharmacy</span></span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- Dollar General -->
        <div class="flex items-center justify-between py-3.5">
          <span class="bg-yellow-400 text-black px-1.5 py-0.5 font-black text-[11px] tracking-tight border border-black">DOLLAR GENERAL</span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- Rite Aid -->
        <div class="flex items-center justify-between py-3.5">
          <div class="text-[11px] font-bold text-blue-900 border border-blue-900 px-1 leading-tight flex flex-col items-center">
            <span>RITE</span><span>AID</span>
          </div>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
        <!-- DoorDash -->
        <div class="flex items-center justify-between py-3.5">
          <span class="text-red-500 font-bold tracking-tight flex items-center gap-1 text-sm">🛑 DOORDASH</span>
          <div class="flex items-center gap-4">
            <span class="text-xs text-gray-400">—</span>
            <button class="bg-[#1e4eb8] hover:bg-blue-800 text-white text-xs font-semibold px-5 py-1.5 rounded-full transition-colors w-20 text-center">View</button>
          </div>
        </div>
      </div>

      <!-- Right Side Map & Error State Panel -->
      <div class="border-l border-gray-100 flex flex-col">
        <!-- Embedded Simulated Map View -->
        <div class="relative bg-blue-50 h-56 w-full overflow-hidden border-b border-gray-100">
          <!-- Rough geographic outline placeholder mimicking Uganda display -->
          <div class="absolute inset-0 bg-[#eef1f6] flex items-center justify-center text-[10px] text-gray-400">
            <div class="absolute top-8 right-16 font-bold text-gray-500 text-xs">Uganda</div>
            <div class="absolute top-1/2 left-1/3 text-gray-500 font-medium">Fort Portal</div>
            <!-- Lakes visualization -->
            <div class="absolute top-6 right-24 w-12 h-24 bg-blue-200 opacity-60 rounded-full blur-[2px] transform -rotate-12"></div>
            <div class="absolute bottom-6 right-8 w-20 h-12 bg-blue-200 opacity-60 rounded-full blur-[2px]"></div>
          </div>
          <!-- Custom zoom UI widgets -->
          <div class="absolute bottom-3 right-3 bg-white shadow rounded p-1 flex flex-col divide-y divide-gray-200 text-xs font-bold text-gray-600">
            <button class="px-1.5 py-0.5 hover:bg-gray-100">+</button>
            <button class="px-1.5 py-0.5 hover:bg-gray-100">-</button>
          </div>
        </div>

        <!-- Local Error Notification Message -->
        <div class="flex-1 flex flex-col items-center justify-center text-center p-8 bg-white">
          <p class="text-blue-900 font-black tracking-wide text-sm uppercase">WE'RE SORRY</p>
          <p class="text-gray-500 text-xs mt-1 max-w-[240px] leading-normal font-medium">
            We couldn't find any local sellers for this product.
          </p>
        </div>
      </div>

    </div>


    <div class="bg-blue-50 border-t border-gray-200 px-6 py-3 flex items-center justify-between text-[10px] text-gray-400 font-medium">
      <div class="flex items-center gap-1">
        <span class="text-blue-900 font-extrabold text-sm tracking-tight">Wayvia</span>
      </div>
      <div class="flex flex-col items-end gap-1">
        <span>© Wayvia 2004-2026 <a href="#" class="underline hover:text-gray-600">Terms of Service</a></span>
        <span class="text-[9px] text-gray-300">(Formerly PriceSpider)</span>
      </div>
    </div>

  </div>
</section>
<section class="bg-white px-6 py-16 font-sans md:px-12 lg:px-24">
  <div class="max-w-7xl mx-auto flex flex-col items-start gap-4">
    <!-- Header -->
    <h2 class="text-2xl md:text-3xl font-bold text-[#0D3866] tracking-wide">
      Register For Discounts
    </h2>
    
    <p class="text-xs md:text-sm text-gray-6xl text-[#333333] max-w-2xl leading-relaxed">
      Want to receive tips, personalized content and exclusive offers from Johnson's Baby?
    </p>
    
    
    <button class="mt-2 bg-[#0066CC] hover:bg-[#0052A3] text-white text-xs font-bold tracking-wider px-6 py-3 rounded-full uppercase transition duration-200 shadow-sm">
      Sign Up!
    </button>
  </div>
</section>



  </body>
  </html>