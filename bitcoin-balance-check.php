<!doctype html>
<html lang="en">

<head>
   <?php
   $title = "Bitcoin Address Balance Checker | Multiple BTC Wallets";
   $description = "Check the balance of multiple Bitcoin addresses instantly. Supports all address formats (Legacy, SegWit, Taproot), QR code scanning, and batch lookup of up to 465 addresses at once.";
   $keywords = "Bitcoin balance checker, check Bitcoin address balance, BTC wallet balance, Bitcoin address lookup, multiple Bitcoin addresses, Bitcoin QR code scanner, check BTC balance, Bitcoin wallet checker, Taproot address balance, SegWit address balance, batch Bitcoin balance check, Bitcoin address validator";
   $canonical = "https://bitcoindata.science/bitcoin-balance-check";
   include_once $_SERVER['DOCUMENT_ROOT'] . '/components/head.php';
   ?>
   <script type="application/ld+json">
      {
         "@context": "https://schema.org",
         "@graph": [{
            "@type": "WebApplication",
            "name": "Bitcoin Address Balance Checker",
            "description": "Check the balance of multiple Bitcoin addresses and wallets instantly. Supports QR code scanning and batch lookup of up to 465 addresses.",
            "url": "https://bitcoindata.science/bitcoin-balance-check",
            "applicationCategory": "FinanceApplication",
            "operatingSystem": "Any",
            "browserRequirements": "Requires JavaScript",
            "offers": {
               "@type": "Offer",
               "price": "0",
               "priceCurrency": "USD"
            },
            "creator": {
               "@type": "Organization",
               "name": "bitcoin data.science",
               "url": "https://bitcoindata.science"
            },
            "sameAs": [
               "https://bitcoindata.science/bitcoin-balance-check.php"
            ]
         }, {
            "@type": "BreadcrumbList",
            "itemListElement": [{
               "@type": "ListItem",
               "position": 1,
               "name": "Home",
               "item": "https://bitcoindata.science"
            }, {
               "@type": "ListItem",
               "position": 2,
               "name": "Bitcoin Tools",
               "item": "https://bitcoindata.science/#bitcoin-tools"
            }, {
               "@type": "ListItem",
               "position": 3,
               "name": "Bitcoin Address Balance Checker",
               "item": "https://bitcoindata.science/bitcoin-balance-check"
            }]
         }, {
            "@type": "FAQPage",
            "mainEntity": [{
               "@type": "Question",
               "name": "How do I check the balance of multiple Bitcoin addresses at once?",
               "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Paste up to 465 Bitcoin addresses into the text area, one per line, and click 'Get Balance'. The tool fetches live blockchain data for all addresses simultaneously and displays each balance in BTC and its USD equivalent."
               }
            }, {
               "@type": "Question",
               "name": "What Bitcoin address formats are supported?",
               "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "The balance checker supports all Bitcoin address formats: Legacy addresses (P2PKH) starting with 1, multisig/SegWit-compatible (P2SH) addresses starting with 3, Native SegWit (bech32) addresses starting with bc1q, and Taproot (bech32m) addresses starting with bc1p."
               }
            }, {
               "@type": "Question",
               "name": "Can I scan a Bitcoin QR code to check its balance?",
               "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. Click the 'Scan' button to open your device's camera and scan any Bitcoin address QR code. The scanned address is automatically added to the text area and you can check its balance instantly."
               }
            }, {
               "@type": "Question",
               "name": "Is my Bitcoin address data stored?",
               "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Bitcoindata do not store your Bitcoin address data. Your addresses are only cached locally in your browser's storage for convenience. No address data is stored on any server. However, the tool queries blockchain data from mempool.space to fetch balances, this service may log your IP address when you check balances."
               }
            }, {
               "@type": "Question",
               "name": "Does the balance update automatically?",
               "acceptedAnswer": {
                  "@type": "Answer",
                  "text": "Yes. When checking 20 or fewer addresses, the page automatically refreshes the balance data every 20 minutes so you can monitor incoming transactions in near real-time without manually reloading."
               }
            }]
         }]
      }
   </script>
   <script src="components/balance-check.js" defer></script>
   <script src="modules/html5-qrcode.min.js"></script>
   <script src="components/qrcodes.js" defer></script>
</head>

