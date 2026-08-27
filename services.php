<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Repair Services & Technical Support - Apex Signature</title>
  <meta name="description" content="Expert repairs for banking hardware: BVN scanners, Epson teller printers, document scanners, UPS systems, and biometric clocks. Custom diagnostic support.">
  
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
          <a href="atm-parts.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">ATM Parts & Supply</a>
          <a href="services.html" class="text-maroon-400 border-b-2 border-maroon-500 pb-1 px-1 transition-all">Repair & Support</a>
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
        <a href="atm-parts.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">ATM Parts & Supply</a>
        <a href="services.html" class="bg-maroon-600/20 text-maroon-400 block px-3 py-3 rounded-md">Repair & Support</a>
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
      <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight">Repair & Consulting Services</h1>
      <p class="text-maroon-400 font-medium text-sm sm:text-base uppercase tracking-widest">Minimizing Downtime through Precise Diagnostic Repair</p>
    </div>
  </section>

  <!-- Device Repair Sections -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Left Side: Repair Listings -->
        <div class="lg:col-span-7 space-y-8 animate-on-scroll">
          <div>
            <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">Technical Repair Center</h2>
            <h3 class="text-3xl font-extrabold text-zinc-900 tracking-tight">Bank Equipment & Device Repair</h3>
            <p class="text-slate-555 text-sm font-light mt-3 leading-relaxed">
              We provide technical support and repair services for banking and office devices. Our repair services are designed to reduce downtime and restore devices efficiently.
            </p>
          </div>

            <!-- On-Site ATM Repairs & Field Maintenance (Featured) -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift border-l-4 border-l-maroon-600">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="wrench" class="h-6 w-6"></i>
              </div>
              <div>
                <div class="flex items-center space-x-2">
                  <h4 class="text-lg font-bold text-zinc-900">ATM Repairs & On-Site Field Maintenance</h4>
                  <span class="bg-maroon-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider">Field Engineering</span>
                </div>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Comprehensive on-site ATM repair, vault & cassette module servicing, cash dispenser overhaul, card reader calibration, EPP pin pad replacement, and preventative maintenance for NCR, Hyosung, and Diebold Nixdorf terminals.</p>
              </div>
            </div>

            <!-- Computer & Laptop Repairs (Featured) -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift border-l-4 border-l-sky-600">
              <div class="p-3 bg-sky-100 text-sky-600 rounded-lg flex-shrink-0">
                <i data-lucide="laptop" class="h-6 w-6"></i>
              </div>
              <div>
                <div class="flex items-center space-x-2">
                  <h4 class="text-lg font-bold text-zinc-900">Computer & Laptop Repairs</h4>
                  <span class="bg-sky-600 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider">High Demand</span>
                </div>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Motherboard micro-soldering, CPU cooling fan replacement, laptop screen & keyboard fixes, RAM/SSD hardware upgrades, power IC diagnostics, and complete desktop workstation maintenance.</p>
              </div>
            </div>

            <!-- BVN Scanner Repair -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="fingerprint" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-lg font-bold text-zinc-900">BVN Scanner Repair</h4>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Calibration, lens cleaning, connection firmware updates, and interface controller replacements for all major banking biometric models.</p>
              </div>
            </div>

            <!-- Epson Printer Repair -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="printer" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-lg font-bold text-zinc-900">Epson Teller Printer Repair</h4>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Printhead cleaning and alignment, pin replacement, gear mechanism repairs, and mainboard troubleshooting for PLQ series passbook printers.</p>
              </div>
            </div>

            <!-- Document Scanner Repair -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="file-text" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-lg font-bold text-zinc-900">Document Scanner Repair</h4>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Feed rollers replacement, double-feed sensor calibration, high-resolution sensor cleaning, and power adapter troubleshooting.</p>
              </div>
            </div>

            <!-- UPS Repair & Maintenance -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="bolt" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-lg font-bold text-zinc-900">UPS Repair & Maintenance</h4>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Battery testing and replacement, inverter board troubleshooting, calibration of voltage regulation circuits, and load testing.</p>
              </div>
            </div>

            <!-- Biometric Device Repair -->
            <div class="p-6 bg-white rounded-xl border border-zinc-200/80 shadow-sm flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
                <i data-lucide="shield" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-lg font-bold text-zinc-900">Biometric Device Repair</h4>
                <p class="text-xs text-zinc-500 mt-1 leading-relaxed">Access control system repair, biometric clocking device troubleshooting, screen repair, and reader module servicing.</p>
              </div>
            </div>

          </div>
        </div>

        <!-- Right Side: Diagnostics & Workshop Image -->
        <div class="lg:col-span-5 space-y-8 animate-on-scroll animation-delay-200">
          <div class="relative rounded-2xl overflow-hidden shadow-lg border border-zinc-200 p-2 bg-zinc-50">
            <img src="assets/images/repair_workshop.png" alt="Apex Signature Electronic Repair Workshop" class="w-full h-auto rounded-xl object-cover">
          </div>

          <!-- Diagnostics & Consulting Panel -->
          <div class="p-6 bg-zinc-950 text-white rounded-2xl border border-zinc-800 shadow-xl space-y-6">
            <div>
              <h3 class="text-xl font-bold">Technical Support & Consulting</h3>
              <p class="text-xs text-zinc-400 mt-1 leading-relaxed">We support field engineers and management with deep diagnostics capabilities.</p>
            </div>
            
            <ul class="space-y-4">
              <li class="flex items-start">
                <i data-lucide="check-circle" class="h-5 w-5 text-maroon-400 mr-3 mt-0.5 flex-shrink-0"></i>
                <div>
                  <h5 class="text-sm font-bold">Device Diagnostics</h5>
                  <p class="text-xxs text-zinc-400 mt-0.5">Comprehensive testing to locate specific motherboard failures.</p>
                </div>
              </li>
              <li class="flex items-start">
                <i data-lucide="check-circle" class="h-5 w-5 text-maroon-400 mr-3 mt-0.5 flex-shrink-0"></i>
                <div>
                  <h5 class="text-sm font-bold">Compatibility Verification</h5>
                  <p class="text-xxs text-zinc-400 mt-0.5">We check model variations to confirm parts match your ATM version.</p>
                </div>
              </li>
              <li class="flex items-start">
                <i data-lucide="check-circle" class="h-5 w-5 text-maroon-400 mr-3 mt-0.5 flex-shrink-0"></i>
                <div>
                  <h5 class="text-sm font-bold">System Validation</h5>
                  <p class="text-xxs text-zinc-400 mt-0.5">Bench-testing repaired units before delivery to ensure field stability.</p>
                </div>
              </li>
              <li class="flex items-start">
                <i data-lucide="check-circle" class="h-5 w-5 text-maroon-400 mr-3 mt-0.5 flex-shrink-0"></i>
                <div>
                  <h5 class="text-sm font-bold">Technical Consultation</h5>
                  <p class="text-xxs text-zinc-400 mt-0.5">Direct guidance on complex multi-device errors or UPS loads.</p>
                </div>
              </li>
              <li class="flex items-start">
                <i data-lucide="check-circle" class="h-5 w-5 text-maroon-400 mr-3 mt-0.5 flex-shrink-0"></i>
                <div>
                  <h5 class="text-sm font-bold">Equipment Troubleshooting</h5>
                  <p class="text-xxs text-zinc-400 mt-0.5">Remote assistance for fast field problem resolution.</p>
                </div>
              </li>
            </ul>

            <div class="pt-4 border-t border-zinc-800">
              <a href="contact.html?type=repair" class="block w-full text-center py-2.5 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all">
                Schedule a Repair Call
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ATM Repairs & On-Site Field Engineering Showcase Section -->
  <section class="py-20 bg-black text-white border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-400">Certified Field Engineering Uptime</h2>
        <h3 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">ATM Repairs & On-Site Field Maintenance</h3>
        <p class="text-zinc-400 text-sm font-light leading-relaxed">Apex Signature provides certified on-site ATM repairs, preventative maintenance, safe cassette module overhaul, dispenser belt & sensor replacement, and terminal logic board troubleshooting for financial institutions across Nigeria.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- ATM Card 1: On-Site Outdoor Field Maintenance -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col sm:flex-row hover-lift group">
          <div class="sm:w-1/2 relative h-72 sm:h-auto overflow-hidden">
            <img src="assets/images/atm_field_maintenance_outdoor.jpg" alt="ATM On-Site Field Maintenance" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-maroon-600/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">On-Site Maintenance</div>
          </div>
          <div class="sm:w-1/2 p-6 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">On-Site ATM Vault & Field Servicing</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">On-site field engineers handling safe cassette modules, cash dispenser belt alignment, lock mechanism repairs, sensor cleaning, and weatherproofing for outdoor walk-up and lobby ATMs.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>NCR • Hyosung • Diebold Nixdorf</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>

        <!-- ATM Card 2: Indoor Terminal Electronics & Display Repair -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col sm:flex-row hover-lift group">
          <div class="sm:w-1/2 relative h-72 sm:h-auto overflow-hidden">
            <img src="assets/images/atm_repair_technician_indoor.jpg" alt="ATM Terminal Electronics Repair" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-sky-500/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">Terminal Electronics</div>
          </div>
          <div class="sm:w-1/2 p-6 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">Terminal Electronics & Logic Board Repair</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">Main processor board troubleshooting, touch display controller fixes, EPP keypad replacements, card reader head cleaning, and receipt printer gear mechanism servicing.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>Bench Testing & Diagnostics</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Computer & Laptop Repair Laboratory Showcase Section -->
  <section class="py-20 bg-zinc-950 text-white border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-14 space-y-3">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-400">Component-Level Engineering</h2>
        <h3 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Computer & Laptop Repair Operations</h3>
        <p class="text-zinc-400 text-sm font-light leading-relaxed">Our certified repair technicians operate advanced micro-soldering stations, diagnostic power supplies, and thermal equipment to diagnose and repair motherboards, laptops, and workstation hardware for corporate clients across Nigeria.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Repair Card 1: Motherboard Soldering -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col hover-lift group">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/images/motherboard_soldering_repair.jpg" alt="Motherboard Micro-Soldering Repair" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-maroon-600/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">Micro-Soldering</div>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">Motherboard & CPU Fan Repairs</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">Precision chip-level micro-soldering, power supply line trace repairs, heatsink thermal overhaul, CPU fan replacements, and short circuit troubleshooting on PC and server mainboards.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>Chipset & IC Level Diagnostics</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>

        <!-- Repair Card 2: Laptop Component Repair -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col hover-lift group">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/images/laptop_hardware_repair.jpg" alt="Laptop Component & Board Repair" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-sky-500/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">Laptop Hardware</div>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">Laptop Hardware & Screen Repair</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">Complete laptop teardowns, motherboard IC repairs, screen display panel & ribbon replacements, DC power jack solder repair, liquid damage treatment, and keyboard fixes.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>HP, Dell, Lenovo, Asus & Mac</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>

        <!-- Repair Card 3: Desktop Setup & Maintenance -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col hover-lift group">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/images/desktop_laptop_setup.jpg" alt="Desktop PC Setup & Deployment" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-emerald-600/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">Desktop Setup</div>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">Desktop PC & Office Workstation Setup</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">Complete desktop computer setup, dual-monitor workstation deployments, OS installation, high-speed RAM & NVMe SSD performance upgrades, and corporate maintenance contracts.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>Enterprise IT Deployments</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>

        <!-- Repair Card 4: Biometric & Banking Device Repairs -->
        <div class="bg-zinc-900/90 rounded-2xl overflow-hidden border border-zinc-800 shadow-2xl flex flex-col hover-lift group">
          <div class="relative h-64 overflow-hidden">
            <img src="assets/images/biometric_scanner_repair.jpg" alt="Biometric Scanner Repair" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
            <div class="absolute top-3 left-3 bg-maroon-600/90 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider backdrop-blur-sm shadow-md">Biometric Repair</div>
          </div>
          <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
            <div>
              <h4 class="text-xl font-bold text-white group-hover:text-maroon-400 transition-colors">Biometric & Banking Device Repairs</h4>
              <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed font-light">Advanced board-level diagnostics, sensor calibration, optical lens cleaning, charging port replacements, and interface firmware upgrades for scanning equipment.</p>
            </div>
            <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-maroon-400 font-semibold">
              <span>Futronic, Dermalog & Morpho</span>
              <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Device Repair Request Section -->
  <section class="py-16 bg-white border-t border-zinc-200">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white p-8 rounded-2xl border border-zinc-200 shadow-lg animate-on-scroll">
        <div class="flex items-center space-x-3 mb-6">
          <div class="p-2.5 bg-maroon-100 text-maroon-600 rounded-lg">
            <i data-lucide="wrench" class="h-5 w-5"></i>
          </div>
          <h4 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Request Device or PC Repair</h4>
        </div>
        <p class="text-xs text-zinc-500 mb-6 -mt-2">Provide your faulty device details. We repair laptop motherboards, desktop PCs, passbook printers, scanners, and UPS units.</p>

        <form id="repair-request-form" action="https://formspree.io/f/mgawqbko" method="POST" class="space-y-4">
          <div>
            <label for="repair-product-type" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Product / Service Type *</label>
            <select id="repair-product-type" name="repair-product-type" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
              <option value="" disabled selected>Select Repair Type...</option>
              <option value="laptop-repair">Laptop Hardware & Motherboard Repair</option>
              <option value="desktop-repair">Desktop PC & Workstation Repair</option>
              <option value="micro-soldering">Motherboard Micro-Soldering & IC Repair</option>
              <option value="bvn-scanner">BVN Biometric Scanner</option>
              <option value="teller-printer">Epson Teller / Passbook Printer</option>
              <option value="document-scanner">Document Scanner</option>
              <option value="biometric-clock">Biometric Clocking / Reader</option>
              <option value="ups">UPS Backup Unit</option>
              <option value="other">Other Device</option>
            </select>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="repair-brand" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Brand *</label>
              <input type="text" id="repair-brand" name="repair-brand" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. Epson, Futronic, Digital Persona">
            </div>
            <div>
              <label for="repair-model" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Model *</label>
              <input type="text" id="repair-model" name="repair-model" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. PLQ-30, FS80H">
            </div>
          </div>
          <div>
            <label for="repair-quantity" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Quantity *</label>
            <input type="number" id="repair-quantity" name="repair-quantity" min="1" value="1" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
          </div>
          <div class="flex items-center">
            <input type="checkbox" id="repair-urgent" name="repair-urgent" class="h-4 w-4 text-maroon-600 focus:ring-maroon-500 border-zinc-300 rounded">
            <label for="repair-urgent" class="ml-2 block text-xs font-bold text-slate-700 uppercase tracking-wider">Urgent Repair</label>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Upload Image</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-zinc-300 border-dashed rounded-lg bg-white hover:bg-zinc-50 transition-colors cursor-pointer relative">
              <div class="space-y-1 text-center">
                <i data-lucide="upload-cloud" class="mx-auto h-8 w-8 text-zinc-400"></i>
                <div class="flex text-xs text-slate-650">
                  <span class="relative font-bold text-maroon-600 hover:text-maroon-500">Upload a file</span>
                  <p class="pl-1">or drag and drop</p>
                </div>
                <p class="text-xxs text-zinc-400">PNG, JPG, WEBP up to 5MB</p>
              </div>
              <input type="file" name="repair-image" class="absolute inset-0 opacity-0 cursor-pointer">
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

  <!-- Repair Workflow -->
  <section class="py-20 bg-zinc-50 border-t border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">Efficiency in Action</h2>
        <h3 class="text-3xl font-extrabold text-zinc-900">Our Professional Repair Process</h3>
        <p class="mt-3 text-zinc-500 font-light">How we handle your repair request from pick-up to installation validation.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-5 gap-6 animate-on-scroll">
        <!-- Step 1 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm relative">
          <span class="absolute top-4 right-4 text-3xl font-extrabold text-slate-200">01</span>
          <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
            <i data-lucide="file-text" class="h-5 w-5"></i>
          </div>
          <h5 class="text-base font-bold text-zinc-900">Inquiry & Pick-up</h5>
          <p class="text-xxs text-zinc-500 mt-2 leading-relaxed">Submit your request. We coordinate delivery or pick-up of the faulty unit to our center.</p>
        </div>

        <!-- Step 2 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm relative">
          <span class="absolute top-4 right-4 text-3xl font-extrabold text-slate-200">02</span>
          <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
            <i data-lucide="cpu" class="h-5 w-5"></i>
          </div>
          <h5 class="text-base font-bold text-zinc-900">Diagnostics</h5>
          <p class="text-xxs text-zinc-500 mt-2 leading-relaxed">Our technicians test inputs, voltages, and components to pin-point the specific source of failure.</p>
        </div>

        <!-- Step 3 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm relative">
          <span class="absolute top-4 right-4 text-3xl font-extrabold text-slate-200">03</span>
          <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
            <i data-lucide="award" class="h-5 w-5"></i>
          </div>
          <h5 class="text-base font-bold text-zinc-900">Detailed Quote</h5>
          <p class="text-xxs text-zinc-500 mt-2 leading-relaxed">Receive a transparent pricing breakdown detailing replacement components and labor times.</p>
        </div>

        <!-- Step 4 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm relative">
          <span class="absolute top-4 right-4 text-3xl font-extrabold text-slate-200">04</span>
          <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
            <i data-lucide="wrench" class="h-5 w-5"></i>
          </div>
          <h5 class="text-base font-bold text-zinc-900">Precise Repair</h5>
          <p class="text-xxs text-zinc-500 mt-2 leading-relaxed">We replace failing parts with brand-new compatible modules in our ESD-safe workshop.</p>
        </div>

        <!-- Step 5 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm relative">
          <span class="absolute top-4 right-4 text-3xl font-extrabold text-slate-200">05</span>
          <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
            <i data-lucide="shield-check" class="h-5 w-5"></i>
          </div>
          <h5 class="text-base font-bold text-zinc-900">Validation & Ship</h5>
          <p class="text-xxs text-zinc-500 mt-2 leading-relaxed">Unit is stress-tested under load, certified working, and dispatched securely back to your site.</p>
        </div>
      </div>
    </div>
  </section>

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
