<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elysian Skies Inc. - Aviation & Atmospheric Research</title>
  <link rel="icon" href="favicon.ico">
  <script src="https://cdn.tailwindcss.com?v=3.4.0"></script>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=pt-serif:400,800" rel="stylesheet" />
  <style>
    :root {
      --color-primary: hsl(141, 73%, 49%);
      --color-primary-light: hsl(141, 62%, 69%);
      --color-primary-dark: hsl(141, 73%, 34%);
      --color-secondary: hsl(172, 53%, 49%);
      --color-accent: hsl(322, 73%, 54%);
      --color-hero-background: #1a1a2e;
      --border-radius: 24px;
    }

    body {
      font-family: 'PT Serif', serif;
      font-weight: 400;
      color: #e0e0e0; /* Default text color for dark backgrounds */
      background-color: #121212; /* Darker base background */
    }

    h1, h2, h3, h4, h5, h6 {
      font-weight: 800;
    }

    /* Custom Tailwind Configuration */
    .gradient-text-primary {
      background: linear-gradient(90deg, var(--color-primary-light), var(--color-primary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      color: transparent;
    }

    .btn-gradient {
      background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
      color: #ffffff;
      padding: 1rem 2rem;
      border-radius: var(--border-radius);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .btn-gradient:hover {
      background: linear-gradient(135deg, var(--color-secondary), var(--color-primary));
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3), 0 0 30px var(--color-primary-light), 0 0 60px var(--color-secondary);
      transform: translateY(-2px);
    }

    .shadow-grow-primary:hover {
      box-shadow: 0 0 15px var(--color-primary-light), 0 0 30px var(--color-primary), 0 0 45px var(--color-primary-dark);
    }
    .shadow-grow-accent:hover {
      box-shadow: 0 0 15px var(--color-accent), 0 0 30px var(--color-accent), 0 0 45px var(--color-accent);
    }

    .card-glass {
      background: rgba(255, 255, 255, 0.08); /* Semi-transparent white */
      backdrop-filter: blur(10px);
      border-radius: var(--border-radius);
      border: 1px solid rgba(255, 255, 255, 0.15);
      transition: all 0.3s ease;
    }

    .card-glass:hover {
      transform: translateY(-5px);
      border-color: rgba(255, 255, 255, 0.3);
    }

    .radial-gradient-background-subtle {
      background: radial-gradient(circle at center, rgba(var(--color-primary-light-rgb), 0.1), transparent 70%);
    }

    /* For subtle background gradients on sections, adjust as needed */
    .section-gradient-bg-1 {
      background: linear-gradient(180deg, rgba(var(--color-hero-background-rgb), 0), var(--color-hero-background) 80%);
    }

    .section-gradient-bg-2 {
      background: linear-gradient(180deg, var(--color-hero-background), rgba(var(--color-hero-background-rgb), 0) 80%);
    }


    /* Icon containers squared */
    .icon-container-square {
      border-radius: 0;
      background: linear-gradient(45deg, var(--color-primary), var(--color-secondary));
      padding: 0.5rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .sticky-header {
      backdrop-filter: blur(15px);
      background-color: rgba(26, 26, 46, 0.7); /* Matching hero background with transparency */
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      z-index: 1000;
    }
    
    /* Ensure content contrast (WCAG AA) */
    .text-gray-200 { color: #e0e0e0; } /* Light grey for contrast on dark backgrounds */
    .text-white { color: #ffffff; }

    /* For images within cards/sections, subtle scale on hover */
    .hover-scale-img:hover {
      transform: scale(1.05);
      transition: transform 0.3s ease-in-out;
    }

    @media (prefers-reduced-motion: reduce) {
      .shadow-grow-primary:hover, .shadow-grow-accent:hover, .btn-gradient:hover, .card-glass:hover, .hover-scale-img:hover {
        transform: none;
        box-shadow: none;
      }
    }

    /* Custom Configuration for Tailwind CSS */
    .initial-tailwind-config {
      --tw-border-spacing-x: 0;
      --tw-border-spacing-y: 0;
      --tw-translate-x: 0;
      --tw-translate-y: 0;
      --tw-rotate: 0;
      --tw-skew-x: 0;
      --tw-skew-y: 0;
      --tw-scale-x: 1;
      --tw-scale-y: 1;
      --tw-pan-x: ;
      --tw-pan-y: ;
      --tw-pinch-zoom: ;
      --tw-scroll-snap-strictness: proximity;
      --tw-ordinal: ;
      --tw-slashed-zero: ;
      --tw-numeric-figure: ;
      --tw-numeric-spacing: ;
      --tw-numeric-fraction: ;
      --tw-ring-inset: ;
      --tw-ring-offset-width: 0px;
      --tw-ring-offset-color: #fff;
      --tw-ring-color: rgb(59 130 246 / 0.5);
      --tw-ring-offset-shadow: 0 0 #0000;
      --tw-ring-shadow: 0 0 #0000;
      --tw-shadow: 0 0 #0000;
      --tw-shadow-colored: 0 0 #0000;
      --tw-blur: ;
      --tw-brightness: ;
      --tw-contrast: ;
      --tw-grayscale: ;
      --tw-hue-rotate: ;
      --tw-invert: ;
      --tw-saturate: ;
      --tw-sepia: ;
      --tw-drop-shadow: ;
      --tw-backdrop-blur: ;
      --tw-backdrop-brightness: ;
      --tw-backdrop-contrast: ;
      --tw-backdrop-grayscale: ;
      --tw-backdrop-hue-rotate: ;
      --tw-backdrop-invert: ;
      --tw-backdrop-opacity: ;
      --tw-backdrop-saturate: ;
      --tw-backdrop-sepia: ;
    }
  </style>
</head>
<body class="initial-tailwind-config text-gray-200 antialiased">
  
  <header class="sticky-header fixed top-0 left-0 w-full z-50 py-4 lg:py-6">
    <nav class="container mx-auto px-4 flex flex-col lg:flex-row items-center justify-between">
      <div class="flex justify-between items-center w-full lg:w-auto mb-4 lg:mb-0">
        <a href="#" class="text-white text-3xl font-extrabold" style="font-weight: 800;"><span class="gradient-text-primary">Elysian Skies Inc.</span></a>
        <button class="lg:hidden text-white focus:outline-none" aria-label="Toggle navigation" onclick="document.getElementById('mobileMenu').classList.toggle('hidden');">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
        </button>
      </div>
      <div id="mobileMenu" class="hidden lg:flex flex-col lg:flex-row lg:items-center lg:space-x-8 mt-4 lg:mt-0 w-full lg:w-auto">
        <ul class="flex flex-col lg:flex-row items-center space-y-4 lg:space-y-0 lg:space-x-8 w-full lg:w-auto">
          <li class="w-full lg:w-auto"><a href="#services" class="block py-2 px-4 text-white hover:text-var(--color-primary-light) text-lg font-bold transition-colors">Services</a></li>
          <li class="w-full lg:w-auto"><a href="#technology" class="block py-2 px-4 text-white hover:text-var(--color-primary-light) text-lg font-bold transition-colors">Technology</a></li>
        </ul>
        <ul class="flex flex-col lg:flex-row items-center space-y-4 lg:space-y-0 lg:space-x-8 mt-4 lg:mt-0 w-full lg:w-auto lg:ml-8">
          <li class="w-full lg:w-auto"><a href="#impact" class="block py-2 px-4 text-white hover:text-var(--color-primary-light) text-lg font-bold transition-colors">Impact</a></li>
          <li class="w-full lg:w-auto"><a href="#contact" class="block py-2 px-4 text-white hover:text-var(--color-primary-light) text-lg font-bold transition-colors">Contact</a></li>
        </ul>
      </div>
    </nav>
  </header>
<main>
    
    <section id="home" class="relative overflow-hidden pt-32 pb-16 lg:pt-48 lg:pb-24" style="background-color: var(--color-hero-background);">
      <div class="relative z-10 container mx-auto px-4 flex flex-col lg:flex-row items-center justify-between min-h-[calc(100vh-6rem)]">
        <div class="lg:w-1/2 text-center lg:text-left mb-10 lg:mb-0">
          <h1 class="text-4xl lg:text-5xl xl:text-6xl font-extrabold leading-tight mb-6 text-white">Advanced Atmospheric Intelligence for <span class="gradient-text-primary">Elysian Skies Inc.</span> Partners</h1>
          <p class="text-lg lg:text-xl text-gray-300 mb-8 max-w-2xl mx-auto lg:mx-0">Empowering global businesses and governmental agencies with precision weather forecasting, drone-based aerial surveys, and transformative climate modeling.</p>
          <a href="#" class="btn-gradient inline-flex items-center text-lg font-bold group">
            Explore Datasets
            <svg class="ml-3 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
          </a>
        </div>
        <div class="lg:w-1/2 flex justify-center lg:justify-end">
          <img src="images/hero-atmospheric-research.jpeg" alt="Advanced drone soaring through heavily analyzed atmospheric weather patterns." width="640" height="640" class="rounded-[var(--border-radius)] shadow-2xl transition-transform duration-500 hover-scale-img">
        </div>
      </div>
    </section>

    
    <section id="services" class="py-20 lg:py-32 relative radial-gradient-background-subtle">
      <div class="container mx-auto px-4">
        <h2 class="text-4xl lg:text-5xl font-extrabold text-center mb-16 text-white"><span class="gradient-text-primary">Precision</span> Atmospheric Services</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="card-glass p-8 text-center flex flex-col items-center shadow-grow-primary">
            <div class="icon-container-square p-4 mb-6 rounded-none">
              <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                <path d="M12 2v6"/><path d="m19.3 5.3-2.7 2.7"/><path d="M22 12h-6"/><path d="m19.3 18.7-2.7-2.7"/><path d="M12 22v-6"/><path d="m4.7 18.7 2.7-2.7"/><path d="M2 12h6"/><path d="m4.7 5.3 2.7 2.7"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold mb-4 text-white">Weather Forecasting</h3>
            <p class="text-gray-300">Hyper-local, real-time meteorological predictions powered by advanced predictive algorithms.</p>
          </div>
          <div class="card-glass p-8 text-center flex flex-col items-center shadow-grow-primary">
            <div class="icon-container-square p-4 mb-6 rounded-none">
              <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                <path d="M3 3v18h18"/><path d="M18.7 8.3c-.9-1-2.1-1.4-3.4-1.3-.9.1-1.7.5-2.4 1.1L9 14l-4 4"/><path d="m10 10 4 4 2.5-2.5 4.5 4.5"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold mb-4 text-white">Data Analysis</h3>
            <p class="text-gray-300">Comprehensive atmospheric data processing translating raw metrics into actionable governmental policy directives.</p>
          </div>
          <div class="card-glass p-8 text-center flex flex-col items-center shadow-grow-primary">
            <div class="icon-container-square p-4 mb-6 rounded-none">
              <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                <path d="M12 17c3.9 0 7-3.1 7-7s-3.1-7-7-7-7 3.1-7 7 3.1 7 7 7Z"/><path d="M12 2v20"/><path d="M17 19c-2.4 1.7-5.6 1.7-8 0"/><path d="M14 10a2 2 0 1 0-4 0"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold mb-4 text-white">Aerial Surveys</h3>
            <p class="text-gray-300">Drone-based high-altitude surveys collecting vital multispectral environmental data.</p>
          </div>
          <div class="card-glass p-8 text-center flex flex-col items-center shadow-grow-primary">
            <div class="icon-container-square p-4 mb-6 rounded-none">
              <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white">
                <path d="M12 2c-3.31 0-6 2.69-6 6 0 2.92 1.3 5.56 3.39 7.4L12 22l2.61-4.6A8 8 0 0 0 18 8c0-3.31-2.69-6-6-6Z"/><path d="M12 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
              </svg>
            </div>
            <h3 class="text-2xl font-bold mb-4 text-white">Climate Modeling</h3>
            <p class="text-gray-300">Long-term environmental tracking and air quality monitoring to assess ecological sustainability.</p>
          </div>
        </div>
      </div>
    </section>

    
    <section id="technology" class="py-20 lg:py-32 section-gradient-bg-1">
      <div class="container mx-auto px-4 flex flex-col lg:flex-row items-center gap-16">
        <div class="lg:w-1/2 order-2 lg:order-1 text-center lg:text-left">
          <h2 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6 text-white"><span class="gradient-text-primary">Next-Generation</span> Aviation Technology at Elysian Skies Inc.</h2>
          <p class="text-lg text-gray-300 mb-8">Our proprietary atmospheric processor trackers and AI-driven telemetry feeds empower agencies with resilient, paradox-free aviation pipelines. From multi-era climate dataset harmonization to live drone swarm orchestration, our tech stack is unmatched.</p>
          <a href="#" class="btn-gradient inline-flex items-center text-lg font-bold group">
            View Technical Specs
            <svg class="ml-3 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
          </a>
        </div>
        <div class="lg:w-1/2 order-1 lg:order-2 flex justify-center lg:justify-end">
          <img src="images/technology-drone-telemetry.jpeg" alt="Atmospheric telemetry data overlaid on aviation dashboard." width="768" height="512" class="rounded-[var(--border-radius)] shadow-2xl transition-transform duration-500 hover-scale-img">
        </div>
      </div>
    </section>

    
    <section id="impact" class="py-20 lg:py-32 section-gradient-bg-2">
      <div class="container mx-auto px-4">
        <h2 class="text-4xl lg:text-5xl font-extrabold text-center mb-16 text-white">Trusted by <span class="gradient-text-primary">Global Agencies</span></h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="card-glass p-8 flex flex-col items-center text-center shadow-grow-accent">
            <img src="images/testimonial-director-one.jpeg" alt="Portrait of Dr. Anya Sharma, Director of Environmental Policy." width="128" height="128" class="rounded-full mb-6 border-4 border-var(--color-primary) hover-scale-img">
            <p class="text-lg italic text-gray-200 mb-4">"Elysian Skies Inc. completely overhauled our air quality monitoring. Their drone surveys provided granularity we didn't know was possible."</p>
            <p class="font-bold text-white">- Dr. Anya Sharma, Director of Environmental Policy, Government Agency</p>
          </div>
          <div class="card-glass p-8 flex flex-col items-center text-center shadow-grow-accent">
            <img src="images/testimonial-pilot-two.jpeg" alt="Portrait of Captain Kenji Tanaka, Chief Operations Officer." width="128" height="128" class="rounded-full mb-6 border-4 border-var(--color-secondary) hover-scale-img">
            <p class="text-lg italic text-gray-200 mb-4">"The climate modeling accuracy we receive sets the standard for our international aviation routes. Truly exceptional data."</p>
            <p class="font-bold text-white">- Captain Kenji Tanaka, Chief Operations Officer, Global Airlines</p>
          </div>
          <div class="card-glass p-8 flex flex-col items-center text-center shadow-grow-accent">
            <img src="images/testimonial-coordinator-three.jpeg" alt="Portrait of Ms. Elena Petrov, Regional Emergency Coordinator." width="128" height="128" class="rounded-full mb-6 border-4 border-var(--color-accent) hover-scale-img">
            <p class="text-lg italic text-gray-200 mb-4">"Integrating their real-time weather APIs into our regional emergency response framework saved countless lives during severe weather events."</p>
            <p class="font-bold text-white">- Ms. Elena Petrov, Regional Emergency Coordinator, Public Safety Department</p>
          </div>
        </div>
      </div>
    </section>

    
    <section id="contact" class="bg-[var(--color-hero-background)] py-20 lg:py-32">
      <div class="container mx-auto px-4">
        <h2 class="text-4xl lg:text-5xl font-extrabold text-center mb-6 text-white">Collaborate with <span class="gradient-text-primary">Elysian Skies Inc.</span></h2>
        <p class="text-lg text-center mb-16 text-gray-300">Initiate advanced data collection and consultation for your organizational needs.</p>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
          <div class="card-glass p-8 flex flex-col justify-center">
            <h3 class="text-3xl font-bold mb-6 text-white">Reach Out to Our Experts</h3>
            <p class="text-lg text-gray-300 mb-4 flex items-start">
              <svg class="w-6 h-6 mr-3 text-var(--color-primary) flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243m10.607-10.607l-4.243 4.243m0 0L10.59 21.409a2 2 0 01-2.828 0l-4.243-4.243m10.607-10.607a5 5 0 11-7.071 0m7.071 0a5 5 0 10-7.071 0"></path></svg>
              18 Woodbine Street, New York, New York 11221, USA
            </p>
            <p class="text-lg text-gray-300 mb-4 flex items-center">
              <svg class="w-6 h-6 mr-3 text-var(--color-primary) flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
              <a href="tel:+12742514841" class="hover:text-white transition-colors">+12742514841</a>
            </p>
            <p class="text-lg text-gray-300 mb-6 flex items-center">
              <svg class="w-6 h-6 mr-3 text-var(--color-primary) flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
              <a href="mailto:info@<?php echo $_SERVER['HTTP_HOST']; ?>" class="hover:text-white transition-colors">info@<?php echo $_SERVER['HTTP_HOST']; ?></a>
            </p>
            <div class="aspect-w-16 aspect-h-9 w-full mt-8">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12097.66986518177!2d-73.95758365!3d40.712776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259837c729227%3A0xe5a2a2e5d9d7e3a0!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sus!4v1701509370000!5m2!1sen!2sus" 
                width="100%" 
                height="300" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                class="rounded-[var(--border-radius)]"
                ></iframe>
            </div>
          </div>

          <div class="card-glass p-8">
            <h3 class="text-3xl font-bold mb-6 text-white">Send Us an Inquiry</h3>
            <form action="#" method="POST" class="space-y-6">
              <div>
                <input type="text" placeholder="Agency / Company Name" required class="w-full p-4 bg-transparent border border-gray-600 rounded-[var(--border-radius)] text-white focus:ring-2 focus:ring-var(--color-primary) focus:border-transparent transition-all">
              </div>
              <div>
                <input type="email" placeholder="Official Email Address" required class="w-full p-4 bg-transparent border border-gray-600 rounded-[var(--border-radius)] text-white focus:ring-2 focus:ring-var(--color-primary) focus:border-transparent transition-all">
              </div>
              <div>
                <textarea placeholder="Describe your research or monitoring requirements..." required rows="6" class="w-full p-4 bg-transparent border border-gray-600 rounded-[var(--border-radius)] text-white focus:ring-2 focus:ring-var(--color-primary) focus:border-transparent transition-all"></textarea>
              </div>
              <div>
                <button type="submit" class="btn-gradient w-full inline-flex items-center justify-center text-lg font-bold group">
                  Initialize Inquiry
                  <svg class="ml-3 w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="bg-[#212529] text-white py-10">
    <div class="container mx-auto px-4 text-center">
      <p class="mb-4">© 2024 Elysian Skies Inc.. Advanced Atmospheric Research. All rights reserved.</p>
      <div class="flex flex-wrap justify-center space-x-4">
        <a href="./privacy.html" class="text-gray-300 hover:text-white transition-colors">Privacy Policy</a>
        <a href="./tos.html" class="text-gray-300 hover:text-white transition-colors">Terms of Service</a>
      </div>
    </div>
  </footer>

  
  <div id="consent_cookieConsent" class="fixed bottom-0 left-0 w-full bg-gray-800 text-white p-4 flex items-center justify-between shadow-lg z-50 transform translate-y-full transition-transform duration-500 ease-out">
    <p class="text-sm">We use cookies to ensure you get the best experience on our website. By continuing to use this site, you accept our use of cookies. For more details, please see our <a href="./privacy.html" class="underline hover:text-blue-400">Privacy Policy</a>.</p>
    <button id="consent_acceptCookies" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md ml-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">Accept</button>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const cookieBanner = document.getElementById('consent_cookieConsent');
      const acceptButton = document.getElementById('consent_acceptCookies');
      const cookieName = 'consent_accepted_cookies';

      // Function to set a cookie
      function setCookie(name, value, days) {
        let expires = "";
        if (days) {
          const date = new Date();
          date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
          expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "")  + expires + "; path=/; SameSite=Lax";
      }

      // Function to get a cookie
      function getCookie(name) {
        const nameEQ = name + "=";
        const ca = document.cookie.split(';');
        for(let i=0; i < ca.length; i++) {
          let c = ca[i];
          while (c.charAt(0) === ' ') c = c.substring(1, c.length);
          if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
      }

      // Check if the cookie has been accepted
      if (!getCookie(cookieName)) {
        setTimeout(() => {
          cookieBanner.classList.remove('translate-y-full');
        }, 1000); // Delay for better user experience
      }

      // Event listener for the accept button
      acceptButton.addEventListener('click', () => {
        setCookie(cookieName, 'true', 365); // Cookie lasts for 1 year
        cookieBanner.classList.add('translate-y-full');
        setTimeout(() => {
          cookieBanner.style.display = 'none'; // Hide completely after animation
        }, 500); // Match transition duration
      });
    });
  </script>
</body>
</html>