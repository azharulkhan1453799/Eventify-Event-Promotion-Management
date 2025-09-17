<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* Focus ring for keyboard users on the image cards */
    .focus-ring:focus {
      outline: 3px solid #3b82f6; /* Tailwind's blue-500 */
      outline-offset: 4px;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900">
  <?php include 'header.php'; ?>


  <div class="w-full bg-gradient-to-r from-gray-50 to-gray-100 py-4 shadow-sm">
  <div class="max-w-7xl mx-auto px-4">
    <nav class="flex text-sm text-gray-600" aria-label="Breadcrumb">
      <ol class="inline-flex items-center space-x-1 md:space-x-3">
        
        <!-- Home -->
        <li class="inline-flex items-center">
          <a href="index.php" 
             class="flex items-center px-3 py-1 bg-white rounded-lg shadow hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition duration-200">
            <svg class="w-4 h-4 mr-1 text-indigo-500" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 2L2 8h2v8h4V12h4v4h4V8h2L10 2z" />
            </svg>
            Home
          </a>
        </li>

        <!-- Separator -->
        <li>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </li>

        <!-- Category -->
        <li>
          <a href="#" 
             class="px-3 py-1 bg-white rounded-lg shadow hover:bg-gray-100 text-gray-700 hover:text-gray-900 transition duration-200">
            Category
          </a>
        </li>

        <!-- Separator -->
        <li>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </li>

        <!-- Active Page -->
        <li class="px-3 py-1 bg-indigo-100 text-indigo-700 font-medium rounded-lg shadow-sm">
          E-Papers
        </li>
      </ol>
    </nav>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-6">

  <!-- Main Content (3/4 width) -->
  <div class="md:col-span-3">
    <h1 class="text-2xl md:text-3xl font-bold text-center mb-8">E-Papers</h1>

    <!-- Gallery Container -->
    <div id="gallery" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6"></div>

    <!-- Pagination -->
    <div id="pagination" class="flex items-center justify-center gap-2 mt-10"></div>
  </div>

 <div class="md:col-span-1">
    <?php include 'sidebar.php'; ?>
  </div>


</div>

<?php include 'footer.php'; ?>

<script>
  // ====== CONFIG ======
  const ITEMS_PER_PAGE = 9;
  const items = [
    { title: "May 2024 - June 2024",  img: "images/May 2024.jpg",          href: "https://online.fliphtml5.com/fjnlz/ebsu/#p=1" },
    { title: "Jan 2024 - Feb 2024",   img: "images/S.jpg",                 href: "https://online.fliphtml5.com/fjnlz/nmeg/#p=1" },
    { title: "Nov 2023 - Dec 2023",   img: "images/SCR - IFSEC INDIA.jpg", href: "https://online.fliphtml5.com/fjnlz/owlh/#p=1" },
    { title: "May 2019 - June 2019",  img: "images/may-june-2019.jpg",     href: "https://online.fliphtml5.com/fjnlz/brmj/#p=1" },
  ];

  const galleryEl = document.getElementById("gallery");
  const paginationEl = document.getElementById("pagination");
  let currentPage = 1;
  const totalPages = Math.max(1, Math.ceil(items.length / ITEMS_PER_PAGE));

  function renderPage(page) {
    currentPage = page;
    const start = (page - 1) * ITEMS_PER_PAGE;
    const pageItems = items.slice(start, start + ITEMS_PER_PAGE);

    galleryEl.innerHTML = pageItems.map(item => `
      <div class="bg-white rounded-2xl shadow hover:shadow-lg transition-shadow">
        <div class="p-4">
          <h3 class="text-lg font-semibold mb-3 line-clamp-2">${item.title}</h3>
          <a href="${item.href || item.img}" target="_blank" rel="noopener" class="block rounded-xl overflow-hidden">
            <img src="${item.img}" alt="${item.title}" class="w-full h-48 object-contain bg-gray-100" loading="lazy" />
          </a>
        </div>
      </div>
    `).join("");

    renderPagination();
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  function renderPagination() {
    const buttons = [];
    const addBtn = (label, page, disabled = false, isActive = false) => {
      buttons.push(`
        <button ${disabled ? "disabled" : ""} data-page="${page}"
          class="px-3.5 py-2 rounded-xl border text-sm
          ${isActive ? "bg-gray-900 text-white border-gray-900" : "bg-white text-gray-700 hover:bg-gray-100 border-gray-300"}
          disabled:opacity-40 disabled:cursor-not-allowed">${label}</button>
      `);
    };

    paginationEl.innerHTML = "";
    addBtn("Prev", Math.max(1, currentPage - 1), currentPage === 1);

    const maxVisible = 5;
    let start = Math.max(1, currentPage - Math.floor(maxVisible / 2));
    let end = start + maxVisible - 1;
    if (end > totalPages) {
      end = totalPages;
      start = Math.max(1, end - maxVisible + 1);
    }

    if (start > 1) {
      addBtn("1", 1, false, currentPage === 1);
      if (start > 2) buttons.push(`<span class="px-2 select-none">…</span>`);
    }

    for (let p = start; p <= end; p++) addBtn(String(p), p, false, p === currentPage);

    if (end < totalPages) {
      if (end < totalPages - 1) buttons.push(`<span class="px-2 select-none">…</span>`);
      addBtn(String(totalPages), totalPages, false, currentPage === totalPages);
    }

    addBtn("Next", Math.min(totalPages, currentPage + 1), currentPage === totalPages);

    paginationEl.innerHTML = buttons.join("");
    paginationEl.querySelectorAll("button[data-page]").forEach(btn => {
      btn.addEventListener("click", (e) => {
        const page = Number(e.currentTarget.getAttribute("data-page"));
        if (!Number.isNaN(page) && page !== currentPage) renderPage(page);
      });
    });
  }

  renderPage(1);
</script>

</body>
</html>
