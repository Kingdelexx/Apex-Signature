<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ATM Parts & Computer Equipment Catalog - Apex Signature</title>
  <meta name="description" content="Explore our catalog of genuine ATM components (NCR, Hyosung, Diebold Nixdorf) and office computer equipment. Fast matching and delivery across Nigeria.">
  
  <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
  <link rel="icon" type="image/jpeg" href="assets/images/as_logo_emblem.jpg">
  <link rel="apple-touch-icon" href="assets/images/as_logo_emblem.jpg">

  <!-- Tailwind CSS via Play CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              blue: '#0046BE',
              cyan: '#00A3FF',
              dark: '#002579',
            },
            maroon: {
              50: '#eef6ff',
              100: '#dbeafe',
              200: '#bfdbfe',
              300: '#7dd3fc',
              400: '#38bdf8',
              500: '#0099ff',
              600: '#0046be',
              700: '#0035a0',
              800: '#002579',
              900: '#001a59',
              950: '#000d33',
            }
          },
          fontFamily: {
            sans: ['Outfit', 'Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Custom Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="flex flex-col min-h-screen text-zinc-800 bg-white">

  <!-- Header Section -->
  <header class="sticky top-0 z-50 w-full glass-nav border-b border-zinc-800 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <!-- Logo -->
        <a href="index.html" class="flex items-center space-x-3 group py-1">
          <img src="assets/images/logo-white.svg" alt="Apex Signature Logo" class="h-10 sm:h-12 w-auto transition-transform group-hover:scale-105">
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex space-x-7 text-sm font-medium">
          <a href="index.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Home</a>
          <a href="about.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">About Us</a>
          <a href="atm-parts.html" class="text-maroon-400 border-b-2 border-maroon-500 pb-1 px-1 transition-all">ATM Parts & Supply</a>
          <a href="services.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Repair & Support</a>
          <a href="training.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Training & Consulting</a>
          <a href="contact.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Contact Us</a>
        </nav>

        <!-- CTA Header Button -->
        <div class="hidden lg:flex items-center space-x-4">
          <a href="contact.html" class="px-5 py-2.5 bg-maroon-600 text-white rounded-lg font-semibold text-sm hover:bg-maroon-500 shadow-md shadow-maroon-950/50 hover:shadow-maroon-500/20 transition-all hover-lift">
            Request a Quote
          </a>
        </div>

        <!-- Mobile menu button -->
        <div class="lg:hidden flex items-center">
          <button id="mobile-menu-btn" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-zinc-400 hover:text-white hover:bg-zinc-900 focus:outline-none" aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <i data-lucide="menu" id="menu-icon-open" class="h-6 w-6"></i>
            <i data-lucide="x" id="menu-icon-close" class="h-6 w-6 hidden"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hidden lg:hidden bg-zinc-950/95 border-b border-zinc-800" id="mobile-menu">
      <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-base font-semibold">
        <a href="index.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Home</a>
        <a href="about.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">About Us</a>
        <a href="atm-parts.html" class="bg-maroon-600/20 text-maroon-400 block px-3 py-3 rounded-md">ATM Parts & Supply</a>
        <a href="services.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Repair & Support</a>
        <a href="training.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Training & Consulting</a>
        <a href="contact.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Contact Us</a>
        <a href="contact.html" class="w-full text-center block bg-maroon-600 text-white mt-4 px-4 py-3 rounded-md shadow-md">Request a Quote</a>
      </div>
    </div>
  </header>

  <!-- Page Header -->
  <section class="bg-black text-white py-16 relative overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#18181b_1px,transparent_1px),linear-gradient(to_bottom,#18181b_1px,transparent_1px)] bg-[size:4rem_4rem] opacity-20"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-3">
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Products & Hardware Supply</h1>
      <p class="text-maroon-400 font-medium text-sm sm:text-base uppercase tracking-widest">Genuine Compatible ATM Components & Business Systems</p>
    </div>
  </section>

  <!-- Catalog Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      
      <!-- Matching Alert Callout -->
      <div class="p-6 bg-zinc-950 text-slate-100 rounded-2xl border border-zinc-800 mb-12 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg animate-on-scroll">
        <div class="flex items-center space-x-4">
          <div class="p-3 bg-maroon-600/20 text-maroon-400 rounded-xl">
            <i data-lucide="cpu" class="h-6 w-6"></i>
          </div>
          <div>
            <h4 class="text-base font-bold">Have a Specific Part Number?</h4>
            <p class="text-xs text-zinc-400 mt-1 leading-relaxed">Our inventory houses thousands of unique manufacture codes. Contact us with your exact serial number for rapid sourcing.</p>
          </div>
        </div>
        <a href="contact.html?type=part" class="px-5 py-2.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all shadow-md shadow-maroon-950/40 hover-lift whitespace-nowrap">
          Submit Part Inquiry
        </a>
      </div>

      <!-- Filter Tabs -->
      <div class="flex flex-wrap justify-center gap-3 mb-12 animate-on-scroll">
        <a href="products.html" class="tab-btn active px-5 py-2.5 rounded-full border border-zinc-300 font-semibold text-sm transition-all hover:bg-zinc-50 hover:text-maroon-600 hover:border-maroon-600 text-center">
          All Hardware
        </a>
        <a href="atm-parts.html" class="tab-btn px-5 py-2.5 rounded-full border border-zinc-300 font-semibold text-sm transition-all hover:bg-zinc-50 hover:text-maroon-600 hover:border-maroon-600 text-center">
          ATM Parts Supply
        </a>
        <a href="computer-systems.html" class="tab-btn px-5 py-2.5 rounded-full border border-zinc-300 font-semibold text-sm transition-all hover:bg-zinc-50 hover:text-maroon-600 hover:border-maroon-600 text-center">
          Computer Systems & Accessories
        </a>
      </div>

      <!-- Wide Featured Infographic Banner: Supported ATM Brands Lineup -->
      <div class="mb-14 bg-gradient-to-r from-zinc-950 via-slate-900 to-zinc-950 rounded-2xl p-6 sm:p-8 border border-zinc-800 shadow-2xl overflow-hidden animate-on-scroll">
        <div class="text-center max-w-3xl mx-auto mb-6 space-y-2">
          <span class="inline-block bg-maroon-600/20 text-maroon-400 text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-widest border border-maroon-500/30">Official Parts & Modules Distribution</span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Supported ATM Hardware Brands</h3>
          <p class="text-zinc-400 text-xs font-light">We supply genuine and certified compatible parts, cassettes, dispensers, EPP keypads, and card readers for all major OEM ATM brands across Nigeria.</p>
        </div>
        
        <div class="relative rounded-xl overflow-hidden shadow-2xl border border-zinc-700/60 bg-white">
          <img src="assets/images/atm_brands_lineup.jpg" alt="Supported ATM Brands - Hyosung, NCR, GRG Banking, Diebold Nixdorf, Vortex - Apex Signature" class="w-full h-auto object-cover hover:scale-[1.01] transition-transform duration-500">
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-zinc-800/80 text-xs text-zinc-300">
          <div class="flex items-center space-x-6">
            <span class="font-bold text-white flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> HYOSUNG</span>
            <span class="font-bold text-white flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> NCR</span>
            <span class="font-bold text-white flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> GRG BANKING</span>
            <span class="font-bold text-white flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> DIEBOLD NIXDORF</span>
            <span class="font-bold text-white flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> VORTEX</span>
          </div>
          <a href="contact.html?type=atm-parts" class="px-5 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all shadow-md">
            Inquire Brand Availability
          </a>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 animate-on-scroll">
        
        <!-- Product 1: Card Reader & Electronics -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_repair_technician_indoor.jpg" alt="ATM Terminal & Card Reader Electronics" class="w-full h-full object-cover object-top">
            <span class="absolute top-4 right-4 bg-zinc-950/90 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">ATM Module</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Motorized & Dip Card Readers</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Genuine compatible card reader modules, magnetic strip and smart card controllers with interface cables.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">NCR, Hyosung, Diebold Nixdorf</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=card-reader" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 2: Cash Dispenser & Field Maintenance -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_field_maintenance_outdoor.jpg" alt="Cash Dispenser & On-Site Safe Servicing" class="w-full h-full object-cover object-top">
            <span class="absolute top-4 right-4 bg-maroon-600 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Field Servicing</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Cash Dispensers & Safe Cassettes</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Precision-engineered pick modules, dispenser gates, gear belts, and multi-currency secure cash cassettes.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">NCR, Hyosung, Diebold, GRG</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=dispenser" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 3: EPP Pin pad & Cassettes -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_cassettes_epp_pinpad.jpg" alt="ATM EPP Pin Pad and Cash Cassettes" class="w-full h-full object-cover object-bottom">
            <span class="absolute top-4 right-4 bg-zinc-950/90 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">PIN Pads & Safes</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">EPP Keyboards (PIN Pads) & Cassettes</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">PCI-compliant Encrypting PIN Pads and multi-currency green-handle cash cassettes for Hyosung, NCR, and Diebold Nixdorf.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">NCR, Hyosung, Diebold Nixdorf</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=pinpad" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 4: Thermal Receipt Printer & Mechanisms -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_parts_workbench_catalog.jpg" alt="Thermal Receipt Printers and Card Reader Mechanisms" class="w-full h-full object-cover object-center">
            <span class="absolute top-4 right-4 bg-zinc-950/90 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Printers & Motors</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Thermal Receipt Printers & Gears</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">High-speed journal and statement receipt printers. Includes thermal heads, cutter assemblies, stepper motors, and gears.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">NCR, Hyosung, Diebold Nixdorf</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=printer" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 5: TTW & Lobby ATM Machine Enclosures -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_ttw_hyosung_machine.jpg" alt="TTW Through-the-wall ATM Machine Enclosures" class="w-full h-full object-contain p-2">
            <span class="absolute top-4 right-4 bg-maroon-600 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">TTW Machines</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Through-The-Wall (TTW) ATM Terminals</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Heavy-duty exterior through-the-wall ATM fascias, high-security safes, bezel collars, and weather-resistant terminal enclosures.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">Nautilus Hyosung, NCR, Diebold</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=ttw-atm" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 6: Belts, Rollers & Display -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/atm_genuine_parts_tabletop.jpg" alt="ATM Belts, Rollers and Control Boards" class="w-full h-full object-cover object-center">
            <span class="absolute top-4 right-4 bg-zinc-950/90 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Spare Parts</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Belts, Rollers, Boards & LCD Screens</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">High-durability timing belts, rubber feed rollers, industrial power supplies, LCD screens, logic boards, and cabling connectors.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">NCR, Hyosung, Diebold Nixdorf</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=belts-rollers" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

      </div>

      <!-- Wide Featured Infographic Banner: Genuine ATM Spare Parts Inventory -->
      <div class="mt-16 bg-gradient-to-r from-zinc-950 via-slate-900 to-zinc-950 rounded-2xl p-6 sm:p-8 border border-zinc-800 shadow-2xl overflow-hidden">
        <div class="text-center max-w-3xl mx-auto mb-6 space-y-2">
          <span class="inline-block bg-maroon-600/20 text-maroon-400 text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-widest border border-maroon-500/30">Verified Stock Inventory</span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Genuine ATM Modules & Micro-Electronics Stock</h3>
          <p class="text-zinc-400 text-xs font-light">Direct stock of cash cassettes, pick modules, stepper motors, driver boards, EPP PIN pads, sensors, display monitors, and power units for financial institutions across Nigeria.</p>
        </div>
        
        <div class="relative rounded-xl overflow-hidden shadow-2xl border border-zinc-700/60 bg-white">
          <img src="assets/images/atm_parts_inventory_collage.jpg" alt="Genuine ATM Spare Parts Inventory Collage - Apex Signature" class="w-full h-auto object-cover hover:scale-[1.01] transition-transform duration-500">
        </div>

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-zinc-800">
          <div class="text-xs text-zinc-300 flex items-center space-x-4">
            <span class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> OEM Grade Components</span>
            <span class="flex items-center"><i data-lucide="truck" class="h-4 w-4 text-maroon-400 mr-1.5"></i> Fast Delivery Nationwide</span>
          </div>
          <a href="contact.html?type=atm-parts" class="px-6 py-2.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all shadow-md">
            Request Parts Bulk Quotation
          </a>
        </div>
      </div>

        <!-- Product 7: Laptops & Desktops -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="computer-equipment">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/desktop_laptop_setup.jpg" alt="Office Laptops and desktops" class="w-full h-full object-cover object-center">
            <span class="absolute top-4 right-4 bg-zinc-950/90 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Computers</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Corporate Laptops & Desktops</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Enterprise desktop towers, monitors, keyboard/mouse setups, and business laptops configured for banks, corporate offices, and computer labs.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Sectors Served</div>
            <p class="text-xs text-zinc-600">Corporate Offices, Financial Institutions, Schools</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=computers" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

        <!-- Product 8: Laptop Motherboard & Component Repairs -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="computer-equipment">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/laptop_hardware_repair.jpg" alt="Laptop Hardware Repair" class="w-full h-full object-cover object-top">
            <span class="absolute top-4 right-4 bg-sky-600 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Laptop Repair</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Laptop Hardware & Motherboard Repair</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Component-level laptop servicing, screen panel replacement, keyboard & hinge repair, battery replacements, and DC power jack micro-soldering.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Brands Serviced</div>
            <p class="text-xs text-zinc-600">HP, Dell, Lenovo, Apple Mac, Asus, Acer</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=laptop-repair" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Repair Quote
            </a>
          </div>
        </div>

        <!-- Product 9: PC Motherboard Micro-Soldering -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="computer-equipment">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/motherboard_soldering_repair.jpg" alt="Motherboard Micro-Soldering" class="w-full h-full object-cover object-top">
            <span class="absolute top-4 right-4 bg-maroon-600 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Motherboard IC</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">PC & Server Motherboard Repair</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">Chip-level soldering, CPU cooling fan upgrades, IC power regulation circuit diagnosis, heatsink thermal overhaul, and motherboard trace fixes.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Specialties</div>
            <p class="text-xs text-zinc-600">Power IC, Chipsets, Cooling Fans, Soldering</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=motherboard-repair" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Repair Quote
            </a>
          </div>
        </div>

        <!-- Product 10: Biometric Scanners & Enrollment Kits -->
        <div class="product-card bg-white rounded-xl border border-zinc-200 shadow-sm flex flex-col justify-between overflow-hidden hover-lift" data-category="atm-parts">
          <div class="h-52 overflow-hidden bg-slate-200 relative">
            <img src="assets/images/banking_hardware_kit.jpg" alt="Banking Hardware Kit and Biometric Fingerprint Scanner" class="w-full h-full object-cover object-center">
            <span class="absolute top-4 right-4 bg-maroon-600 text-white text-xxs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">Enrollment Gear</span>
          </div>
          <div class="p-6 flex-grow">
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Banking Biometric Scanners & Enrollment Kits</h4>
            <p class="text-xs text-zinc-500 leading-relaxed mb-4">High-durability Dermalog LF10 fingerprint scanners with liveness detection, Futronic optical sensors, signature pads, and integrated bank branch enrollment setups.</p>
            <div class="text-xxs font-bold text-maroon-600 uppercase tracking-widest mb-1">Supported Brands</div>
            <p class="text-xs text-zinc-600">Dermalog, Futronic, digitalPersona</p>
          </div>
          <div class="p-6 pt-0">
            <a href="contact.html?item=biometric-scanner" class="w-full inline-flex items-center justify-center px-4 py-2 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
              Request Quote
            </a>
          </div>
        </div>

      </div>

      <!-- Wide Featured Infographic Banner: Computer & Laptop Accessories Catalog -->
      <div class="mt-16 bg-gradient-to-r from-zinc-950 via-slate-900 to-zinc-950 rounded-2xl p-6 sm:p-8 border border-zinc-800 shadow-2xl overflow-hidden">
        <div class="text-center max-w-3xl mx-auto mb-6 space-y-2">
          <span class="inline-block bg-maroon-600/20 text-maroon-400 text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-widest border border-maroon-500/30">Complete Accessories Catalog</span>
          <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Computer & Laptop Accessories & Peripherals</h3>
          <p class="text-zinc-400 text-xs font-light">Power chargers, batteries, DDR RAM, NVMe SSDs, laptop cooling pads, networking gear, USB docks, keyboards, mice, and repair tools — nationwide delivery across Nigeria.</p>
        </div>
        
        <div class="relative rounded-xl overflow-hidden shadow-2xl border border-zinc-700/60 bg-white">
          <img src="assets/images/computer_laptop_accessories_catalog.jpg" alt="Computer & Laptop Accessories Catalog Infographic - Apex Signature" class="w-full h-auto object-contain hover:scale-[1.01] transition-transform duration-500">
        </div>

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-zinc-800">
          <div class="text-xs text-zinc-300 flex items-center space-x-4">
            <span class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-400 mr-1.5"></i> 100% Guaranteed Quality</span>
            <span class="flex items-center"><i data-lucide="truck" class="h-4 w-4 text-maroon-400 mr-1.5"></i> Fast Nationwide Delivery</span>
          </div>
          <a href="contact.html?type=accessories" class="px-6 py-2.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all shadow-md">
            Request Accessories Bulk Order
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Direct Sourcing Request Section -->
  <section class="py-16 bg-zinc-50 border-t border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-12 animate-on-scroll">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">Direct Sourcing</h2>
        <h3 class="text-3xl font-extrabold text-zinc-900">Request Parts & IT Equipment</h3>
        <p class="mt-3 text-zinc-500 font-light">Submit the exact details of the hardware you require, and our matching experts will send a quote immediately.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
        <!-- Form 1: ATM Parts Sourcing -->
        <div class="bg-white p-8 rounded-2xl border border-zinc-200 shadow-md animate-on-scroll">
          <div class="flex items-center space-x-3 mb-6">
            <div class="p-2.5 bg-maroon-100 text-maroon-600 rounded-lg">
              <i data-lucide="cpu" class="h-5 w-5"></i>
            </div>
            <h4 class="text-xl font-bold text-zinc-900">Request ATM Parts</h4>
          </div>

          <form id="atm-request-form" action="https://formspree.io/f/mgawqbko" method="POST" class="space-y-4">
            <div>
              <label for="atm-brand" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">ATM Brand *</label>
              <select id="atm-brand" name="atm-brand" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
                <option value="" disabled selected>Select Brand...</option>
                <option value="NCR">NCR</option>
                <option value="Hyosung">Hyosung</option>
                <option value="Diebold Nixdorf">Diebold Nixdorf</option>
                <option value="GRG">GRG</option>
                <option value="Vortex">Vortex</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div>
              <label for="atm-model" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Model Number *</label>
              <input type="text" id="atm-model" name="atm-model" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. NCR SelfServ 6622">
            </div>
            <div>
              <label for="atm-part-name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Part Name *</label>
              <input type="text" id="atm-part-name" name="atm-part-name" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. Card Reader Module">
            </div>
            <div>
              <label for="atm-part-number" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Part Number (Optional)</label>
              <input type="text" id="atm-part-number" name="atm-part-number" class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. 445-0758432">
            </div>
            <div>
              <label for="atm-quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Quantity *</label>
              <input type="number" id="atm-quantity" name="atm-quantity" min="1" value="1" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
            </div>
            <div class="flex items-center">
              <input type="checkbox" id="atm-urgent" name="atm-urgent" class="h-4 w-4 text-maroon-600 focus:ring-maroon-500 border-zinc-300 rounded">
              <label for="atm-urgent" class="ml-2 block text-xs font-bold text-slate-700 uppercase tracking-wider">Urgent Request</label>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Upload Image (Recommended)</label>
              <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-zinc-300 border-dashed rounded-lg bg-white hover:bg-zinc-50 transition-colors cursor-pointer relative">
                <div class="space-y-1 text-center">
                  <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-zinc-400"></i>
                  <div class="flex text-xs text-zinc-600">
                    <span class="relative font-bold text-maroon-600 hover:text-maroon-500">Upload a file</span>
                    <p class="pl-1">or drag and drop</p>
                  </div>
                  <p class="text-xxs text-zinc-400">PNG, JPG, WEBP up to 5MB</p>
                </div>
                <input type="file" name="atm-image" class="absolute inset-0 opacity-0 cursor-pointer">
              </div>
            </div>
            <button type="submit" class="w-full py-3.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-sm font-bold shadow-md shadow-maroon-950/20 hover:shadow-maroon-500/25 transition-all">
              Submit Request
            </button>
            <div class="text-center pt-2">
              <p class="text-xs text-zinc-500">Need urgent assistance? <a href="https://wa.me/2348036286285" target="_blank" rel="noopener noreferrer" class="font-bold text-maroon-600 hover:underline">Chat on WhatsApp</a></p>
            </div>
          </form>
        </div>

        <!-- Form 2: IT & Office Equipment Sourcing -->
        <div class="bg-white p-8 rounded-2xl border border-zinc-200 shadow-md animate-on-scroll">
          <div class="flex items-center space-x-3 mb-6">
            <div class="p-2.5 bg-maroon-100 text-maroon-600 rounded-lg">
              <i data-lucide="laptop" class="h-5 w-5"></i>
            </div>
            <h4 class="text-xl font-bold text-zinc-900">Request IT & Office Equipment</h4>
          </div>

          <form id="it-request-form" action="https://formspree.io/f/mgawqbko" method="POST" class="space-y-4">
            <div>
              <label for="it-type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Product Type *</label>
              <select id="it-type" name="it-type" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
                <option value="" disabled selected>Select Type...</option>
                <option value="Laptop">Laptop</option>
                <option value="Desktop">Desktop System</option>
                <option value="Networking">Networking Device</option>
                <option value="Storage">Storage Device</option>
                <option value="Accessories">Accessories & Peripherals</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div>
              <label for="it-brand" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Brand Name *</label>
              <input type="text" id="it-brand" name="it-brand" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. HP, Dell, Cisco, Ubiquiti">
            </div>
            <div>
              <label for="it-model" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Model Number *</label>
              <input type="text" id="it-model" name="it-model" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. Latitude 5420">
            </div>
            <div>
              <label for="it-item" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Item Needed *</label>
              <input type="text" id="it-item" name="it-item" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. Core i7 Laptop / 16GB RAM">
            </div>
            <div>
              <label for="it-quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Quantity *</label>
              <input type="number" id="it-quantity" name="it-quantity" min="1" value="1" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
            </div>
            <div class="flex items-center">
              <input type="checkbox" id="it-urgent" name="it-urgent" class="h-4 w-4 text-maroon-600 focus:ring-maroon-500 border-zinc-300 rounded">
              <label for="it-urgent" class="ml-2 block text-xs font-bold text-slate-700 uppercase tracking-wider">Urgent Request</label>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Upload Image (Optional)</label>
              <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-zinc-300 border-dashed rounded-lg bg-white hover:bg-zinc-50 transition-colors cursor-pointer relative">
                <div class="space-y-1 text-center">
                  <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-zinc-400"></i>
                  <div class="flex text-xs text-slate-650">
                    <span class="relative font-bold text-maroon-600 hover:text-maroon-500">Upload a file</span>
                    <p class="pl-1">or drag and drop</p>
                  </div>
                  <p class="text-xxs text-zinc-400">PNG, JPG, WEBP up to 5MB</p>
                </div>
                <input type="file" name="it-image" class="absolute inset-0 opacity-0 cursor-pointer">
              </div>
            </div>
            <button type="submit" class="w-full py-3.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-sm font-bold shadow-md shadow-maroon-950/20 hover:shadow-maroon-500/25 transition-all">
              Submit Request
            </button>
            <div class="text-center pt-2">
              <p class="text-xs text-zinc-500">Need assistance? <a href="https://wa.me/2348036286285" target="_blank" rel="noopener noreferrer" class="font-bold text-maroon-600 hover:underline">Chat on WhatsApp</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Success Modal -->
  <div id="success-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm transition-opacity duration-300">
    <div class="bg-white rounded-2xl max-w-md w-full p-8 border border-zinc-200 shadow-2xl relative flex flex-col items-center text-center space-y-4">
      <div class="h-16 w-16 bg-maroon-100 text-maroon-600 rounded-full flex items-center justify-center shadow-lg shadow-maroon-100/30">
        <i data-lucide="shield-check" class="h-10 w-10"></i>
      </div>
      <h3 class="text-xl font-extrabold text-zinc-900">Submission Successful</h3>
      <p id="modal-message" class="text-xs text-zinc-500 leading-relaxed font-light">
        Thank you for contacting us. Your message has been successfully sent. We will respond to your inquiry shortly.
      </p>
      <button id="close-modal-btn" class="w-full py-2.5 bg-zinc-950 hover:bg-zinc-900 text-white rounded-lg text-sm font-semibold transition-colors">
        Close Window
      </button>
    </div>
  </div>

  <!-- Footer Section -->
  <footer class="bg-black text-zinc-400 pt-16 pb-10 border-t border-slate-900 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
        <!-- Brand Info -->
        <div class="space-y-4">
          <div class="flex items-center space-x-3 text-white">
            <img src="assets/images/logo-white.svg" alt="Apex Signature Logo" class="h-10 w-auto">
          </div>
          <p class="text-xs leading-relaxed text-zinc-400 font-light">
            Apex Signature Trading and Supplies Ltd is an established, CAC-registered supplier specializing in genuine ATM parts, IT equipment, and banking device repairs.
          </p>
          <div class="text-xs text-zinc-500 font-semibold uppercase tracking-wider">
            RC: 1789423 • Est. 2021
          </div>
        </div>

        <!-- Links: Services -->
        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Our Services</h4>
          <ul class="space-y-2.5 text-sm">
            <li><a href="atm-parts.html" class="hover:text-maroon-400 transition-colors">ATM Parts Supply</a></li>
            <li><a href="computer-systems.html" class="hover:text-maroon-400 transition-colors">Computer Systems</a></li>
            <li><a href="services.html" class="hover:text-maroon-400 transition-colors">Banking Device Repair</a></li>
            <li><a href="services.html#diagnostics" class="hover:text-maroon-400 transition-colors">Technical Consulting</a></li>
          </ul>
        </div>

        <!-- Links: Quick Navigate -->
        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Quick Navigation</h4>
          <ul class="space-y-2.5 text-sm">
            <li><a href="index.html" class="hover:text-maroon-400 transition-colors">Home Page</a></li>
            <li><a href="about.html" class="hover:text-maroon-400 transition-colors">About Corporate</a></li>
            <li><a href="products.html" class="hover:text-maroon-400 transition-colors">Hardware Catalog</a></li>
            <li><a href="services.html" class="hover:text-maroon-400 transition-colors">Services Portfolio</a></li>
            <li><a href="contact.html" class="hover:text-maroon-400 transition-colors">Contact / Quotes</a></li>
          </ul>
        </div>

        <!-- Contacts Info -->
        <div>
          <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Reach Us Directly</h4>
          <ul class="space-y-3 text-sm font-light">
            <li class="flex items-start">
              <i data-lucide="map-pin" class="h-5 w-5 text-maroon-400 mr-2 flex-shrink-0 mt-0.5"></i>
              <span class="text-xs">Block D2, Back of Aviation Plaza, Computer Village Ikeja Lagos, Nigeria.</span>
            </li>
            <li class="flex items-center">
              <i data-lucide="phone" class="h-4 w-4 text-maroon-400 mr-2 flex-shrink-0"></i>
              <span>+234 803 628 6285</span>
            </li>
            <li class="flex items-center">
              <i data-lucide="mail" class="h-4 w-4 text-maroon-400 mr-2 flex-shrink-0"></i>
              <span>info@apexsignaturetechnology.com</span>
            </li>
            <li class="flex items-center pt-2">
              <a href="https://wa.me/2348036286285" class="inline-flex items-center px-3 py-1 bg-maroon-900/30 text-maroon-400 border border-maroon-800/40 rounded text-xs hover:bg-maroon-950 transition-colors">
                <i data-lucide="message-square" class="h-3.5 w-3.5 mr-1.5 fill-maroon-500/10"></i>
                WhatsApp Chat
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Footer Bottom -->
      <div class="pt-8 border-t border-slate-900 flex flex-col sm:flex-row justify-between items-center text-xs text-zinc-500 font-light">
        <p>© 2026 Apex Signature Trading and Supplies Ltd. All Rights Reserved.</p>
        <p class="mt-2 sm:mt-0">Registered in Nigeria (CAC). Designed with Tech Precision.</p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="assets/js/main.js"></script>
  <script>
    lucide.createIcons();
  </script>
</body>
</html>
