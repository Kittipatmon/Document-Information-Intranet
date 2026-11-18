<!-- BEGIN: Vendor JS-->

@vite(['resources/assets/vendor/libs/jquery/jquery.js', 'resources/assets/vendor/libs/popper/popper.js', 'resources/assets/vendor/js/bootstrap.js', 'resources/assets/vendor/libs/node-waves/node-waves.js'])

@if ($configData['hasCustomizer'])
  @vite('resources/assets/vendor/libs/pickr/pickr.js')
@endif

@vite(['resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js', 'resources/assets/vendor/libs/hammer/hammer.js', 'resources/assets/vendor/js/menu.js'])

@yield('vendor-script')
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
@vite(['resources/assets/js/main.js'])
<!-- END: Theme JS-->

<!-- Pricing Modal JS-->
@stack('pricing-script')
<!-- END: Pricing Modal JS-->

<!-- DataTables Bootstrap 5 Local/CDN JS -->
<script src="{{ asset('assets/vendor/libs/jquery/jquery.min.js') }}"></script>
<!-- Select2 JS (Attached to active jQuery instance) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script>
  // Global DataTables configuration & Auto-initializer for all backend tables
  $(document).ready(function() {
    if (typeof $.fn.DataTable !== 'undefined') {
      $.extend(true, $.fn.dataTable.defaults, {
        responsive: true,
        pageLength: 10,
        lengthMenu: [
          [10, 25, 50, 100, -1],
          ['10 รายการ', '25 รายการ', '50 รายการ', '100 รายการ', 'ทั้งหมด']
        ],
        language: {
          search: "",
          searchPlaceholder: "ค้นหาข้อมูล...",
          lengthMenu: "แสดง _MENU_",
          info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
          infoEmpty: "แสดง 0 ถึง 0 จากทั้งหมด 0 รายการ",
          infoFiltered: "(กรองจากทั้งหมด _MAX_ รายการ)",
          zeroRecords: "ไม่พบข้อมูลที่ค้นหา",
          emptyTable: "ไม่มีข้อมูลในตาราง",
          paginate: {
            first: '<i class="ti tabler-chevrons-left"></i>',
            previous: '<i class="ti tabler-chevron-left"></i>',
            next: '<i class="ti tabler-chevron-right"></i>',
            last: '<i class="ti tabler-chevrons-right"></i>'
          }
        },
        dom: '<"card-header flex-column flex-md-row d-flex justify-content-between align-items-center py-2 gap-2"<"d-flex align-items-center gap-2"l><"d-flex align-items-center gap-2"f>>t<"row mx-2 my-2 align-items-center"<"col-sm-12 col-md-6 text-muted small"i><"col-sm-12 col-md-6 d-flex justify-content-md-end"p>>'
      });

      // Automatically initialize all backend tables with proper header/body
      $('table.datatable, table.datatables-basic, .table-responsive > table:not(#requestsTable):not(.no-datatable):not(.calendar-table):not(.history-table)').each(function() {
        var $t = $(this);
        if (!$.fn.DataTable.isDataTable(this)) {
          var thCount = $t.find('thead tr:first th').length;
          var tdCount = $t.find('tbody tr:first td').length;
          if (thCount > 0 && (tdCount === 0 || tdCount === thCount)) {
            var lastThText = $t.find('thead tr:first th:last').text().trim();
            var columnDefs = [];
            if (/จัดการ|action|คำสั่ง|สติกเกอร์|ไฟล์แนบ|กำหนดสิทธิ์/i.test(lastThText)) {
              columnDefs.push({ targets: -1, orderable: false, searchable: false });
            }
            $t.DataTable({
              columnDefs: columnDefs
            });
          }
        }
      });
    }
  });
</script>

<!-- BEGIN: Page JS-->
@yield('page-script')
<!-- END: Page JS-->

<!-- app JS -->
@vite(['resources/js/app.js'])
<!-- END: app JS-->
