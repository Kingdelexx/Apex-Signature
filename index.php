<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apex Signature - ATM Parts, Computer Equipment & Banking Device Services</title>
  <meta name="description" content="Apex Signature Trading and Supplies Ltd supplies genuine ATM parts (NCR, Hyosung, Diebold Nixdorf), computer equipment, and professional banking device repairs across Nigeria. Fast, accurate, and reliable.">
  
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
          <a href="index.html" class="text-maroon-400 border-b-2 border-maroon-500 pb-1 px-1 transition-all">Home</a>
          <a href="about.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">About Us</a>
          <a href="atm-parts.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">ATM Parts & Supply</a>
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

    <!-- Mobile Menu, show/hide based on menu state. -->
    <div class="hidden lg:hidden bg-zinc-950/95 border-b border-zinc-800" id="mobile-menu">
      <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 text-base font-semibold">
        <a href="index.html" class="bg-maroon-600/20 text-maroon-400 block px-3 py-3 rounded-md">Home</a>
        <a href="about.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">About Us</a>
        <a href="atm-parts.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">ATM Parts & Supply</a>
        <a href="services.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Repair & Support</a>
        <a href="training.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Training & Consulting</a>
        <a href="contact.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Contact Us</a>
        <a href="contact.html" class="w-full text-center block bg-maroon-600 text-white mt-4 px-4 py-3 rounded-md shadow-md">Request a Quote</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative bg-black text-white py-24 md:py-32 overflow-hidden">
    <!-- Grid Overlay Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#18181b_1px,transparent_1px),linear-gradient(to_bottom,#18181b_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-20"></div>
    <!-- Spotlight Effect -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-maroon-600/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-10 left-1/4 w-96 h-96 bg-maroon-800/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
        <!-- Left Text Column -->
        <div class="lg:col-span-7 space-y-6 text-left animate-on-scroll">
          <div class="inline-flex items-center space-x-2 bg-maroon-600/10 text-maroon-400 px-4 py-1.5 rounded-full border border-maroon-500/20 text-xs font-semibold uppercase tracking-wider">
            <span>Fast • Accurate • Reliable</span>
          </div>
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
            ATM Parts, Computer Equipment & <span class="text-transparent bg-clip-text bg-gradient-to-r from-maroon-500 to-red-400">Banking Device Services</span>
          </h1>
          <p class="text-lg text-zinc-300 font-light leading-relaxed">
            Apex Signature Trading and Supplies Ltd is a technology-driven supplier of ATM parts, computer equipment, and banking device repair and support solutions. We provide banks, technicians, organizations, and IT service providers with reliable access to genuine and compatible components, alongside professional repair and maintenance services for banking and office devices.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 pt-4">
            <a href="contact.html" class="inline-flex items-center justify-center px-6 py-3.5 bg-maroon-600 text-white rounded-lg font-bold text-base hover:bg-maroon-500 shadow-xl shadow-maroon-950/50 hover:shadow-maroon-500/20 transition-all hover-lift">
              Request a Quote
              <i data-lucide="arrow-right" class="ml-2 h-5 w-5"></i>
            </a>
            <a href="https://wa.me/2348036286285" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-6 py-3.5 bg-zinc-900 text-maroon-400 border border-slate-700 rounded-lg font-bold text-base hover:bg-slate-700 transition-all hover-lift">
              <i data-lucide="message-square" class="mr-2 h-5 w-5 fill-maroon-600/20"></i>
              Chat on WhatsApp
            </a>
          </div>
        </div>

        <!-- Right Image Column -->
        <div class="lg:col-span-5 relative mt-6 lg:mt-0 animate-on-scroll animation-delay-200">
          <div class="relative mx-auto max-w-md lg:max-w-none rounded-2xl overflow-hidden shadow-2xl accent-glow border border-zinc-800 p-2 bg-zinc-950/60">
            <img src="assets/images/hero_atm_repair.png" alt="Apex Signature ATM Repair Service" class="w-full h-80 sm:h-96 lg:h-[430px] rounded-xl object-cover object-top hover:scale-105 transition-transform duration-700">
            <div class="absolute bottom-4 left-4 right-4 p-4 rounded-xl glass-card-dark text-slate-100 flex items-center space-x-4 border border-white/10 shadow-xl backdrop-blur-md">
              <div class="p-3 bg-maroon-600 rounded-lg text-white shadow-md shadow-maroon-900/40">
                <i data-lucide="wrench" class="h-6 w-6"></i>
              </div>
              <div>
                <p class="text-xs text-maroon-400 uppercase tracking-widest font-semibold">Minimizing Downtime</p>
                <p class="text-sm font-bold">Certified Field Engineering Support</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Brands Scrolling Marquee Section -->
  <section class="py-10 bg-zinc-950 border-y border-zinc-800 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 mb-4">
      <p class="text-center text-xs font-semibold uppercase tracking-widest text-zinc-400">Supported ATM & Banking Hardware Brands</p>
    </div>
    <div class="marquee-container">
      <div class="marquee-content flex items-center">
        <!-- Brand Cards -->
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">NCR</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">HYOSUNG</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">DIEBOLD NIXDORF</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">GRG</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">VORTEX</div>
        <!-- Duplicate for Infinite Loop -->
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">NCR</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">HYOSUNG</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">DIEBOLD NIXDORF</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">GRG</div>
        <div class="text-xl font-extrabold text-zinc-500 tracking-wider hover:text-white transition-colors cursor-default">VORTEX</div>
      </div>
    </div>

    <!-- ATM Brands Visual Showcase -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
      <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-zinc-800 bg-zinc-900 group">
        <img src="assets/images/atm_brands_lineup.jpg" alt="Supported ATM Machine Brands - Hyosung, NCR, GRG, Diebold Nixdorf, Vortex" class="w-full h-64 sm:h-80 md:h-96 object-cover object-center group-hover:scale-105 transition-transform duration-700">
        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/40 to-transparent"></div>
        <div class="absolute bottom-0 inset-x-0 p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          <div>
            <div class="inline-flex items-center space-x-2 bg-maroon-600/30 text-maroon-300 px-3 py-1 rounded-full text-xxs font-extrabold uppercase tracking-widest border border-maroon-500/40 mb-2">
              Multi-OEM Compatible Distribution
            </div>
            <h4 class="text-xl sm:text-2xl font-extrabold text-white">HYOSUNG • NCR • GRG BANKING • DIEBOLD NIXDORF • VORTEX</h4>
            <p class="text-xs text-zinc-400 mt-1 font-light max-w-2xl">We stock, supply, and service genuine and compatible cash dispensers, card readers, EPP keypads, power modules, and receipt printers for all major banking ATM models.</p>
          </div>
          <a href="atm-parts.html" class="px-6 py-3 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-xs font-bold transition-all shadow-lg shadow-maroon-950/60 flex-shrink-0 hover-lift">
            Browse ATM Parts Catalog
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Intro Section -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="animate-on-scroll">
          <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">Our Operations</h2>
          <h3 class="text-3xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight leading-tight">
            We focus on precision, speed, and technical expertise in every repair.
          </h3>
          <div class="mt-6 space-y-4 text-zinc-600 leading-relaxed font-light">
            <p>
              We understand that downtime, faulty equipment, incorrect parts, delayed supply, and poor-quality components can disrupt business operations. That is why we focus on precision, speed, technical expertise, and reliability in every request and repair service we handle.
            </p>
            <p>
              Our goal is simple: to deliver the exact part, equipment, or repair solution you need — quickly, accurately, and without delays.
            </p>
          </div>
          <div class="mt-8 flex flex-wrap gap-4">
            <a href="about.html" class="px-5 py-3 border border-zinc-300 hover:border-zinc-800 text-zinc-800 rounded-lg font-semibold text-sm transition-all hover-lift">
              Learn More About Us
            </a>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 animate-on-scroll animation-delay-200">
          <div class="p-6 bg-white rounded-xl border border-zinc-200/60 shadow-sm hover-lift">
            <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
              <i data-lucide="cpu" class="h-6 w-6"></i>
            </div>
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Accurate Parts Matching</h4>
            <p class="text-sm text-zinc-500 leading-relaxed">Our technicians verify part compatibility before shipping, minimizing errors.</p>
          </div>
          <div class="p-6 bg-white rounded-xl border border-zinc-200/60 shadow-sm hover-lift">
            <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
              <i data-lucide="wrench" class="h-6 w-6"></i>
            </div>
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Certified Repairs</h4>
            <p class="text-sm text-zinc-500 leading-relaxed">From BVN scanners to ATM modules, we handle repairs with strict diagnostics.</p>
          </div>
          <div class="p-6 bg-white rounded-xl border border-zinc-200/60 shadow-sm hover-lift">
            <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
              <i data-lucide="shield-check" class="h-6 w-6"></i>
            </div>
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Tested Components</h4>
            <p class="text-sm text-zinc-500 leading-relaxed">All ATM parts and accessories are strictly tested for durability and performance.</p>
          </div>
          <div class="p-6 bg-white rounded-xl border border-zinc-200/60 shadow-sm hover-lift">
            <div class="h-10 w-10 bg-maroon-100 text-maroon-600 rounded-lg flex items-center justify-center mb-4">
              <i data-lucide="award" class="h-6 w-6"></i>
            </div>
            <h4 class="text-lg font-bold text-zinc-900 mb-2">Established in 2021</h4>
            <p class="text-sm text-zinc-500 leading-relaxed">Corporate Affairs Commission (CAC) registered provider serving banking needs.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- What We Offer Section -->
  <section class="py-20 bg-zinc-50 border-t border-zinc-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">What We Offer</h2>
        <h3 class="text-3xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight">Our Core Services & Products</h3>
        <p class="mt-4 text-zinc-500 font-light">Comprehensive tech solutions and hardware supply customized for financial institutions, offices, and engineering teams.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- ATM Parts & Maintenance Card -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift animate-on-scroll">
          <div>
            <div class="h-48 overflow-hidden relative">
              <img src="assets/images/atm_field_maintenance_outdoor.jpg" alt="ATM Repairs and On-Site Field Maintenance" class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <span class="absolute bottom-4 left-4 bg-maroon-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Field Maintenance & Parts</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-3">ATM Parts & Field Maintenance</h4>
              <p class="text-zinc-500 text-sm mb-4 leading-relaxed">
                Genuine ATM components and on-site repair services for NCR, Hyosung, Diebold Nixdorf, GRG, and Vortex. Reducing downtime across Nigeria.
              </p>
              <ul class="space-y-2 text-sm text-zinc-600">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Cash Dispensers, Cassettes & Belts</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Card Readers, EPP Keypads & Displays</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Certified On-Site Field Maintenance</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="atm-parts.html" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 text-white rounded-lg text-sm font-semibold hover:bg-zinc-900 transition-colors">
              Browse Parts Catalog
              <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- Computer Equipment Card -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift animate-on-scroll animation-delay-200">
          <div>
            <div class="h-48 overflow-hidden relative">
              <img src="assets/images/desktop_laptop_setup.jpg" alt="Computer Equipment & Setup" class="w-full h-full object-cover object-center">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <span class="absolute bottom-4 left-4 bg-maroon-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">IT Systems & Setup</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-3">Computer & Laptop Systems</h4>
              <p class="text-zinc-500 text-sm mb-4 leading-relaxed">
                Reliable corporate desktop towers, laptops, monitors, chargers, batteries, and networking accessories for offices and institutions.
              </p>
              <ul class="space-y-2 text-sm text-zinc-600">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> HP, Dell & Lenovo Desktops & Laptops</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Complete Chargers, RAM & SSD Accessories</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Office Workstation Deployment & Setup</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="computer-systems.html" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 text-white rounded-lg text-sm font-semibold hover:bg-zinc-900 transition-colors">
              View Computer Catalog
              <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- Repair Services Card -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift animate-on-scroll animation-delay-400">
          <div>
            <div class="h-48 overflow-hidden relative">
              <img src="assets/images/motherboard_soldering_repair.jpg" alt="Computer & Motherboard Repair" class="w-full h-full object-cover object-top">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <span class="absolute bottom-4 left-4 bg-maroon-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Board Level Repair</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-3">Computer & Laptop Repairs</h4>
              <p class="text-zinc-500 text-sm mb-4 leading-relaxed">
                Expert chip-level motherboard micro-soldering, laptop screen replacement, CPU fan fixes, and hardware diagnostic services.
              </p>
              <ul class="space-y-2 text-sm text-zinc-600">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Motherboard Soldering & Power IC Repair</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Laptop Screen, Battery & DC Jack Fixes</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> BVN Scanners & Banking Device Repair</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="services.html" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-maroon-600 text-white rounded-lg text-sm font-semibold hover:bg-maroon-500 transition-colors shadow-md">
              Explore Repair Services
              <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </a>
          </div>
        </div>

        <!-- Banking Hardware & Biometric Scanner Card -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift animate-on-scroll animation-delay-600">
          <div>
            <div class="h-48 overflow-hidden relative">
              <img src="assets/images/banking_hardware_kit.jpg" alt="Banking Hardware Kit and Biometric Scanner Setup" class="w-full h-full object-cover object-center hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
              <span class="absolute bottom-4 left-4 bg-maroon-600 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Banking Devices</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-3">Biometrics & Banking Kits</h4>
              <p class="text-zinc-500 text-sm mb-4 leading-relaxed">
                Biometric fingerprint scanners, BVN enrollment kits, teller signature pads, and specialized banking hardware kit components.
              </p>
              <ul class="space-y-2 text-sm text-zinc-600">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Dermalog LF10 & Futronic Fingerprint Scanners</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Complete Banking Enrollment Kits & UPS</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-4 w-4 text-maroon-600 mr-2 flex-shrink-0"></i> Hardware Diagnostics & Board Level Repairs</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="atm-parts.html" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-maroon-600 text-white rounded-lg text-sm font-semibold hover:bg-maroon-500 transition-colors shadow-md">
              Browse Enrollment Gear
              <i data-lucide="arrow-right" class="ml-2 h-4 w-4"></i>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Computer & Laptop Repairs Featured Operations Gallery on Index -->
  <section class="py-16 bg-zinc-950 text-white border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
        <div>
          <span class="text-xs font-bold uppercase tracking-widest text-maroon-400">Technical Expertise in Action</span>
          <h3 class="text-3xl font-extrabold text-white tracking-tight mt-1">Computer & Laptop Repair Operations</h3>
        </div>
        <a href="services.html" class="mt-4 md:mt-0 text-xs font-bold text-maroon-400 hover:text-maroon-300 flex items-center">
          View All Technical Services <i data-lucide="arrow-right" class="ml-1.5 h-4 w-4"></i>
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Photo 1: Motherboard Soldering -->
        <div class="bg-zinc-900 rounded-xl overflow-hidden border border-zinc-800 shadow-xl hover-lift group">
          <div class="h-56 overflow-hidden relative">
            <img src="assets/images/motherboard_soldering_repair.jpg" alt="Motherboard Micro Soldering" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90"></div>
            <div class="absolute bottom-3 left-3 right-3">
              <span class="text-xxs font-extrabold text-maroon-400 uppercase tracking-widest block">Micro-Soldering</span>
              <p class="text-sm font-bold text-white">Motherboard & Power IC Repair</p>
            </div>
          </div>
        </div>

        <!-- Photo 2: Laptop Hardware Repair -->
        <div class="bg-zinc-900 rounded-xl overflow-hidden border border-zinc-800 shadow-xl hover-lift group">
          <div class="h-56 overflow-hidden relative">
            <img src="assets/images/laptop_hardware_repair.jpg" alt="Laptop Component Repair" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90"></div>
            <div class="absolute bottom-3 left-3 right-3">
              <span class="text-xxs font-extrabold text-sky-400 uppercase tracking-widest block">Laptop Hardware</span>
              <p class="text-sm font-bold text-white">Mainboard & Component Servicing</p>
            </div>
          </div>
        </div>

        <!-- Photo 3: Computer & Laptop Accessories Infographic -->
        <div class="bg-zinc-900 rounded-xl overflow-hidden border border-zinc-800 shadow-xl hover-lift group">
          <div class="h-56 overflow-hidden relative bg-white">
            <img src="assets/images/computer_laptop_accessories_catalog.jpg" alt="Accessories Catalog" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-90"></div>
            <div class="absolute bottom-3 left-3 right-3">
              <span class="text-xxs font-extrabold text-emerald-400 uppercase tracking-widest block">Accessories</span>
              <p class="text-sm font-bold text-white">Batteries, Chargers, RAM & SSDs</p>
            </div>
          </div>
        </div>

        <!-- Photo 4: Desktop PC & Laptop Workstation Setup -->
        <div class="bg-zinc-900 rounded-xl overflow-hidden border border-zinc-800 shadow-xl hover-lift group">
          <div class="h-56 overflow-hidden relative">
            <img src="assets/images/desktop_laptop_setup.jpg" alt="Desktop PC Setup" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-90"></div>
            <div class="absolute bottom-3 left-3 right-3">
              <span class="text-xxs font-extrabold text-amber-400 uppercase tracking-widest block">Corporate IT</span>
              <p class="text-sm font-bold text-white">Workstation & Office PC Deployment</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Strength & Value Section -->
  <section class="py-20 bg-zinc-950 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,#059669_0%,transparent_30%)] opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        
        <!-- Core Strength Column -->
        <div class="space-y-6 animate-on-scroll">
          <div class="inline-block bg-maroon-600/20 text-maroon-400 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider">
            Our Core Strength
          </div>
          <h3 class="text-3xl font-extrabold tracking-tight">We are a precision-focused technology supply and support company</h3>
          
          <ul class="space-y-3.5 mt-6 text-zinc-300 text-sm font-light">
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Accurate part identification and matching</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Fast response and fulfillment</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Tested and verified components</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Professional Device & Equipment Repair Solutions</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Reliable technical support</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Consistent availability of essential parts</li>
          </ul>
        </div>

        <!-- Value to Organization Column -->
        <div class="space-y-6 animate-on-scroll animation-delay-200">
          <div class="inline-block bg-maroon-600/20 text-maroon-400 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider">
            Our Value To Your Organization
          </div>
          <h3 class="text-3xl font-extrabold tracking-tight">Maintain Smooth Operations</h3>
          <p class="text-zinc-400 text-sm font-light leading-relaxed">
            We focus on helping organizations maintain smooth operations through reliable supply and technical support. With Apex Signature, you benefit from:
          </p>

          <ul class="space-y-3.5 mt-4 text-zinc-300 text-sm font-light">
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Faster repairs through accurate parts delivery</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Reduced downtime and operational delays</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Excellence in Device & Equipment Repair</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Reliable access to quality components</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Professional technical assistance</li>
            <li class="flex items-center"><i data-lucide="check-circle-2" class="h-5 w-5 text-maroon-400 mr-3 flex-shrink-0"></i> Improved operational efficiency</li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <!-- Who We Serve Section -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600 mb-2">Our Clientele</h2>
        <h3 class="text-3xl font-extrabold text-zinc-900 tracking-tight">Who We Serve</h3>
        <p class="mt-4 text-zinc-500 font-light">Powering operations for a diverse range of technical and corporate organizations across Nigeria.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 animate-on-scroll">
        <!-- Client Card 1 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="shield-check" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">Banks & Financial Institutions</h5>
            <p class="text-sm text-zinc-500 mt-2">Providing ATM parts replenishment, teller printers, and vault biometric hardware repairs.</p>
          </div>
        </div>
        <!-- Client Card 2 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="wrench" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">ATM Engineers & Technicians</h5>
            <p class="text-sm text-zinc-500 mt-2">Direct wholesale source for belts, rollers, dispensers, and pin pads for field servicing.</p>
          </div>
        </div>
        <!-- Client Card 3 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="cpu" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">IT Service Providers</h5>
            <p class="text-sm text-zinc-500 mt-2">Reliable sub-contracting supply for networking switches, servers, and office workstations.</p>
          </div>
        </div>
        <!-- Client Card 4 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="award" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">Corporate Organizations</h5>
            <p class="text-sm text-zinc-500 mt-2">Complete desktop hardware procurement, backup UPS maintenance, and support consulting.</p>
          </div>
        </div>
        <!-- Client Card 5 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="users" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">Schools and Offices</h5>
            <p class="text-sm text-zinc-500 mt-2">Computer laboratories setup, admin accessories supply, and scanner hardware maintenance.</p>
          </div>
        </div>
        <!-- Client Card 6 -->
        <div class="p-6 bg-white rounded-xl border border-zinc-200 shadow-sm flex items-start space-x-4 hover-lift">
          <div class="p-3 bg-maroon-100 text-maroon-600 rounded-lg flex-shrink-0">
            <i data-lucide="shield-check" class="h-6 w-6"></i>
          </div>
          <div>
            <h5 class="text-lg font-bold text-zinc-900">Business Centers & Enterprises</h5>
            <p class="text-sm text-zinc-500 mt-2">Printers supply, biometric clocking machines repair, and general IT troubleshooting.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner Section -->
  <section class="py-16 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white relative">
    <div class="max-w-5xl mx-auto px-4 text-center space-y-6 relative z-10 animate-on-scroll">
      <h3 class="text-3xl sm:text-4xl font-extrabold">Need a Genuine Component or Expert Repair?</h3>
      <p class="text-zinc-300 font-light max-w-xl mx-auto text-sm sm:text-base">
        Submit details of the ATM brand or device needing attention, and get a professional pricing proposal within 2 hours.
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4 pt-2">
        <a href="contact.html" class="px-6 py-3.5 bg-maroon-600 hover:bg-maroon-500 text-white font-bold rounded-lg transition-all shadow-lg hover-lift">
          Request a Quote Now
        </a>
        <a href="https://wa.me/2348036286285" class="px-6 py-3.5 bg-zinc-900 border border-slate-700 hover:bg-slate-700 text-maroon-400 font-bold rounded-lg transition-all hover-lift">
          Chat Directly on WhatsApp
        </a>
      </div>
    </div>
  </section>

  <!-- Footer Section -->
  <footer class="bg-black text-zinc-400 pt-16 pb-10 border-t border-slate-900">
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
            <li><a href="training.html" class="hover:text-maroon-400 transition-colors">Training & Consulting</a></li>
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
            <li><a href="training.html" class="hover:text-maroon-400 transition-colors">Training & Consulting</a></li>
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
