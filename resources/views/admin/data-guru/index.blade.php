<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Data Guru BK | BK Care SMK Budi Bakti Ciwidey</title>
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes"
    />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome 6 -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    />

    <!-- Google Font: Plus Jakarta Sans -->
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap"
      rel="stylesheet"
    />

    <style>
      * {
        font-family: "Plus Jakarta Sans", sans-serif;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        background:
          radial-gradient(
            circle at 0% 0%,
            rgba(79, 141, 184, 0.08) 0%,
            transparent 50%
          ),
          radial-gradient(
            circle at 100% 0%,
            rgba(111, 174, 217, 0.08) 0%,
            transparent 50%
          ),
          radial-gradient(
            circle at 100% 100%,
            rgba(79, 141, 184, 0.06) 0%,
            transparent 50%
          ),
          radial-gradient(
            circle at 0% 100%,
            rgba(111, 174, 217, 0.06) 0%,
            transparent 50%
          ),
          linear-gradient(145deg, #f8fcff 0%, #f0f7fc 100%);
      }

      /* Glassmorphism Effects */
      .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 20px 40px -15px rgba(79, 141, 184, 0.15);
      }

      .glass-card-deep {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 0 25px 50px -12px rgba(23, 35, 91, 0.25);
      }

      /* Text Gradient - BRAND COLORS */
      .text-gradient {
        background: linear-gradient(
          145deg,
          #17235b 0%,
          #2a4a7a 50%,
          #4f8db8 100%
        );
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% auto;
        animation: shine 8s linear infinite;
      }

      @keyframes shine {
        0% {
          background-position: 0% 50%;
        }
        50% {
          background-position: 100% 50%;
        }
        100% {
          background-position: 0% 50%;
        }
      }

      /* Card Hover Effects */
      .dashboard-card {
        transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
      }

      .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px -15px rgba(79, 141, 184, 0.25);
      }

      /* Sidebar Menu Active - BRAND BLUE */
      .menu-active {
        background: linear-gradient(90deg, #4f8db8, #6faed9);
        color: white;
        box-shadow: 0 10px 20px -5px rgba(79, 141, 184, 0.3);
      }

      .menu-item {
        transition: all 0.3s ease;
        border-radius: 12px;
      }

      .menu-item:hover {
        background: rgba(79, 141, 184, 0.1);
        color: #17235b;
      }

      .submenu-item {
        transition: all 0.2s ease;
        border-radius: 8px;
        font-size: 0.8rem;
      }

      .submenu-item:hover {
        background: #f1f5f9;
        color: #4f8db8;
      }

      /* Custom Scrollbar - BRAND BLUE */
      ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
      }

      ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
      }

      ::-webkit-scrollbar-thumb {
        background: #4f8db8;
        border-radius: 10px;
      }

      ::-webkit-scrollbar-thumb:hover {
        background: #17235b;
      }

      /* Floating Animation */
      .floating {
        animation: float 6s ease-in-out infinite;
      }

      @keyframes float {
        0%,
        100% {
          transform: translateY(0px);
        }
        50% {
          transform: translateY(-8px);
        }
      }

      /* SMK Badge - BRAND YELLOW */
      .smk-badge {
        background: rgba(250, 204, 21, 0.15);
        color: #17235b;
        border: 1px solid rgba(250, 204, 21, 0.3);
      }

      /* Button Primary - BRAND BLUE */
      .btn-primary {
        background: linear-gradient(145deg, #4f8db8, #6faed9);
        color: white;
        transition: all 0.3s ease;
      }

      .btn-primary:hover {
        background: linear-gradient(145deg, #3a6b8c, #4f8db8);
        box-shadow: 0 10px 20px -5px rgba(79, 141, 184, 0.4);
      }

      /* Table Styles */
      .table-header {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
      }

      .table-row {
        transition: all 0.2s ease;
      }

      .table-row:hover {
        background: rgba(79, 141, 184, 0.05);
      }

      .table-cell {
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
      }

      /* RESPONSIVE FIXES */
      .sidebar-desktop {
        position: sticky;
        top: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
      }

      .inner-sidebar {
        display: flex;
        flex-direction: column;
        height: 100%;
        max-height: 100vh;
        overflow-y: auto;
      }

      .sidebar-mobile {
        position: fixed;
        left: -100%;
        top: 0;
        width: 85%;
        max-width: 320px;
        height: 100vh;
        z-index: 50;
        transition: left 0.3s ease;
      }

      .sidebar-mobile.active {
        left: 0;
      }

      .mobile-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        z-index: 40;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
      }

      .mobile-overlay.active {
        opacity: 1;
        visibility: visible;
      }

      @media (max-width: 768px) {
        .table-responsive {
          overflow-x: auto;
          -webkit-overflow-scrolling: touch;
        }
      }
    </style>
  </head>

  <body class="font-sans text-gray-700 overflow-x-hidden">
    <!-- PROFILE POPUP -->
    <div id="profilePopup" class="profile-popup z-[9999]" style="display: none">
      <!-- Sama seperti dashboard admin -->
    </div>

    <!-- POPUP OVERLAY -->
    <div
      id="popupOverlay"
      class="popup-overlay"
      onclick="closeProfilePopup()"
      style="display: none"
    ></div>

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div
      id="mobileOverlay"
      class="mobile-overlay"
      onclick="toggleSidebar()"
    ></div>

    <!-- MOBILE SIDEBAR -->
    <div id="mobileSidebar" class="sidebar-mobile">
      <div
        class="h-full w-full glass-card-deep rounded-r-2xl p-5 flex flex-col overflow-y-auto border-r border-white/40 shadow-2xl"
      >
        <!-- LOGO & IDENTITAS SMK -->
        <div class="flex items-center gap-3 pb-5 border-b border-[#4F8DB8]/20">
          <div class="relative group">
            <div
              class="absolute -inset-2 bg-gradient-to-r from-[#4F8DB8]/30 to-[#6FAED9]/30 rounded-full blur-xl opacity-0 group-hover:opacity-100 transition-opacity"
            ></div>
            <img
              src="{{ asset('img/LOGO BK.png') }}"
              alt="BK Care Admin"
              class="h-10 w-auto relative z-10"
              onerror="this.src='https://via.placeholder.com/120x48/17235b/ffffff?text=BK+CARE'"
            />
          </div>
          <div class="flex flex-col">
            <span class="smk-badge text-[10px] px-2 py-0.5 rounded-full">
              SMK Budi Bakti Ciwidey
            </span>
          </div>
        </div>

        <!-- MENU NAVIGASI MOBILE -->
        <nav class="flex-1 overflow-y-auto py-5 space-y-1 text-sm">
          <a
            href="{{ route('admin.dashboard') }}"
            class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
          >
            <i class="fa-solid fa-chart-pie w-5 text-center text-[#4F8DB8]"></i>
            <span>Dashboard</span>
          </a>

          <!-- Data Master -->
          <div class="space-y-1">
            <button
              onclick="toggleMobileMenu('dataMasterMobile')"
              class="menu-item w-full flex items-center justify-between px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all menu-active"
            >
              <div class="flex items-center gap-3">
                <i class="fa-solid fa-database w-5 text-center text-white"></i>
                <span class="font-medium text-white">Data Master</span>
              </div>
              <i
                class="fas fa-chevron-down text-xs text-white transition-transform duration-300"
                id="chevron-dataMasterMobile"
              ></i>
            </button>
            <div id="dataMasterMobile" class="ml-6 mt-1 space-y-1">
              <a
                href="{{ route('data-guru.index') }}"
                class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#4F8DB8]/10 text-[#4F8DB8] font-medium pl-9"
              >
                <span class="w-1 h-1 bg-[#4F8DB8] rounded-full"></span>
                <span class="text-sm">Data Guru BK</span>
                <span
                  class="ml-auto bg-[#4F8DB8]/10 text-[#4F8DB8] text-[10px] px-1.5 py-0.5 rounded-full"
                  >8</span
                >
              </a>
              <a
                href="{{ route('data-wali-kelas.index') }}"
                class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-600 hover:bg-[#4F8DB8]/10 transition-all pl-9"
              >
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <span class="text-sm">Data Wali Kelas</span>
              </a>
              <a
                href="{{ route('data-siswa.index') }}"
                class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-600 hover:bg-[#4F8DB8]/10 transition-all pl-9"
              >
                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                <span class="text-sm">Data Siswa</span>
              </a>
            </div>
          </div>


          <a
            href="laporan.html"
            class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
          >
            <i
              class="fa-solid fa-file-lines w-5 text-center text-[#4F8DB8]"
            ></i>
            <span class="font-medium">Laporan Konseling</span>
          </a>

          <div class="border-t border-[#4F8DB8]/20 my-4"></div>

          <a
            href="index.html"
            target="_blank"
            class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
          >
            <i class="fa-solid fa-globe w-5 text-center text-[#4F8DB8]"></i>
            <span class="font-medium">View Website</span>
          </a>
        </nav>

        <!-- PROFILE ADMIN MOBILE -->
        <div
          onclick="openProfilePopup()"
          class="profile-card rounded-2xl p-4 mt-2 relative overflow-hidden cursor-pointer transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl group"
          style="background: linear-gradient(145deg, #17235b, #1e3a5f)"
        >
          <div class="relative z-10 flex items-center gap-3">
            <div class="relative">
              <div
                class="w-12 h-12 rounded-full bg-gradient-to-br from-[#4F8DB8] to-[#6FAED9] p-1"
              >
                <div
                  class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden"
                >
                  <img
                    src="https://ui-avatars.com/api/?name=Admin+BK&background=17235b&color=fff&size=80&bold=true"
                    alt="Admin"
                    class="w-full h-full object-cover"
                  />
                </div>
              </div>
              <span
                class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full flex items-center justify-center"
              >
                <i class="fa-solid fa-check text-white text-[8px]"></i>
              </span>
            </div>
            <div class="flex-1">
              <div class="flex items-center gap-2">
                <h4 class="text-white font-bold text-sm">Admin BK</h4>
                <span
                  class="bg-white/20 text-[10px] px-1.5 py-0.5 rounded-full text-white"
                  >Super</span
                >
              </div>
              <p class="text-white/80 text-xs mb-0.5 truncate">
                admin.bk@smkbudibakti.sch.id
              </p>
            </div>
            <div
              class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center text-white group-hover:bg-white/40 transition-all"
            >
              <i class="fa-solid fa-chevron-right text-xs"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN CONTAINER -->
    <div class="flex min-h-screen relative">
      <!-- DECORATIVE BACKGROUND ELEMENTS -->
      <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div
          class="absolute top-20 left-10 w-96 h-96 bg-[#4F8DB8]/10 rounded-full blur-3xl floating"
        ></div>
        <div
          class="absolute bottom-20 right-10 w-[500px] h-[500px] bg-[#6FAED9]/10 rounded-full blur-3xl floating"
          style="animation-delay: -3s"
        ></div>
        <div
          class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-gradient-to-r from-[#4F8DB8]/5 to-[#6FAED9]/5 rounded-full blur-3xl"
        ></div>
      </div>

      <!-- ================= SIDEBAR DESKTOP - SAMA PERSIS DENGAN DASHBOARD ================= -->
      <aside class="hidden lg:block sidebar-desktop z-10">
        <div
          class="inner-sidebar glass-card-deep rounded-2xl m-4 p-5 w-80 border border-white/40 shadow-2xl"
        >
          <!-- LOGO & BRAND -->
        <div class="flex items-center gap-3 pb-5 border-b border-[#4F8DB8]/20">
          <div class="relative group">
            <div
              class="absolute -inset-2 bg-gradient-to-r from-[#4F8DB8]/30 to-[#6FAED9]/30 rounded-full blur-xl opacity-0 group-hover:opacity-100 transition-opacity"
            ></div>
            <img
              src="{{ asset('img/LOGO BK.png') }}"
              alt="BK Care Admin"
              class="h-10 w-auto relative z-10"
              onerror="this.src='https://via.placeholder.com/120x48/17235b/ffffff?text=BK+CARE'"
            />
          </div>
          <div class="flex flex-col">
            <span class="smk-badge text-[10px] px-2 py-0.5 rounded-full">
              SMK Budi Bakti Ciwidey
            </span>
          </div>
        </div>

          <!-- MENU NAVIGASI DESKTOP -->
          <nav class="flex-1 overflow-y-auto py-5 space-y-1 text-sm">
            <!-- Dashboard -->
            <a
              href="{{ route('admin.dashboard') }}"
              class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
            >
              <i
                class="fa-solid fa-chart-pie w-5 text-center text-[#4F8DB8]"
              ></i>
              <span class="font-medium">Dashboard</span>
            </a>

            <!-- Data Master - ACTIVE -->
            <div class="space-y-1">
              <button
                onclick="toggleMenu('dataMaster')"
                class="menu-item w-full flex items-center justify-between px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all menu-active"
              >
                <div class="flex items-center gap-3">
                  <i
                    class="fa-solid fa-database w-5 text-center text-white"
                  ></i>
                  <span class="font-medium text-white">Data Master</span>
                </div>
                <i
                  class="fas fa-chevron-down text-xs text-white transition-transform duration-300"
                  id="chevron-dataMaster"
                ></i>
              </button>
              <div id="dataMaster" class="ml-6 mt-1 space-y-1">
                <a
                  href="{{ route('data-guru.index') }}"
                  class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl bg-[#4F8DB8]/10 text-[#4F8DB8] font-medium pl-9"
                >
                  <span class="w-1 h-1 bg-[#4F8DB8] rounded-full"></span>
                  <span class="text-sm">Data Guru BK</span>
                </a>
                <a
                  href="{{ route('data-wali-kelas.index') }}"
                  class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-600 hover:bg-[#4F8DB8]/10 transition-all pl-9"
                >
                  <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                  <span class="text-sm">Data Wali Kelas</span>
                </a>
                <a
                  href="{{ route('data-siswa.index') }}"
                  class="submenu-item flex items-center gap-3 px-4 py-2.5 rounded-xl text-gray-600 hover:bg-[#4F8DB8]/10 transition-all pl-9"
                >
                  <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                  <span class="text-sm">Data Siswa</span>
                </a>
              </div>
            </div>


            <a
              href="laporan.html"
              class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
            >
              <i
                class="fa-solid fa-file-lines w-5 text-center text-[#4F8DB8]"
              ></i>
              <span class="font-medium">Laporan Konseling</span>
            </a>

            <div class="border-t border-[#4F8DB8]/20 my-4"></div>

            <a
              href="index.html"
              target="_blank"
              class="menu-item flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-[#4F8DB8]/10 transition-all"
            >
              <i class="fa-solid fa-globe w-5 text-center text-[#4F8DB8]"></i>
              <span class="font-medium">View Website</span>
            </a>
          </nav>

          <!-- PROFILE ADMIN - DESKTOP (SIMPLE ELEGANT) -->
          <div class="relative mt-2 group">
            <div
              onclick="openProfilePopup()"
              class="relative overflow-hidden cursor-pointer rounded-2xl p-4 bg-white hover:bg-gray-50 border border-gray-200/80 hover:border-[#4F8DB8]/30 shadow-sm hover:shadow-md transition-all duration-300"
            >
              <div class="relative z-10 flex items-center gap-3">
                <!-- AVATAR -->
                <div class="relative">
                  <div
                    class="w-12 h-12 rounded-full bg-gradient-to-br from-[#4F8DB8]/10 to-[#6FAED9]/10 flex items-center justify-center overflow-hidden border border-[#4F8DB8]/20"
                  >
                    <img
                      src="https://ui-avatars.com/api/?name=Admin+BK&background=4F8DB8&color=fff&size=80&bold=true"
                      class="w-full h-full object-cover"
                      alt="Admin BK"
                    />
                  </div>
                  <span
                    class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full"
                  ></span>
                </div>

                <!-- INFO -->
                <div class="flex-1">
                  <div class="flex items-center gap-2">
                    <h4 class="text-gray-900 font-semibold text-sm">
                      Admin BK
                    </h4>
                    <span
                      class="bg-[#4F8DB8]/10 text-[#4F8DB8] text-[10px] px-2 py-0.5 rounded-full font-medium"
                    >
                      Super
                    </span>
                  </div>
                  <div class="flex items-center gap-1 mt-0.5">
                    <i
                      class="fa-solid fa-location-dot text-[#4F8DB8] text-[9px]"
                    ></i>
                    <span class="text-gray-400 text-[9px]"
                      >SMK Budi Bakti Ciwidey</span
                    >
                  </div>
                </div>

                <!-- ARROW -->
                <div
                  class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 group-hover:bg-[#4F8DB8] group-hover:text-white transition-all duration-300"
                >
                  <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </div>
              </div>
            </div>

            <!-- LOGOUT BUTTON -->
            <button
              onclick="logout()"
              class="mt-2 w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl text-xs font-medium bg-white border border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition-all duration-200"
            >
              <i class="fa-solid fa-right-from-bracket text-[11px]"></i>
              Logout
            </button>
          </div>
        </div>
      </aside>

      <!-- ================= MAIN CONTENT - DATA GURU BK ================= -->
      <main
        class="flex-1 overflow-y-auto p-4 md:p-6 space-y-4 md:space-y-6 relative z-10 lg:ml-0"
      >
        <!-- TOP BAR -->
        <div
          class="glass-card-deep rounded-xl md:rounded-2xl p-3 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border border-white/40 shadow-xl"
        >
          <div class="flex items-center gap-2 md:gap-3">
            <!-- Mobile Menu Button -->
            <button
              onclick="toggleSidebar()"
              class="lg:hidden w-9 h-9 md:w-10 md:h-10 bg-white/80 backdrop-blur-sm rounded-xl border border-white/50 flex items-center justify-center text-[#17235b] hover:bg-[#4F8DB8] hover:text-white transition-all"
            >
              <i class="fa-solid fa-bars text-lg"></i>
            </button>

            <div
              class="w-10 h-10 md:w-12 md:h-12 bg-gradient-to-br from-[#4F8DB8] to-[#6FAED9] rounded-xl flex items-center justify-center text-white text-lg md:text-xl shadow-lg"
            >
              <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
              <h2 class="font-extrabold text-[#17235b] text-base md:text-xl">
                <span class="text-gradient">Data Master</span>
              </h2>
              <p
                class="text-[10px] md:text-xs text-gray-500 flex items-center gap-1 md:gap-2"
              >
                <i class="fa-regular fa-folder-open text-[#4F8DB8]"></i>
                <span>Data Guru BK SMK Budi Bakti Ciwidey</span>
              </p>
            </div>
          </div>

          <!-- BREADCRUMB -->
          <div
            class="flex items-center gap-2 text-xs text-gray-400 self-end sm:self-auto"
          >
            <span>Admin</span>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span>Data Master</span>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
            <span class="text-[#4F8DB8] font-medium">Data Guru BK</span>
          </div>
        </div>

        <!-- HEADER CARD + BUTTON TAMBAH -->
        <div
          class="flex flex-col sm:flex-row items-start sm:items-center gap-4"
        >
          <!-- INFO CARD -->
          <div
            class="glass-card-deep rounded-xl p-4 flex-1 flex items-center gap-4 border border-white/40 shadow-md"
          >
            <div
              class="w-12 h-12 bg-[#4F8DB8]/10 rounded-xl flex items-center justify-center"
            >
              <i class="fa-solid fa-user-tie text-[#4F8DB8] text-xl"></i>
            </div>
            <div>
              <h3 class="font-semibold text-[#17235b]">Total Guru BK Aktif</h3>
              <div class="flex items-baseline gap-2">
                <span class="text-2xl font-bold text-[#17235b]">{{ $totalGuruBk }}</span>
                <span class="text-xs text-gray-500">guru BK</span>
                <span
                  class="ml-2 text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full"
                  >Bersertifikat</span
                >
              </div>
            </div>
          </div>

              <!-- BUTTON TAMBAH -->
              <a href="{{ route('data-guru.create') }}"
              class="flex items-center gap-2 px-6 py-3.5 bg-gradient-to-r from-[#4F8DB8] to-[#6FAED9] text-white text-sm font-semibold rounded-xl hover:shadow-lg hover:shadow-[#4F8DB8]/30 transition-all duration-300 hover:scale-[1.02] shadow-md"
            >
              <i class="fas fa-plus-circle"></i>
              Tambah Guru BK
            </a>
        </div>

        <!-- ================= TABLE DATA GURU BK ================= -->
        <div
          class="glass-card-deep rounded-xl md:rounded-2xl p-4 md:p-6 border border-white/40 shadow-xl"
        >
          <!-- SEARCH BAR -->
          <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6"
          >

          {{-- search --}}
      <form method="GET" action="{{ route('data-guru.index') }}" class="relative flex-1 max-w-md">
          <div class="absolute inset-0 bg-gradient-to-r from-[#4F8DB8] to-[#6FAED9] rounded-lg blur opacity-20"></div>

          <div class="relative flex items-center gap-2 bg-white rounded-lg px-4 py-2.5 border border-white/50 shadow-sm">
              <i class="fas fa-search text-[#4F8DB8] text-sm"></i>
              <input
                  type="text"
                  name="search"
                  value="{{ request('search') }}"
                  placeholder="Cari nama guru BK, NIP, atau email..."
                  class="w-full outline-none text-sm text-gray-700 placeholder-gray-400"
              />
          </div>
      </form>


            <!-- FILTER BUTTON -->
<form method="GET" action="{{ route('data-guru.index') }}" class="flex items-center gap-3">
    <select name="jk" class="px-3 py-2 rounded-lg border text-sm">
        <option value="">Semua</option>
        <option value="L" {{ request('jk') == 'L' ? 'selected' : '' }}>
            Laki-laki
        </option>
        <option value="P" {{ request('jk') == 'P' ? 'selected' : '' }}>
            Perempuan
        </option>
    </select>

    <button
        type="submit"
        class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm text-gray-700 transition-colors flex items-center gap-2"
    >
        <i class="fas fa-filter text-xs"></i>
        Filter
    </button>
</form>
          </div>

          <!-- TABLE RESPONSIVE -->
          <div
            class="overflow-x-auto -mx-4 md:-mx-6 px-4 md:px-6 pb-2 table-responsive"
          >
            <table class="w-full text-sm border-separate border-spacing-0">
              <thead>
                <tr class="bg-gradient-to-r from-[#4F8DB8]/10 to-[#6FAED9]/10">
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider rounded-l-lg"
                  >
                    No
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider"
                  >
                    Nama Guru BK
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider"
                  >
                    NIP
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider"
                  >
                    No HP
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider"
                  >
                    Email
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider"
                  >
                    JK
                  </th>
                  <th
                    class="px-4 py-3 text-left text-xs font-semibold text-[#17235b] uppercase tracking-wider rounded-r-lg"
                  >
                    Aksi
                  </th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-200">
            @forelse($gurubk as $item)
                <tr class="hover:bg-[#4F8DB8]/5 transition-colors group">
                  <td class="px-4 py-3 text-sm text-gray-700">{{ ($gurubk->currentPage() - 1) * $gurubk->perPage() + $loop->iteration }}</td>
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <span class="font-medium text-gray-800"
                        >{{ $item->nama_gurubk }}</span
                      >
                    </div>
                  </td>
                  <td class="px-4 py-3 text-sm text-gray-600">
                    {{ $item->nip }}
                  </td>
                  <td class="px-4 py-3 text-sm text-gray-600">{{ $item->no_hp }}</td>
                  <td class="px-4 py-3 text-sm text-gray-600">
                    {{ $item->email }}
                  </td>
                  <td class="px-4 py-3">
                    <span
                      class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-medium"
                      >{{ $item->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}</span
                    >
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <a href="{{ route('data-guru.show', $item->id) }}"
                        class="px-3 py-1.5 text-xs bg-gradient-to-r from-[#4F8DB8] to-[#6FAED9] text-white rounded-lg hover:shadow-md transition-all hover:scale-105 font-medium"
                      >
                        <i class="fa-regular fa-eye mr-1"></i> Detail
                      </a>
                      {{-- edit --}}
                      <a href="{{ route('data-guru.edit', $item->id) }}"
                        class="w-7 h-7 rounded-lg text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-all flex items-center justify-center"
                      >
                        <i class="fa-regular fa-pen-to-square"></i>
                      </a>
                    <form id="delete-form-{{ $item->id }}"
                          action="{{ route('data-guru.destroy', $item->id) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')

                        <button type="button"
                            onclick="confirmDelete({{ $item->id }})"
                            class="w-8 h-8 rounded-lg text-gray-400 hover:bg-red-50 hover:text-red-600 transition-all flex items-center justify-center">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10">
                      <div class="flex flex-col items-center py-10 text-gray-500">
                        <i class="fas fa-search text-3xl mb-2"></i>
                        <p>Data tidak ditemukan</p>
                    </div>
                    </td>
                </tr>
                  @endforelse
              </tbody>
            </table>
          </div>

          <!-- FOOTER TABLE (PAGINATION) -->
          <div
            class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6 pt-4 border-t border-[#4F8DB8]/20"
          >
            <!-- SHOW ENTRIES -->
            <div class="flex items-center gap-2 text-sm text-gray-600">
              <span>Tampilkan</span>
              <select
                class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#4F8DB8]"
              >
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
              </select>
              <span>data</span>
            </div>

            <!-- INFO -->
            <div class="text-sm text-gray-500">
              Menampilkan
              <span class="font-medium text-[#4F8DB8]">{{ $gurubk->firstItem() }}-{{ $gurubk->lastItem() }}</span> dari
              <span class="font-medium text-[#4F8DB8]">{{ $totalGuruBk }}</span> data
            </div>

            <!-- PAGINATION -->
            <div class="flex items-center gap-2">
            {{ $gurubk->links() }}
            </div>
          </div>
        </div>

        <!-- FOOTER ADMIN -->
        <div
          class="text-center text-[9px] md:text-xs text-gray-400 pt-3 md:pt-4 pb-1 md:pb-2 flex flex-wrap items-center justify-center gap-2 md:gap-4"
        >
          <span>© 2026 BK Care For School Life - VISIONCODE</span>
          <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
          <span class="text-[#4F8DB8] font-medium">SMK Budi Bakti Ciwidey</span>
          <span
            class="w-1 h-1 bg-gray-300 rounded-full hidden xs:inline"
          ></span>
          <span class="text-gray-500 hidden xs:inline">Dashboard v2.0</span>
        </div>
      </main>
    </div>

    <script>
      // TOGGLE MENU DESKTOP
      function toggleMenu(menuId) {
        const menu = document.getElementById(menuId);
        const chevron = document.getElementById(`chevron-${menuId}`);

        if (menu && chevron) {
          menu.classList.toggle("hidden");

          if (menu.classList.contains("hidden")) {
            chevron.style.transform = "rotate(0deg)";
          } else {
            chevron.style.transform = "rotate(180deg)";
          }
        }
      }

      // TOGGLE MENU MOBILE
      function toggleMobileMenu(menuId) {
        const menu = document.getElementById(menuId);
        const chevron = document.getElementById(`chevron-${menuId}`);

        if (menu && chevron) {
          menu.classList.toggle("hidden");

          if (menu.classList.contains("hidden")) {
            chevron.style.transform = "rotate(0deg)";
          } else {
            chevron.style.transform = "rotate(180deg)";
          }
        }
      }

      // TOGGLE SIDEBAR MOBILE
      function toggleSidebar() {
        const sidebar = document.getElementById("mobileSidebar");
        const overlay = document.getElementById("mobileOverlay");

        if (sidebar && overlay) {
          sidebar.classList.toggle("active");
          overlay.classList.toggle("active");

          if (sidebar.classList.contains("active")) {
            document.body.style.overflow = "hidden";
          } else {
            document.body.style.overflow = "auto";
          }
        }
      }

      // PROFILE POPUP FUNCTIONS
      function openProfilePopup() {
        alert("Profile popup akan dibuka (integrasikan dengan komponen popup)");
      }

      function closeProfilePopup() {
        // Implementasi close popup
      }

      // LOGOUT FUNCTION
      function logout() {
        if (confirm("Apakah Anda yakin ingin logout?")) {
          window.location.href = "login.html";
        }
      }

      // CLOSE MOBILE SIDEBAR ON RESIZE
      window.addEventListener("resize", function () {
        if (window.innerWidth >= 1024) {
          const sidebar = document.getElementById("mobileSidebar");
          const overlay = document.getElementById("mobileOverlay");
          if (sidebar && sidebar.classList.contains("active")) {
            sidebar.classList.remove("active");
            overlay.classList.remove("active");
            document.body.style.overflow = "auto";
          }
        }
      });

      // AUTO EXPAND DATA MASTER SUBMENU (karena halaman Data Guru BK)
      document.addEventListener("DOMContentLoaded", function () {
        // Untuk desktop
        const dataMasterMenu = document.getElementById("dataMaster");
        const dataMasterChevron = document.getElementById("chevron-dataMaster");
        if (dataMasterMenu && dataMasterChevron) {
          dataMasterMenu.classList.remove("hidden");
          dataMasterChevron.style.transform = "rotate(180deg)";
        }

        // Untuk mobile
        const dataMasterMobile = document.getElementById("dataMasterMobile");
        const dataMasterChevronMobile = document.getElementById(
          "chevron-dataMasterMobile",
        );
        if (dataMasterMobile && dataMasterChevronMobile) {
          dataMasterMobile.classList.remove("hidden");
          dataMasterChevronMobile.style.transform = "rotate(180deg)";
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin ingin di hapus?',
        html: `
            <div style="font-size:14px; color:#6b7280;">
                Data yang sudah dihapus <b>tidak bisa dikembalikan</b>.
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        focusCancel: true,
        background: '#ffffff',
        backdrop: `
            rgba(0,0,0,0.4)
        `,
        customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'swal2-confirm btn-danger',
            cancelButton: 'swal2-cancel btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {

            Swal.fire({
                title: 'Menghapus...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });

            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!!',
    text: '{{ session('success') }}'
});
</script>
@endif

@if(session('akun'))
<script>
Swal.fire({
    title: 'Akun Guru Berhasil Dibuat!',
    html: `
        <div style="text-align:center; font-size:16px; color:#6b7280;">
            <b>Username:</b> {{ session('akun.username') }} <br>
            <b>Password:</b> {{ session('akun.password') }}
        </div>
    `,
    icon: 'success',
    confirmButtonText: 'OK'
});
</script>
@endif

  </body>
</html>
