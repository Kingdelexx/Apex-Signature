<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Technical Training & Corporate Consulting - Apex Signature</title>
  <meta name="description" content="Apex Signature Trading and Supplies Ltd offers professional hands-on ATM maintenance training, biometric hardware calibration, banking device repair courses, and technical consulting across Nigeria.">
  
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
  
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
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
          <a href="services.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Repair & Support</a>
          <a href="training.html" class="text-maroon-400 border-b-2 border-maroon-500 pb-1 px-1 transition-all">Training & Consulting</a>
          <a href="contact.html" class="text-zinc-300 hover:text-white pb-1 px-1 transition-all">Contact Us</a>
        </nav>

        <!-- CTA Header Button -->
        <div class="hidden lg:flex items-center space-x-4">
          <a href="#enrollment-section" class="px-5 py-2.5 bg-maroon-600 text-white rounded-lg font-semibold text-sm hover:bg-maroon-500 shadow-md shadow-maroon-950/50 hover:shadow-maroon-500/20 transition-all hover-lift">
            Enroll Now
          </a>
        </div>

        <!-- Mobile Hamburger Button -->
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
        <a href="services.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Repair & Support</a>
        <a href="training.html" class="bg-maroon-600/20 text-maroon-400 block px-3 py-3 rounded-md">Training & Consulting</a>
        <a href="contact.html" class="text-zinc-300 hover:bg-zinc-900 hover:text-white block px-3 py-3 rounded-md">Contact Us</a>
        <a href="#enrollment-section" class="w-full text-center block bg-maroon-600 text-white mt-4 px-4 py-3 rounded-md shadow-md">Enroll in Training</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative bg-black text-white py-20 md:py-28 overflow-hidden">
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#18181b_1px,transparent_1px),linear-gradient(to_bottom,#18181b_1px,transparent_1px)] bg-[size:4rem_4rem] opacity-20"></div>
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-maroon-600/10 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-10 left-1/4 w-96 h-96 bg-sky-600/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left Column: Hero Text -->
        <div class="lg:col-span-7 space-y-6 text-left animate-on-scroll">
          <div class="inline-flex items-center space-x-2 bg-maroon-600/20 text-maroon-400 px-4 py-1.5 rounded-full border border-maroon-500/30 text-xs font-semibold uppercase tracking-wider">
            <i data-lucide="graduation-cap" class="h-4 w-4"></i>
            <span>Practical Engineering & Corporate Advisory</span>
          </div>
          <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
            Technical Training & <span class="text-transparent bg-clip-text bg-gradient-to-r from-maroon-500 via-sky-400 to-cyan-300">Banking IT Consulting</span>
          </h1>
          <p class="text-base sm:text-lg text-zinc-300 font-light leading-relaxed">
            Apex Signature Trading & Supplies Ltd provides comprehensive hands-on training courses and expert technical consulting. We empower field engineers, bank IT technicians, corporate organizations, and independent technicians with practical hardware repair skills, micro-soldering, biometric calibration, and ATM maintenance capabilities across Nigeria.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 pt-2">
            <a href="#enrollment-section" class="inline-flex items-center justify-center px-6 py-3.5 bg-maroon-600 text-white rounded-lg font-bold text-base hover:bg-maroon-500 shadow-xl shadow-maroon-950/60 transition-all hover-lift">
              Enroll in Practical Training
              <i data-lucide="arrow-right" class="ml-2 h-5 w-5"></i>
            </a>
            <a href="#consulting-section" class="inline-flex items-center justify-center px-6 py-3.5 bg-zinc-900 text-zinc-200 border border-zinc-700 rounded-lg font-bold text-base hover:bg-zinc-800 transition-all hover-lift">
              <i data-lucide="briefcase" class="mr-2 h-5 w-5 text-maroon-400"></i>
              Corporate Consulting
            </a>
          </div>
        </div>

        <!-- Right Column: Hero Workshop Photo -->
        <div class="lg:col-span-5 relative mt-6 lg:mt-0 animate-on-scroll animation-delay-200">
          <div class="relative mx-auto max-w-md lg:max-w-none rounded-2xl overflow-hidden shadow-2xl accent-glow border border-zinc-800 p-2 bg-zinc-950/70">
            <img src="assets/images/training_classroom_workshop.jpg" alt="Apex Signature Practical ATM Hardware Maintenance Workshop Training" class="w-full h-80 sm:h-96 lg:h-[420px] rounded-xl object-cover object-center hover:scale-105 transition-transform duration-700">
            <div class="absolute bottom-4 left-4 right-4 p-4 rounded-xl glass-card-dark text-slate-100 flex items-center space-x-4 border border-white/10 shadow-xl backdrop-blur-md">
              <div class="p-3 bg-maroon-600 rounded-lg text-white shadow-md shadow-maroon-900/40">
                <i data-lucide="users" class="h-6 w-6"></i>
              </div>
              <div>
                <p class="text-xs text-maroon-400 uppercase tracking-widest font-semibold">Hands-On Learning</p>
                <p class="text-sm font-bold">Practical Workshop & Classroom Training</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Key Benefits Bar -->
  <section class="py-10 bg-zinc-950 border-y border-zinc-800 text-zinc-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="p-4 space-y-1">
          <div class="text-2xl sm:text-3xl font-extrabold text-white">100%</div>
          <div class="text-xs text-zinc-400 uppercase tracking-wider font-medium">Practical Hardware Lab</div>
        </div>
        <div class="p-4 space-y-1">
          <div class="text-2xl sm:text-3xl font-extrabold text-white">Multi-OEM</div>
          <div class="text-xs text-zinc-400 uppercase tracking-wider font-medium">Hyosung, NCR & Diebold</div>
        </div>
        <div class="p-4 space-y-1">
          <div class="text-2xl sm:text-3xl font-extrabold text-white">Certified</div>
          <div class="text-xs text-zinc-400 uppercase tracking-wider font-medium">Field Instructor Certification</div>
        </div>
        <div class="p-4 space-y-1">
          <div class="text-2xl sm:text-3xl font-extrabold text-white">On-Site</div>
          <div class="text-xs text-zinc-400 uppercase tracking-wider font-medium">Corporate Team Training</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Practical Training Modules Section -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 space-y-3 animate-on-scroll">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600">Technical Capability Development</h2>
        <h3 class="text-3xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight">Our Core Technical Training Programs</h3>
        <p class="text-zinc-600 text-sm font-light leading-relaxed">Designed for both beginner repair technicians and experienced field engineers seeking specialization in financial hardware, biometrics, teller machinery, and micro-soldering.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        
        <!-- Course Module 1: Biometric & BVN Calibration -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift group animate-on-scroll">
          <div>
            <div class="h-56 overflow-hidden relative bg-zinc-900">
              <img src="assets/images/training_biometric_scanner_calibration.jpg" alt="Biometric Scanner Calibration & Maintenance Training" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
              <span class="absolute top-3 left-3 bg-maroon-600 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Module 1</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-2.5 group-hover:text-maroon-600 transition-colors">Biometric Scanner & BVN Repair</h4>
              <p class="text-xs text-zinc-500 leading-relaxed font-light mb-4">Hands-on calibration of optical sensors, fingerprint scanner lens cleaning, connection firmware updates, and interface controller board replacement for Futronic, Digital Persona & Morpho units.</p>
              <ul class="space-y-2 text-xs text-zinc-600 border-t border-zinc-100 pt-3">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Optical Sensor Alignment</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Interface Cable Soldering</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Driver & Firmware Setup</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="#enrollment-section" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 hover:bg-maroon-600 text-white rounded-lg text-xs font-bold transition-all">
              Apply for Module 1
            </a>
          </div>
        </div>

        <!-- Course Module 2: PCB Board & Circuit Diagnostics -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift group animate-on-scroll animation-delay-200">
          <div>
            <div class="h-56 overflow-hidden relative bg-zinc-900">
              <img src="assets/images/training_pcb_board_repair.jpg" alt="PCB Board & Circuit Micro-Soldering Training" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
              <span class="absolute top-3 left-3 bg-sky-600 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Module 2</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-2.5 group-hover:text-maroon-600 transition-colors">PCB Micro-Soldering & IC Repair</h4>
              <p class="text-xs text-zinc-500 leading-relaxed font-light mb-4">Practical chip-level troubleshooting using multimeter probes, soldering irons, and hot-air rework stations. Repairing shorted power rails, broken PCB traces, and IC chips.</p>
              <ul class="space-y-2 text-xs text-zinc-600 border-t border-zinc-100 pt-3">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Multimeter Signal Tracing</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Power IC & Capacitor Replacement</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> SMD Component Soldering</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="#enrollment-section" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 hover:bg-maroon-600 text-white rounded-lg text-xs font-bold transition-all">
              Apply for Module 2
            </a>
          </div>
        </div>

        <!-- Course Module 3: Teller Printer & Mainboard Overhaul -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift group animate-on-scroll animation-delay-400">
          <div>
            <div class="h-56 overflow-hidden relative bg-zinc-900">
              <img src="assets/images/training_printer_scanner_overhaul.jpg" alt="Passbook Teller Printer & Mainboard Maintenance Training" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
              <span class="absolute top-3 left-3 bg-emerald-600 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Module 3</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-2.5 group-hover:text-maroon-600 transition-colors">Epson Teller Printer & Scanner Repair</h4>
              <p class="text-xs text-zinc-500 leading-relaxed font-light mb-4">Complete teardown, mainboard diagnostics, printhead pin alignment, gear mechanism overhaul, and feed roller replacement for Epson PLQ-20/PLQ-30 teller printers and check scanners.</p>
              <ul class="space-y-2 text-xs text-zinc-600 border-t border-zinc-100 pt-3">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Printhead Cleaning & Pin Replacement</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Gear Mechanism Alignment</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Mainboard Controller Repair</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="#enrollment-section" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 hover:bg-maroon-600 text-white rounded-lg text-xs font-bold transition-all">
              Apply for Module 3
            </a>
          </div>
        </div>

        <!-- Course Module 4: ATM Field Engineering -->
        <div class="bg-white rounded-2xl overflow-hidden border border-zinc-200 shadow-md flex flex-col justify-between hover-lift group animate-on-scroll animation-delay-600">
          <div>
            <div class="h-56 overflow-hidden relative bg-zinc-900">
              <img src="assets/images/training_circuit_diagnostics.jpg" alt="ATM Field Engineering & Module Repair Training" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
              <span class="absolute top-3 left-3 bg-amber-600 text-white text-xxs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider">Module 4</span>
            </div>
            <div class="p-6">
              <h4 class="text-xl font-bold text-zinc-900 mb-2.5 group-hover:text-maroon-600 transition-colors">ATM Field Engineering & Maintenance</h4>
              <p class="text-xs text-zinc-500 leading-relaxed font-light mb-4">On-site ATM field troubleshooting, cash dispenser cassette calibration, pick module belt replacement, EPP PIN pad installation, and error-code diagnostics for Hyosung, NCR & Diebold.</p>
              <ul class="space-y-2 text-xs text-zinc-600 border-t border-zinc-100 pt-3">
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Cash Dispenser & Cassette Calibration</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Motor & Sensor Belt Replacement</li>
                <li class="flex items-center"><i data-lucide="check-circle" class="h-3.5 w-3.5 text-maroon-600 mr-2 flex-shrink-0"></i> Field Error Code Diagnostics</li>
              </ul>
            </div>
          </div>
          <div class="p-6 pt-0">
            <a href="#enrollment-section" class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-zinc-950 hover:bg-maroon-600 text-white rounded-lg text-xs font-bold transition-all">
              Apply for Module 4
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Technical Consulting Services Section -->
  <section id="consulting-section" class="py-20 bg-zinc-950 text-white border-t border-zinc-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <!-- Left: Consulting Info -->
        <div class="lg:col-span-6 space-y-6 animate-on-scroll">
          <div class="inline-block bg-maroon-600/20 text-maroon-400 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest border border-maroon-500/30">
            Corporate IT & Banking Hardware Advisory
          </div>
          <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
            Strategic Technical Consulting for Banks & Organizations
          </h2>
          <p class="text-zinc-300 text-sm font-light leading-relaxed">
            Unplanned equipment downtime, incorrect hardware procurement, and slow field repairs significantly impact banking branch performance. Apex Signature provides specialized consulting to optimize hardware lifecycles, verify part compatibility, and audit technical maintenance workflows.
          </p>

          <div class="space-y-4 pt-2">
            <!-- Advisory Item 1 -->
            <div class="p-5 bg-zinc-900 rounded-xl border border-zinc-800 flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-maroon-600/20 text-maroon-400 rounded-lg flex-shrink-0 mt-0.5">
                <i data-lucide="shield-alert" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-base font-bold text-white">Preventative Maintenance & Uptime Planning</h4>
                <p class="text-xs text-zinc-400 mt-1 font-light leading-relaxed">Designing routine maintenance schedules for ATMs, teller passbook printers, and UPS power units to minimize unexpected branch downtime.</p>
              </div>
            </div>

            <!-- Advisory Item 2 -->
            <div class="p-5 bg-zinc-900 rounded-xl border border-zinc-800 flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-sky-600/20 text-sky-400 rounded-lg flex-shrink-0 mt-0.5">
                <i data-lucide="search" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-base font-bold text-white">Hardware Procurement & Parts Compatibility Audits</h4>
                <p class="text-xs text-zinc-400 mt-1 font-light leading-relaxed">Evaluating spare parts inventories and verifying exact model numbers before bulk purchases to eliminate ordering wrong components.</p>
              </div>
            </div>

            <!-- Advisory Item 3 -->
            <div class="p-5 bg-zinc-900 rounded-xl border border-zinc-800 flex items-start space-x-4 hover-lift">
              <div class="p-3 bg-emerald-600/20 text-emerald-400 rounded-lg flex-shrink-0 mt-0.5">
                <i data-lucide="user-check" class="h-6 w-6"></i>
              </div>
              <div>
                <h4 class="text-base font-bold text-white">Corporate Technician Upskilling Programs</h4>
                <p class="text-xs text-zinc-400 mt-1 font-light leading-relaxed">Customized on-site workshops for in-house corporate IT staff and field maintenance teams tailored to your specific hardware fleet.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Practical Workshop Classroom Photo Showcase -->
        <div class="lg:col-span-6 animate-on-scroll animation-delay-200">
          <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-zinc-800 bg-zinc-900 p-2">
            <img src="assets/images/training_classroom_workshop.jpg" alt="Apex Signature Practical Training Workshop Session" class="w-full h-auto rounded-xl object-cover hover:scale-105 transition-transform duration-700">
            <div class="p-6 bg-zinc-900/95 border-t border-zinc-800 rounded-b-xl space-y-3">
              <div class="flex items-center justify-between text-xs font-bold text-maroon-400 uppercase tracking-widest">
                <span>Practical Training Laboratory</span>
                <span>Block D2, Back of Aviation Plaza, Computer Village Ikeja Lagos, Nigeria.</span>
              </div>
              <p class="text-xs text-zinc-300 leading-relaxed font-light">
                Students participate in practical workbench teardowns, troubleshooting real hardware components under direct instruction from certified master technicians.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Training Enrollment & Consulting Request Section -->
  <section id="enrollment-section" class="py-20 bg-white border-t border-zinc-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white p-8 sm:p-10 rounded-2xl border border-zinc-200 shadow-2xl animate-on-scroll">
        <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
          <div class="inline-flex items-center space-x-2 bg-maroon-100 text-maroon-600 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
            <i data-lucide="pen-tool" class="h-4 w-4"></i>
            <span>Register Interest</span>
          </div>
          <h3 class="text-3xl font-extrabold text-zinc-900 tracking-tight">Enroll in Training or Book a Consultation</h3>
          <p class="text-xs text-zinc-500 leading-relaxed font-light">Fill out the registration form below. Our training program coordinator will contact you immediately with schedule options, syllabus details, and fees.</p>
        </div>

        <form id="training-enrollment-form" action="https://formspree.io/f/mgawqbko" method="POST" class="space-y-5">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label for="enroll-name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Full Name *</label>
              <input type="text" id="enroll-name" name="enroll-name" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. Emmanuel Okonkwo">
            </div>
            <div>
              <label for="enroll-email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address *</label>
              <input type="email" id="enroll-email" name="enroll-email" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. emmanuel@organization.com">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label for="enroll-phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Phone / WhatsApp Number *</label>
              <input type="tel" id="enroll-phone" name="enroll-phone" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="+234 800 000 0000">
            </div>
            <div>
              <label for="enroll-org" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Company / Institution Name</label>
              <input type="text" id="enroll-org" name="enroll-org" class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="e.g. First Tech Services / Self Employed">
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label for="enroll-program" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Selected Program / Service *</label>
              <select id="enroll-program" name="enroll-program" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
                <option value="" disabled selected>Select Program...</option>
                <option value="module-1">Module 1: Biometric & BVN Scanner Calibration</option>
                <option value="module-2">Module 2: PCB Micro-Soldering & IC Repair</option>
                <option value="module-3">Module 3: Epson Teller Printer & Scanner Repair</option>
                <option value="module-4">Module 4: ATM Field Engineering & Maintenance</option>
                <option value="all-modules">Full Master Technician Program (Modules 1-4)</option>
                <option value="corporate-consulting">Corporate IT & Hardware Advisory Consulting</option>
              </select>
            </div>
            <div>
              <label for="enroll-participants" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Number of Participants *</label>
              <select id="enroll-participants" name="enroll-participants" required class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all">
                <option value="1">1 Person (Individual Enrollment)</option>
                <option value="2-5">2 to 5 Persons (Small Team)</option>
                <option value="6-10">6 to 10 Persons (Corporate Group)</option>
                <option value="10+">10+ Persons (Custom On-Site Training)</option>
              </select>
            </div>
          </div>

          <div>
            <label for="enroll-notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Additional Technical Requirements / Questions</label>
            <textarea id="enroll-notes" name="enroll-notes" rows="3" class="w-full px-4 py-3 bg-white border border-zinc-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:border-maroon-500 transition-all" placeholder="Mention any specific ATM models, hardware types, or customized training requirements..."></textarea>
          </div>

          <button type="submit" class="w-full py-4 bg-maroon-600 hover:bg-maroon-500 text-white rounded-lg text-sm font-bold shadow-lg shadow-maroon-950/30 hover:shadow-maroon-500/30 transition-all hover-lift">
            Submit Registration / Inquiry
          </button>
          
          <div class="text-center pt-2">
            <p class="text-xs text-zinc-500">Need immediate assistance? <a href="https://wa.me/2348036286285" target="_blank" rel="noopener noreferrer" class="font-bold text-maroon-600 hover:underline">Chat with Training Coordinator on WhatsApp</a></p>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="py-20 bg-zinc-50 border-t border-zinc-200">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-14 space-y-2">
        <h2 class="text-xs font-bold uppercase tracking-widest text-maroon-600">Frequently Asked Questions</h2>
        <h3 class="text-3xl font-extrabold text-zinc-900">Training & Consulting FAQs</h3>
      </div>

      <div class="space-y-4">
        <!-- FAQ 1 -->
        <div class="faq-item bg-white rounded-xl border border-zinc-200/80 p-6 shadow-sm">
          <div class="faq-header flex justify-between items-center">
            <h4 class="text-base font-bold text-zinc-900">Where are the training sessions conducted?</h4>
            <i data-lucide="chevron-down" class="faq-icon h-5 w-5 text-zinc-500 transition-transform"></i>
          </div>
          <div class="faq-body mt-2">
            <p class="text-xs text-zinc-600 leading-relaxed">
              Our practical hands-on training sessions take place at our fully equipped hardware laboratory in Block D2, Back of Aviation Plaza, Computer Village Ikeja Lagos, Nigeria. For corporate clients and financial institutions with multiple technicians, we also offer customized on-site training directly at your regional office facilities.
            </p>
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="faq-item bg-white rounded-xl border border-zinc-200/80 p-6 shadow-sm">
          <div class="faq-header flex justify-between items-center">
            <h4 class="text-base font-bold text-zinc-900">Do participants receive a certificate upon completion?</h4>
            <i data-lucide="chevron-down" class="faq-icon h-5 w-5 text-zinc-500 transition-transform"></i>
          </div>
          <div class="faq-body mt-2">
            <p class="text-xs text-zinc-600 leading-relaxed">
              Yes, all participants who successfully complete the hands-on practical assessment and module evaluation receive an official Certificate of Technical Competence from Apex Signature Trading and Supplies Ltd.
            </p>
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="faq-item bg-white rounded-xl border border-zinc-200/80 p-6 shadow-sm">
          <div class="faq-header flex justify-between items-center">
            <h4 class="text-base font-bold text-zinc-900">Are prior technical skills required to enroll?</h4>
            <i data-lucide="chevron-down" class="faq-icon h-5 w-5 text-zinc-500 transition-transform"></i>
          </div>
          <div class="faq-body mt-2">
            <p class="text-xs text-zinc-600 leading-relaxed">
              We offer courses structured for both beginners and experienced technicians. Module 1 and Module 3 start with foundational hardware assembly, while Module 2 and Module 4 cover advanced micro-soldering and complex ATM field diagnostics.
            </p>
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="faq-item bg-white rounded-xl border border-zinc-200/80 p-6 shadow-sm">
          <div class="faq-header flex justify-between items-center">
            <h4 class="text-base font-bold text-zinc-900">How does the technical consulting service work for corporate clients?</h4>
            <i data-lucide="chevron-down" class="faq-icon h-5 w-5 text-zinc-500 transition-transform"></i>
          </div>
          <div class="faq-body mt-2">
            <p class="text-xs text-zinc-600 leading-relaxed">
              Our technical consulting begins with an operational audit of your current hardware fleet, spare parts management, and failure rates. We provide clear recommendations, part compatibility verifications, and custom training to minimize maintenance costs and branch downtime.
            </p>
          </div>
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
      <h3 class="text-xl font-extrabold text-zinc-900">Registration Submitted</h3>
      <p id="modal-message" class="text-xs text-zinc-500 leading-relaxed font-light">
        Thank you for registering for Apex Signature Technical Training & Consulting. Our training coordinator will contact you shortly with full course details.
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
            Apex Signature Trading and Supplies Ltd is an established, CAC-registered supplier specializing in genuine ATM parts, IT equipment, banking device repairs, and hands-on technical training across Nigeria.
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
            <li><a href="training.html" class="hover:text-maroon-400 transition-colors">Hardware Training & Advisory</a></li>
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
              <span class="text-xs">+234 803 628 6285</span>
            </li>
            <li class="flex items-center">
              <i data-lucide="mail" class="h-4 w-4 text-maroon-400 mr-2 flex-shrink-0"></i>
              <span class="text-xs">info@apexsignaturetechnology.com</span>
            </li>
            <li class="pt-2">
              <a href="https://wa.me/2348036286285" class="inline-flex items-center px-3 py-1 bg-maroon-900/30 text-maroon-400 border border-maroon-800/40 rounded text-xs hover:bg-maroon-950 transition-colors">
                <i data-lucide="message-square" class="h-3.5 w-3.5 mr-1.5"></i>
                WhatsApp Support
              </a>
            </li>
          </ul>
        </div>
      </div>

      <div class="pt-8 border-t border-zinc-900 text-center text-xs text-zinc-500 font-light flex flex-col sm:flex-row justify-between items-center gap-4">
        <p>&copy; 2026 Apex Signature Trading and Supplies Ltd. All rights reserved.</p>
        <p class="text-xxs text-zinc-400">NCR, Hyosung, Diebold Nixdorf, GRG, Vortex, Epson & Morpho are trademarks of their respective owners.</p>
      </div>
    </div>
  </footer>

  <script src="assets/js/main.js"></script>
  <script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Training enrollment form handler
    const trainingForm = document.getElementById('training-enrollment-form');
    if (trainingForm) {
      trainingForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        // Find submit button
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn ? submitBtn.innerHTML : 'Submit';
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.innerHTML = 'Processing...';
        }
        
        fetch(e.target.action, {
          method: e.target.method || 'POST',
          body: formData,
          headers: { 'Accept': 'application/json' }
        }).then(response => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
          }
          const modal = document.getElementById('success-modal');
          if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
          }
          e.target.reset();
        }).catch(err => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
          }
          alert('Submission failed. Please try again.');
        });
      });
    }

    const closeModalBtn = document.getElementById('close-modal-btn');
    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', () => {
        const modal = document.getElementById('success-modal');
        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      });
    }
  </script>
</body>
</html>
