// resources/js/app.js
// Entry point Vite. Meng-import Bootstrap JS (termasuk Popper) agar
// komponen interaktif (dropdown navbar, collapse menu mobile, dll) aktif.

import * as bootstrap from 'bootstrap';

// contoh: expose ke window kalau butuh dipanggil manual dari blade/inline script
window.bootstrap = bootstrap;
