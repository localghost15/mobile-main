<?php
// filepath: c:\xampp\htdocs\mobile\dist\partials\footer.php
?>
                <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col fs-13 text-muted text-center">
                                &copy; <script>document.write(new Date().getFullYear())</script> - Made with <span class="mdi mdi-heart text-danger"></span> by <a href="#!" class="text-reset fw-semibold">Zoyothemes</a> 
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->

            </div>
            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Vendor -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>
        <script src="assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="assets/libs/jquery.counterup/jquery.counterup.min.js"></script>
        <script src="assets/libs/feather-icons/feather.min.js"></script>

        <!-- Apexcharts JS -->
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

        <!-- for basic area chart -->
        <script src="https://apexcharts.com/samples/assets/stock-prices.js"></script>

        <!-- Widgets Init Js -->
        <script src="assets/js/pages/dashboard.init.js"></script>

        <!-- App js-->
        <script src="assets/js/app.js"></script>

        <!-- Select2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            (function($){
                $(function(){
                    // initialize select2 on elements with class .select2
                    $('.select2').select2({
                        width: '100%',
                        placeholder: function(){
                            return $(this).data('placeholder') || '— Tanlang —';
                        },
                        allowClear: true
                    });

                    // If select is inside a modal or hidden element, trigger resize when shown (defensive)
                    $(document).on('shown.bs.modal', function(e){
                        $('.select2').trigger('resize.select2');
                    });

                    // Open supplier modal when selecting 'new'
                    $('#supplier_id').on('change', function(){
                        var val = $(this).val();
                        if (val === 'new') {
                            // clear modal fields
                            $('#supplierAddForm')[0].reset();
                            $('#supplierAddError').addClass('d-none').text('');
                            var modal = new bootstrap.Modal(document.getElementById('supplierAddModal'));
                            modal.show();
                            // reset select back to empty so user sees modal
                            $(this).val('').trigger('change');
                        }
                    });

                    // Use delegated handler to avoid missing or duplicate bindings
                    $(document).off('submit', '#supplierAddForm').on('submit', '#supplierAddForm', function(e){
                        e.preventDefault();
                        var form = $(this);
                        var submitBtn = form.find('button[type="submit"]');
                        var name = $('#supplier_name').val().trim();
                        var phone = $('#supplier_phone').val().trim();
                        var errBox = $('#supplierAddError');
                        errBox.addClass('d-none').text('');

                        if (name === '') {
                            errBox.removeClass('d-none').text('Ism majburiy.');
                            return;
                        }

                        // prevent double submit
                        if (submitBtn.prop('disabled')) return;
                        submitBtn.prop('disabled', true).addClass('disabled');

                        var formData = new FormData();
                        formData.append('name', name);
                        formData.append('phone', phone);

                        console.debug('Submitting supplierAddForm', {name: name, phone: phone});

                        $.ajax({
                            url: './suppliers_create.php',
                            method: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json'
                        }).done(function(resp){
                            console.debug('suppliers_create response', resp);
                            if (resp && resp.success) {
                                // if on device_add (has #supplier_id), append option and close modal
                                if ($('#supplier_id').length && window.location.href.indexOf('suppliers.php') === -1) {
                                    var newOption = new Option(resp.supplier.name, resp.supplier.id, true, true);
                                    $('#supplier_id').append(newOption).trigger('change');
                                    var modalEl = document.getElementById('supplierAddModal');
                                    var modal = bootstrap.Modal.getInstance(modalEl);
                                    modal.hide();
                                    return;
                                }
                                // otherwise reload to show the updated list
                                window.location.reload();
                            } else {
                                var msg = 'Xatolik yuz berdi.';
                                if (resp && resp.error) msg = resp.error;
                                errBox.removeClass('d-none').text(msg);
                            }
                        }).fail(function(xhr, status, err){
                            console.error('AJAX error suppliers_create.php', status, err, xhr.responseText);
                            var msg = 'Server bilan bogʻlanishda xatolik.';
                            try { var json = JSON.parse(xhr.responseText || '{}'); if (json && json.error) msg = json.error; } catch(e){}
                            errBox.removeClass('d-none').text(msg);
                        }).always(function(){
                            submitBtn.prop('disabled', false).removeClass('disabled');
                        });
                    });

                });
            })(jQuery);
        </script>

        <!-- DataTables JS (core + responsive) -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
        <script>
            // Auto init any table with class .datatable
            document.addEventListener('DOMContentLoaded', function(){
                if (window.jQuery && $.fn.DataTable) {
                    $('.datatable').each(function(){
                        if (!$.fn.dataTable.isDataTable(this)) {
                            var $t = $(this);
                            var cfg = { responsive: true, pageLength: 25, order: [[1, 'asc']], columnDefs: [ { orderable: false, targets: -1 } ] };
                            if ($t.data('buttons')) {
                                cfg.dom = 'Bfrtip';
                                cfg.buttons = ['copy', 'csv', 'excel', 'pdf', 'print'];
                            }
                            $t.DataTable(cfg);
                        }
                    });
                }
            });
        </script>
    </body>
</html>
