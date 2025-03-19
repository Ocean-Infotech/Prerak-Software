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
             event.preventDefault();
             alert('Passwords do not match. Please try again.');
         }
     }
 </script>

 <script>
     document.getElementById("cm_password").addEventListener("keyup", function() {
         const password = document.getElementById("password").value;
         const confirmPassword = this.value;
         const errorElement = document.getElementById("password-error");

         if (password && confirmPassword && password !== confirmPassword) {
             errorElement.style.display = "block";
         } else {
             errorElement.style.display = "none";
         }
     });
 </script>

 <script>
     function fetchLocation(pincode) {
         if (pincode.length !== 6) {
             alert("Please enter a valid 6-digit pincode.");
             return;
         }

         fetch('fetch_location.php', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/x-www-form-urlencoded',
                 },
                 body: `pincode=${pincode}`,
             })
             .then((response) => response.json())
             .then((data) => {
                 if (data.success) {
                     document.getElementById("city").value = data.city;
                     document.getElementById("state").value = data.state;
                 } else {
                     alert(data.message || "Pincode not found.");
                     document.getElementById("city").value = "";
                     document.getElementById("state").value = "";
                 }
             })
             .catch((error) => {
                 console.error("Error fetching location data:", error);
                 alert("Failed to fetch location. Please try again.");
             });
     }
 </script>

 <script>
     function validateGSTIN() {
         const gstin = document.getElementById("gstin").value;
         const errorElement = document.getElementById("gstin-error");

         const gstinPattern = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[0-9]{1}[A-Z]{1}[0-9]{1}$/;

         if (!gstin.match(gstinPattern)) {
             errorElement.style.display = "block";
         } else {
             errorElement.style.display = "none";
         }

         // Convert text to uppercase while typing
         document.getElementById("gstin").value = gstin.toUpperCase();
     }
 </script>


 <script>
     $(document).ready(function() {
         $('#example').DataTable({
             "paging": true, // Enable pagination
             "searching": true, // Enable search functionality
             "ordering": true, // Enable sorting
             "responsive": true, // Make table responsive
             "pageLength": 10, // Default number of rows
             "lengthMenu": [5, 10, 25, 50, 100], // Page length options
             "language": {
                 "paginate": {
                     "previous": "<i class='fas fa-chevron-left'></i>",
                     "next": "<i class='fas fa-chevron-right'></i>"
                 },
                 "lengthMenu": "Show _MENU_ entries",
                 "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                 "search": "<i class='fas fa-search'></i> Search:",
                 "zeroRecords": "No matching records found"
             }
         });
     });
 </script>
 <!-- <script>
     $(document).on('input', 'input[name="rate[]"], input[name="quantity[]"], .gst_rate', function() {
         calculateTotals();
     });
     $(document).ready(function() {
         $('#description').select2(); // Activates search functionality
     });

     $(document).on('click', '.addMore', function() {
         var rowCount = $('#productTable tr').length + 1;
         var row = `
        <tr>
            <td>${rowCount}</td>
            <td><select class="description form-control"  id="description" name="description[]">
                <option value="">Select Product</option>
                <?php
                $qry_product = "SELECT * FROM tbl_product_details ORDER BY id ASC";
                $result_pro_details = $ai_db->aiGetQueryObj($qry_product);
                foreach ($result_pro_details as $row_pro) {
                    echo '<option value="' . $row_pro->id . '">' . $row_pro->product_name . '</option>';
                }
                ?>
            </select></td>
            <td><input type="text" class="form-control hsn_code" name="hsn_code[]" placeholder="HSN Code"></td>
                                                                    <td><input type="number" class="form-control purchase_price" name="rate[]" readonly></td>

            <td><input type="number" class="form-control" name="quantity[]" placeholder="Qty"></td>
            <td>
                <select class="form-control gst_rate" name="gst_rate[]">
                    <option value="0">0%</option>
                    <option value="5">5%</option>
                    <option value="12">12%</option>
                    <option value="18">18%</option>
                    <option value="28">28%</option>
                </select>
            </td>
            <td><input type="text" class="form-control net_amount" name="net_amount[]" placeholder="Net Amount" readonly></td>
            <td><button type="button" class="btn btn-danger removeRow"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
        </tr>
    `;
         $('#productTable').append(row);
         $('.description').select2();
         calculateTotals();
     });

     $(document).on('click', '.removeRow', function() {
         $(this).closest('tr').remove();
         calculateTotals();
     });

     function calculateTotals() {
         let totalAmount = 0;
         let cgstTotal = 0;
         let sgstTotal = 0;

         $('#productTable tr').each(function() {
             var rate = parseFloat($(this).find('input[name="rate[]"]').val()) || 0;
             var quantity = parseFloat($(this).find('input[name="quantity[]"]').val()) || 0;
             var gstRate = parseFloat($(this).find('.gst_rate').val()) || 0;

             if (rate > 0 && quantity > 0) {
                 var netAmount = rate * quantity;
                 var totalGST = (netAmount * gstRate) / 100;
                 var cgst = totalGST / 2;
                 var sgst = totalGST / 2;

                 $(this).find('input[name="net_amount[]"]').val(netAmount.toFixed(2));

                 totalAmount += netAmount;
                 cgstTotal += cgst;
                 sgstTotal += sgst;
             }
         });

         $('#totalAmount').val('₹' + totalAmount.toFixed(2));
         $('#cgst').val('₹' + cgstTotal.toFixed(2));
         $('#sgst').val('₹' + sgstTotal.toFixed(2));
         $('#grandTotal').val('₹' + (totalAmount + cgstTotal + sgstTotal).toFixed(2));
     }
 </script> -->


 <script>
     $(document).on('input', 'input[name="rate[]"], input[name="quantity[]"], .gst_rate', function() {
         calculateTotals();
     });
     $(document).ready(function() {
         $('#description').select2(); // Activates search functionality
     });

    

     $(document).on('click', '.removeRow', function() {
         $(this).closest('tr').remove();
         calculateTotals();
     });

     function calculateTotals() {
         let totalAmount = 0;
         let cgstTotal = 0;
         let sgstTotal = 0;

         $('#sales_productTable tr').each(function() {
             var rate = parseFloat($(this).find('input[name="rate[]"]').val()) || 0;
             var quantity = parseFloat($(this).find('input[name="quantity[]"]').val()) || 0;
             var gstRate = parseFloat($(this).find('.gst_rate').val()) || 0;

             if (rate > 0 && quantity > 0) {
                 var netAmount = rate * quantity;
                 var totalGST = (netAmount * gstRate) / 100;
                 var cgst = totalGST / 2;
                 var sgst = totalGST / 2;

                 $(this).find('input[name="net_amount[]"]').val(netAmount.toFixed(2));

                 totalAmount += netAmount;
                 cgstTotal += cgst;
                 sgstTotal += sgst;
             }
         });

         let exactGrandTotal = totalAmount + cgstTotal + sgstTotal;
         let roundedGrandTotal = Math.round(exactGrandTotal);
         let roundOff = roundedGrandTotal - exactGrandTotal;

         // Update values in input fields
         $('#totalAmount').val('₹' + totalAmount.toFixed(2));
         $('#cgst').val('₹' + cgstTotal.toFixed(2));
         $('#sgst').val('₹' + sgstTotal.toFixed(2));
         $('#roundOffAmount').val('₹' + roundOff.toFixed(2));

         // Show or hide Round Off field dynamically
         if (roundOff !== 0) {
             $('#roundOffContainer').show();
         } else {
             $('#roundOffContainer').hide();
         }

         let gstTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
         $('#Total_gst').val('₹' + gstTotal.toFixed(2));

         // Final Grand Total calculation with Round Off
         let finalGrandTotal = totalAmount + cgstTotal + sgstTotal + roundOff;
         $('#grandTotal').val('₹' + finalGrandTotal.toFixed(2));
     }
 </script>

 <script>
     function GetPrint() {
         /*For Print*/
         window.print();
     }

     function BtnAdd() {
         var des = document.getElementById('description').value;
         var hsn = document.getElementById('hsn_code').value;
         var rate = document.getElementById('price').value;
         var gstin = document.getElementById('gst_percentage').value;

         console.log(gstin);

         // console.log(des,hsn,rate,qty);
         var i = ($('#TBody tr').length - 1) + 1;
         /*Add Button*/
         if (des != "") {
             $(".table tbody tr").last().after(
                 '<tr id="TRow">' +
                 '<th>' + i + '</th>' +
                 '<td><input type="text" class="form-control" name="des[]" id="des" value="' + des + '" autocomplete="off"></td>' +
                 '<td><input type="text" class="form-control" name="hsn[]" id="hsn" value="' + hsn + '"></td>' +
                 '<td><input type="text" class="form-control" name="rate[]" id="rate"autocomplete="off" value="' + rate + '"></td>' +
                 '<td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);"></td>' +
                 '<input type="hidden" class="form-control" name="gstin[]" id="gstin" value="' + gstin + '" autocomplete="off" data-parsley-required="false">' +
                 '<td><input type="text" class="form-control" name="amount[]" id="amount"></td>' +
                 '<td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="BtnDel(this)">X</button></td>' +
                 '</tr>'
             );
         } else {
             document.getElementById('error').innerHTML = "product name must be entered!...";
         }
         $('#description').val("");
         $('#hsn_code').val("");
         $('#price').val("");
         $('#quantity').val("");
         $('#gst_percentage').val("");


     }


     function EdtAdd() {
         /*Add Button*/
         var des = document.getElementById('description').value;
         var hsn = document.getElementById('hsn_code').value;
         var rate = document.getElementById('price').value;
         var gstin = document.getElementById('gst_percentage').value;
         // console.log(des,hsn,rate,qty);
         var i = ($('#TBody tr').length) + 1;
         /*Add Button*/
         if (des != "") {
             $(".table tbody tr").last().after(
                 '<tr id="TRow">' +
                 '<th>' + i + '</th>' +
                 '<input type="hidden" value="" name="pro_id[]" id="id"></input>' +
                 '<td><input type="text" class="form-control" name="des[]" id="des" value="' + des + '" autocomplete="off"></td>' +
                 '<td><input type="text" class="form-control" name="hsn[]" id="hsn" value="' + hsn + '"></td>' +
                 '<td><input type="text" class="form-control" name="rate[]" id="rate"autocomplete="off" onkeyup="Calc(this);" value="' + rate + '"></td>' +
                 '<td><input type="text" class="form-control" name="qty[]" id="qty" onkeyup="Calc(this);"></td>' +
                 '<input type="hidden" class="form-control" name="gstin[]" id="gstin" value="' + gstin + '" autocomplete="off" data-parsley-required="false">' +
                 '<td><input type="text" class="form-control" name="amount[]" id="amount"></td>' +
                 '<td class="NoPrint"><button type="button" class="btn btn-sm btn-danger" onclick="EdtDel(this)">X</button></td>' +
                 '</tr>'
             );
         } else {
             document.getElementById('error').innerHTML = "product name must be entered!...";
         }
         $('#description').val("");
         $('#hsn_code').val("");
         $('#price').val("");
         $('#quantity').val("");
         $('#gst_percentage').val("");


     }

     function BtnDel(v) {
         /*Delete Button*/
         $(v).parent().parent().remove();
         GetTotal();
     }

     function EdtDel(v) {
         /*Delete Button*/
         var index = $(v).parent().parent().index();
         var product_id = document.getElementsByName("pro_id[]")[index].value;
         console.log(product_id);

         if (product_id != "") {
             $.ajax({
                 url: "ajex_quotation_party_search.php",
                 method: "post",
                 data: {
                     delete: product_id,
                 },
                 success: function(response) {
                     console.log(response);
                 },
             });
             $(v).parent().parent().remove();
             GetTotal();
         } else {
             $(v).parent().parent().remove();
             GetTotal();
         }
     }


     function Calc(v) {
         /*Detail Calculation Each Row*/
         var index = $(v).parent().parent().index();

         var qty = document.getElementsByName("qty[]")[index].value;
         var rate = document.getElementsByName("rate[]")[index].value;

         var amt = rate * qty;
         document.getElementsByName("amount[]")[index].value = amt.toFixed(2);

         GetTotal();
     }


     function GetTotal() {
         /*Footer Calculation*/
         var sum = 0;
         var amts = document.getElementsByName("amount[]");
         var gst = document.getElementsByName("gstin[]");
         console.log(gstin);

         var gstin = 0;

         for (let index = 0; index < amts.length; index++) {
             var amt = amts[index].value;
             sum = +(sum) + +(amt);

             var GST = gst[index].value;

             // console.log(GST);
             var count_gstin = amt * GST;

             gstin = +(gstin) + +(count_gstin);

         }
         document.getElementById("FTotal").value = sum;

         console.log(gstin);
         var sgst = gstin;
         var cgst = sgst;

         document.getElementById("CGST").value = sgst.toFixed(2);
         document.getElementById("SGST").value = cgst.toFixed(2);
         var net = +(cgst) + +(sgst) + +(sum);
         document.getElementById("FNet").value = Math.round(net);
         $('#PFNet').val(Math.round(net));
     }

     function keypress(v) {
         var index = $(v).parent().parent().index();
         var des = document.getElementsByName("description[]")[index].value;
         // alert(des);
         let searchText = des;
         console.log(searchText);
         if (searchText != "") {
             $.ajax({
                 url: "ajex_quotation_party_search.php",
                 method: "post",
                 data: {
                     query1: searchText,
                 },
                 success: function(response) {
                     // console.log(response);
                     $("#ans").html(response);
                     // $("").html("");
                 },
             });
         } else {
             $("#ans").html("");
         }
     }

     function clickBTN(v) {
         // alert(v);
         let i = $('#TBody tr').length - 1;

         var index = $(v).parent().parent().index();

         // console.log(index);
         if (v != "") {
             $.ajax({
                 url: "ajex_quotation_party_search.php",
                 method: "post",
                 data: {
                     product: v,
                 },
                 dataType: 'json',
                 success: function(response) {
                     // console.log();
                     $('#description').val(response[2]);
                     $('#hsn_code').val(response[0]);
                     $('#price').val(response[1]);
                     $("#ans").html("");

                 },
             });
         } else {
             $("#ans").html("");
         }
     }
 </script>