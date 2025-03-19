<!-- latest jquery-->
<script src="assets/js/jquery.min.js"></script>
<!-- Bootstrap js-->
<script src="assets/js/bootstrap/bootstrap.bundle.min.js"></script>
<!-- feather icon js-->
<script src="assets/js/icons/feather-icon/feather.min.js"></script>
<script src="assets/js/icons/feather-icon/feather-icon.js"></script>
<!-- scrollbar js-->
<script src="assets/js/scrollbar/simplebar.js"></script>
<script src="assets/js/scrollbar/custom.js"></script>
<!-- Sidebar jquery-->
<script src="assets/js/config.js"></script>
<!-- Plugins JS start-->
<script src="assets/js/sidebar-menu.js"></script>
<script src="assets/js/sidebar-pin.js"></script>
<script src="assets/js/slick/slick.min.js"></script>
<script src="assets/js/slick/slick.js"></script>
<script src="assets/js/header-slick.js"></script>
<script src="assets/js/chart/morris-chart/raphael.js"></script>
<script src="assets/js/chart/morris-chart/morris.js"> </script>
<script src="assets/js/chart/morris-chart/prettify.min.js"></script>
<script src="assets/js/chart/apex-chart/apex-chart.js"></script>
<script src="assets/js/chart/apex-chart/stock-prices.js"></script>
<script src="assets/js/chart/apex-chart/moment.min.js"></script>
<script src="assets/js/notify/bootstrap-notify.min.js"></script>
<script src="assets/js/dashboard/default.js"></script>
<script src="assets/js/notify/index.js"></script>
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom1.js"></script>
<script src="assets/js/owlcarousel/owl.carousel.js"></script>
<script src="assets/js/owlcarousel/owl-custom.js"></script>
<script src="assets/js/typeahead/handlebars.js"></script>
<script src="assets/js/typeahead/typeahead.bundle.js"></script>
<script src="assets/js/typeahead/typeahead.custom.js"></script>
<script src="assets/js/typeahead-search/handlebars.js"></script>
<script src="assets/js/typeahead-search/typeahead-custom.js"></script>
<script src="assets/js/height-equal.js"></script>
<script src="assets/js/parsleyjs/parsley.min.js"></script>
<!-- Include SweetAlert2 from CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="assets/js/sweet-alert/sweetalert.min.js"></script>
<script src="assets/js/sweet-alert/app.js"></script>

<script src="assets/js/select2/tagify.js"></script>
<script src="assets/js/select2/tagify.polyfills.min.js"></script>
<script src="assets/js/select2/intltelinput.min.js"></script>
<script src="assets/js/select2/telephone-input.js"></script>
<script src="assets/js/select2/custom-inputsearch.js"></script>
<script src="assets/js/select2/select3-custom.js"></script>
<script src="assets/js/height-equal.js"></script>

<!-- Sidebar jquery-->
<script src="assets/js/script.js"></script>


<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>



<script>
    document.getElementById("cleave-phone-number").addEventListener("input", function(e) {
        this.value = this.value.replace(/\D/g, ""); // Removes all non-numeric characters
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10); // Trims the value to 10 digits
        }
    });
</script>




<script src="assets/js/form-validation-custom.js"></script>


<script>
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            // Fetch all the forms we want to apply custom Bootstrap validation styles to
            var forms = document.getElementsByClassName('needs-validation');
            // Loop over them and prevent submission
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
</script>


<script>
    function validatePasswords(event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('cm_password').value;

        if (password !== confirmPassword) {
            event.preventDefault(); // Prevent form submission
            alert('Passwords do not match. Please try again.');
        }
    }
</script>