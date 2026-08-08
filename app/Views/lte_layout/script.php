   <!-- jQuery -->

        <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"
    ></script>
        <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="<?=base_url('dist_lte/js/adminlte.js')?>"></script>
    <script src="<?=base_url('dist/jquery-4.0.0.min.js')?>"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/autonumeric@4.10.5/dist/autoNumeric.min.js"></script>

    <!-- Before your custom scripts -->
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
      (() => {
        'use strict';

        const STORAGE_KEY = 'lte-theme';

        const getStoredTheme = () => localStorage.getItem(STORAGE_KEY);
        const setStoredTheme = (theme) => localStorage.setItem(STORAGE_KEY, theme);

        const prefersDark = () => globalThis.matchMedia('(prefers-color-scheme: dark)').matches;

        const getPreferredTheme = () => {
          const stored = getStoredTheme();
          if (stored) return stored;
          return prefersDark() ? 'dark' : 'light';
        };

        const setTheme = (theme) => {
          const resolved = theme === 'auto' ? (prefersDark() ? 'dark' : 'light') : theme;
          document.documentElement.setAttribute('data-bs-theme', resolved);
        };

        setTheme(getPreferredTheme());

        const showActiveTheme = (theme) => {
          // Highlight the active dropdown option
          document.querySelectorAll('[data-bs-theme-value]').forEach((el) => {
            el.classList.remove('active');
            el.setAttribute('aria-pressed', 'false');
            const check = el.querySelector('.bi-check-lg');
            if (check) check.classList.add('d-none');
          });
          const active = document.querySelector(`[data-bs-theme-value="${theme}"]`);
          if (active) {
            active.classList.add('active');
            active.setAttribute('aria-pressed', 'true');
            const check = active.querySelector('.bi-check-lg');
            if (check) check.classList.remove('d-none');
          }
          // Sync the topbar trigger icon
          document.querySelectorAll('[data-lte-theme-icon]').forEach((icon) => {
            icon.classList.toggle('d-none', icon.dataset.lteThemeIcon !== theme);
          });
        };

        globalThis.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
          const stored = getStoredTheme();
          if (!stored || stored === 'auto') setTheme(getPreferredTheme());
        });

        document.addEventListener('DOMContentLoaded', () => {
          showActiveTheme(getPreferredTheme());
          document.querySelectorAll('[data-bs-theme-value]').forEach((toggle) => {
            toggle.addEventListener('click', () => {
              const theme = toggle.getAttribute('data-bs-theme-value');
              setStoredTheme(theme);
              setTheme(theme);
              showActiveTheme(theme);
            });
          });
        });
      })();
    </script>
    <!--end::Color Mode Toggle-->

      <script>
        function formatCurrency(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0 // Menghilangkan ,00 di belakang
            }).format(angka);
        }

        function formatNumber(number){

            return new Intl.NumberFormat('id-ID').format(number);

        }

        function formatDouble(number){

            return new Intl.NumberFormat('id-ID', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 3}).format(number);

        }
        $(".amount").on("keyup", function () {

            let value = $(this).val().replace(/\D/g, "");

            $(this).val(Number(value).toLocaleString("id-ID"));

        });

        function formatDateIndonesia(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);

            const formatted = date.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            return formatted;
        }

        class IndoDateRangePicker {
            constructor() {
                this.selector = '.dateRangeIndo';
                this.init();
            }

            init() {
                const elements = document.querySelectorAll(this.selector);
                
                elements.forEach(element => {
                    // Initialize Litepicker on each individual element
                    const pickerInstance = new Litepicker({
                        element: element,
                        singleMode: false, // Forces date range selection
                        numberOfMonths: 2,  // Shows side-by-side months
                        numberOfColumns: 2,
                        format: 'DD/MM/YYYY',
                        plugins: [], 
                        lang: 'id-ID', // Built-in Indonesian support out of the box!
                        setup: (picker) => {
                            // Custom display formatting to match your "s.d" separator requirement
                            picker.on('selected', (date1, date2) => {
                                element.value = `${date1.format('DD/MM/YYYY')} s.d ${date2.format('DD/MM/YYYY')}`;
                                // Trigger a native change event for form validation scripts
                                element.dispatchEvent(new Event('change'));
                            });
                        }
                    });
                    element.litepickerInstance = pickerInstance;
                });
            }
        }

        class IndoDatePicker {
            constructor() {
                this.selector = '.dateIndoInput';
                this.init();
            }

            init() {
                const elements = document.querySelectorAll(this.selector);
                
                elements.forEach(element => {
                    // Initialize Litepicker on each individual element
                    const pickerInstance = new Litepicker({
                        element: element,
                        singleMode: true, // Forces date range selection
                        numberOfMonths: 1,  // Shows side-by-side months
                        numberOfColumns: 1,
                        format: 'DD/MM/YYYY',
                        autoApply: true,
                        plugins: [], 
                        lang: 'id-ID', // Built-in Indonesian support out of the box!
                    });
                    element.litepickerInstance = pickerInstance;
                });
            }
        }
        function getLitepickerDate(field) {
          const inputElement = document.querySelector(field);
          const picker = inputElement.litepickerInstance;

          let startDateMySQL = "";
          let endDateMySQL = "";

          if (picker && picker.getDate()) {
              // Format directly to YYYY-MM-DD
              dateMySQL = picker.getDate().format('YYYY-MM-DD');

          }

          // Your payload object for AJAX:
          const payload = {
              date: dateMySQL, // Output: "2026-07-11"
          };
          console.log(payload);
          return payload;
        }

        function dateIndo(data) {
            if (!data) return '-';
            
            const months = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            
            // Pecah string tanggal '2026-01-02'
            const parts = data.split('-');
            if (parts.length !== 3) return data;
            
            const year = parts[0];
            const monthIndex = parseInt(parts[1], 10) - 1; // Array JS mulai dari 0
            const day = parseInt(parts[2], 10); // Menghilangkan angka 0 di depan (02 -> 2)
            
            return `${day} ${months[monthIndex]} ${year}`;
        }
        function resetValidationError() {
            // 1. Hapus border merah (is-invalid) dari semua elemen input/select/textarea
            $('.form-control, .form-select').removeClass('is-invalid');
            
            // 2. Kosongkan teks error dan sembunyikan kembali (hapus d-block)
            $('.invalid-feedback').text('').removeClass('d-block');
        }
    </script>
    <?= $this->renderSection('script') ?>
    <?= $this->renderSection('page_script') ?>