<body>
   <!-- Navbar -->
   <header>
      <navbar-component></navbar-component>
   </header>
   <!-- Page Content -->
   <?php
   $h1 = '<span class="d-none d-md-inline">Bitcoin</span> Address Balance Checker';
   $h2 = 'Check the balance of multiple Bitcoin addresses and wallets instantly. Supports QR code scanning and batch lookup.';
   include_once $_SERVER['DOCUMENT_ROOT'] . '/components/page-header.php';
   ?>
   <div class="py-3">

      <div class="bg-body-tertiary rounded-4 p-md-5 p-4 shadow-sm">

         <!-- Instructions -->
         <p class="section-label mb-5">How it works</p>
         <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-5">
               <div class="d-flex align-items-start gap-3">
                  <span
                     class="d-flex align-items-center justify-content-center rounded-circle bg-body-secondary flex-shrink-0"
                     style="width:36px;height:36px;">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="text-primary" style="rotate:180deg;">
                        <path d="M16 5H3" />
                        <path d="M16 12H3" />
                        <path d="M16 19H3" />
                        <path d="M21 5h.01" />
                        <path d="M21 12h.01" />
                        <path d="M21 19h.01" />
                     </svg>
                  </span>
                  <div>
                     <p class="fw-semibold mb-0">One address per line</p>
                     <p class="text-body-secondary mb-0 small">Paste up to 465 addresses, each on its own line.</p>
                  </div>
               </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-5">
               <div class="d-flex align-items-start gap-3">
                  <span
                     class="d-flex align-items-center justify-content-center rounded-circle bg-body-secondary flex-shrink-0"
                     style="width:36px;height:36px;">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="text-primary" viewBox="0 0 16 16">
                        <path d="M2 2h2v2H2z" />
                        <path d="M6 0v6H0V0zM5 1H1v4h4zM4 12H2v2h2z" />
                        <path d="M6 10v6H0v-6zm-5 1v4h4v-4zm11-9h2v2h-2z" />
                        <path
                           d="M10 0v6h6V0zm5 1v4h-4V1zM8 1V0h1v2H8v2H7V1zm0 5V4h1v2zM6 8V7h1V6h1v2h1V7h5v1h-4v1H7V8zm0 0v1H2V8H1v1H0V7h3v1zm10 1h-1V7h1zm-1 0h-1v2h2v-1h-1zm-4 0h2v1h-1v1h-1zm2 3v-1h-1v1h-1v1H9v1h3v-2zm0 0h3v1h-2v1h-1zm-4-1v1h1v-2H7v1z" />
                        <path d="M7 12h1v3h4v1H7zm9 2v2h-3v-1h2v-1z" />
                     </svg>
                  </span>
                  <div>
                     <p class="fw-semibold mb-0">QR Code scanning</p>
                     <p class="text-body-secondary mb-0 small">Use your camera to scan any bitcoin address QR code.</p>
                  </div>
               </div>
            </div>
         </div>
         <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-5">
               <div class="d-flex align-items-start gap-3">
                  <span
                     class="d-flex align-items-center justify-content-center rounded-circle bg-body-secondary flex-shrink-0"
                     style="width:36px;height:36px;">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="text-primary" viewBox="0 0 16 16">
                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                     </svg>
                  </span>
                  <div>
                     <p class="fw-semibold mb-0">Auto-refreshes every 20 min</p>
                     <p class="text-body-secondary mb-0 small">Keep the page open for live balance updates (≤ 20
                        addresses).</p>
                  </div>
               </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-5">
               <div class="d-flex align-items-start gap-3">
                  <span
                     class="d-flex align-items-center justify-content-center rounded-circle bg-body-secondary flex-shrink-0"
                     style="width:36px;height:36px;">
                     <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"
                        class="text-primary">
                        <path
                           d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
                        <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
                        <path d="M7 3v4a1 1 0 0 0 1 1h7" />
                     </svg> </span>
                  <div>
                     <p class="fw-semibold mb-0">Saved locally</p>
                     <p class="text-body-secondary mb-0 small">Your last search is cached in your browser — no server
                        storage.</p>
                  </div>
               </div>
            </div>
         </div>

         <hr class="border-secondary opacity-25 mb-4">

         <div class="form-floating mb-3 border-0 font-monospace">
            <textarea class="form-control border-0 bg-body-secondary rounded-4 lh-base fw-medium"
               placeholder="Bitcoin Addresses" id="BalanceChecker" style="height: 180px" maxlength="16350"
               spellcheck="false"></textarea>
            <label for="BalanceChecker" class="fw-medium lh-base fs-6">Your Bitcoin Addresses</label>
         </div>

         <div class="d-flex justify-content-start gap-2 gap-md-3">
            <button type="submit"
               class="btn btn-primary btn-lg d-inline-flex align-items-center justify-content-center px-4 fs-6"
               id="submitbutton" style="position: relative; overflow: hidden; transition: background-color 0.3s ease;">
               <span id="submit-label" style="transition: opacity 0.2s, transform 0.2s;">Get Balance</span>
               <div id="submit-spinner" class="spinner-border spinner-border-sm position-absolute" role="status"
                  style="opacity:0; transition: opacity 0.2s, transform 0.2s; pointer-events: none;">
                  <span class="visually-hidden">Loading...</span>
               </div>
               <div id="submit-success"
                  style="opacity: 0; transform: scale(0.5); position: absolute; transition: opacity 0.2s, transform 0.2s; pointer-events: none;">
                  <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="3" fill="none"
                     stroke-linecap="round" stroke-linejoin="round">
                     <path d="M20 6L9 17l-5-5" />
                  </svg>
               </div>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-lg d-inline-block fs-6 px-md-4"
               title="Scan Address" id="startButton" data-bs-toggle="modal" data-bs-target="#readerModal">
               <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
                  class="bi bi-qr-code my-1" viewBox="0 0 16 16">
                  <path d="M2 2h2v2H2z" />
                  <path d="M6 0v6H0V0zM5 1H1v4h4zM4 12H2v2h2z" />
                  <path d="M6 10v6H0v-6zm-5 1v4h4v-4zm11-9h2v2h-2z" />
                  <path
                     d="M10 0v6h6V0zm5 1v4h-4V1zM8 1V0h1v2H8v2H7V1zm0 5V4h1v2zM6 8V7h1V6h1v2h1V7h5v1h-4v1H7V8zm0 0v1H2V8H1v1H0V7h3v1zm10 1h-1V7h1zm-1 0h-1v2h2v-1h-1zm-4 0h2v1h-1v1h-1zm2 3v-1h-1v1h-1v1H9v1h3v-2zm0 0h3v1h-2v1h-1zm-4-1v1h1v-2H7v1z" />
                  <path d="M7 12h1v3h4v1H7zm9 2v2h-3v-1h2v-1z" />
               </svg>
               <span class="d-none d-md-inline ms-2">Scan</span>
            </button>

         </div>

         <!-- Scanner Modal -->
         <div class="modal fade" id="readerModal" tabindex="-1" aria-labelledby="readerLabel" aria-hidden="true">
            <div class="modal-dialog">
               <div class="modal-content">
                  <div class="modal-header">
                     <h4 class="modal-title fs-5" id="readerLabel">QRCode Scanner</h4>
                  </div>
                  <div class="modal-body">
                     <div id="reader" class="border-0 mb-3" width="400px"></div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" title="Stop Camera" class="btn btn-secondary btn-lg" id="stopButton"
                        data-bs-dismiss="modal">Stop Scanning</button>
                  </div>
               </div>
            </div>
         </div>

      </div>
      <p id="source" class="small text-muted text-end">Data from mempool.space</p>

      <div id="balances" class="mt-4">
      </div>
      <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true"
         onBlur="javascript:document.title = 'Bitcoin Balance Checker - bitcoin data.science';">
         <div class="modal-dialog">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <p>Address: <code class="modal-address text-primary"></code></p>
                  <p id="modal-body-text" class="text-warning-emphasis font-monospace"><span
                        class="modal-balance"></span> (<span class="modal-value"></span>)</p>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary shadow-sm btn-lg px-5" data-bs-dismiss="modal"
                     onclick="handleClick()">Close</button>
                  <button type="button" class="btn btn-primary shadow-sm btn-lg px-5" onclick="handleClick()"
                     data-bs-dismiss="modal">Reload Data</button>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- FAQ Section -->
   <article class="bg-body-tertiary rounded-4 p-md-5 p-4 shadow-sm mt-5 mb-4" id="accordion-faq" data-items="4">
   </article>
   </main>
   <footer-component></footer-component>
</body>

</html>