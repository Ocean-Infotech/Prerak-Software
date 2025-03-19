<?php
include('root/config.php');

    $ManageStudentqry1 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='manage_ladger'";
    $menuresultreu1 = $ai_db->aiGetQueryObj($ManageStudentqry1);


    if (is_array($menuresultreu1) && count($menuresultreu1) > 0) {
        if ($menuresultreu1[0]->can_read == "1") {
            $page_nm = "Ledger";
            $pageUrl = "manage_ladger.php";

    ?>

            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
                <meta http-equiv="X-UA-Compatible" content="IE=edge">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <meta name="description" content="">
                <meta name="keywords" content="">
                <meta name="author" content="">

                <title> <?php echo $page_nm; ?></title>
                <?php include "include/css.php"; ?>

            </head>

            <body>
                <!-- loader starts-->
                <div class="loader-wrapper">
                    <div class="theme-loader">
                        <div class="loader-p"></div>
                    </div>
                </div>
                <!-- loader ends-->
                <!-- tap on top starts-->
                <div class="tap-top"><i data-feather="chevrons-up"></i></div>
                <!-- tap on tap ends-->
                <!-- page-wrapper Start-->
                <div class="page-wrapper compact-wrapper" id="pageWrapper">
                    <!-- Page Header Start-->
                    <?php include "include/header.php"; ?>
                    <!-- Page Header Ends  -->
                    <!-- Page body Start -->
                    <div class="page-body-wrapper">
                        <!-- Page Sidebar Start-->
                        <?php include "include/menu.php"; ?>
                        <!-- Page Sidebar Ends-->
                        <div class="page-body">
                            <div class="container-fluid">
                                <div class="page-title">
                                    <div class="row">
                                        <div class="col-xl-4 col-sm-7 box-col-3">
                                            <h3><?php echo $page_nm; ?></h3>
                                        </div>
                                        <div class="col-5 d-none d-xl-block">
                                        </div>
                                        <div class="">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="dashboard">
                                                        <i class="fa-solid fa-house"></i>
                                                    </a></li>
                                                <li class="breadcrumb-item"><?php echo $page_nm; ?></li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Container-fluid starts-->
                            <div class="container-fluid default-dashboard">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="card height-equal">
                                            <div class=" card-header pb-0">
                                                <p>Add <?php echo $page_nm; ?></p>
                                            </div>
                                            <div class="card-body">
                                                <form name="frm" id="frm" data-parsley-validate method="GET" action="new_ledger_pdf.php"
                                                    target="_blank" enctype="multipart/form-data">
                                                    <h6><b>Note:</b> If you want to filter records, the date field must be
                                                        selected!...</h6><br>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="party_status" class="col-form-label">Party Status</label>
                                                            <select class="form-control" id="party_status" name="party_status"
                                                                data-parsley-required="true">
                                                                <option value="">Select Party Status</option>
                                                                <option value="Sell" <?php if ($row[0]->party_status == 'Sell') { ?>
                                                                    selected="selected" <?php } ?>>Sale</option>
                                                                <option value="Buy"
                                                                    <?php if ($row[0]->party_status == 'Buy') { ?>
                                                                    selected="selected" <?php } ?>>Purchase</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label for="party" class="col-form-label">Client/Vendor Name</label>
                                                            <select class="form-control" id="party" name="party"
                                                                data-parsley-required="true">
                                                                <option value="">Select Name</option>
                                                                <?php
                                                                // Fetch Clients
                                                                $clientQuery = "SELECT * FROM " . DB_PREFIX . "clients WHERE status='active' ORDER BY id ASC";
                                                                $clients = $ai_db->aiGetQueryObj($clientQuery);

                                                                // Fetch Vendors
                                                                $vendorQuery = "SELECT * FROM " . DB_PREFIX . "vendor WHERE status='active' ORDER BY id ASC";
                                                                $vendors = $ai_db->aiGetQueryObj($vendorQuery);

                                                                // Generate JSON Data for JavaScript
                                                                $clientsData = [];
                                                                foreach ($clients as $client) {
                                                                    $clientsData[] = ['id' => $client->id, 'name' => $client->party_name];
                                                                }

                                                                $vendorsData = [];
                                                                foreach ($vendors as $vendor) {
                                                                    $vendorsData[] = ['id' => $vendor->id, 'name' => $vendor->vendor];
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-3">
                                                        <div class="col-md-6">
                                                            <label for="start_date" class="col-form-label">Start Date</label>
                                                            <input type="date" name="start_date" id="start_date"
                                                               value="<?php echo (date('Y') - 1) . '-04-01'; ?>"  class="form-control" required>
                                                            <div class="invalid-feedback ">Please select a start date.</div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label for="end_date" class="col-form-label">End Date</label>
                                                            <input type="date" name="end_date" id="end_date" class="form-control"
                                                               value="<?php echo date('Y-m-d'); ?>" required>
                                                            <div class="invalid-feedback">Please select an end date.</div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 d-flex justify-content-end mt-3">
                                                        <button type="submit" name="btn_submit" id="btn_submit"
                                                            class="btn btn-primary me-2">
                                                            Submit
                                                        </button>
                                                        <a href="<?php echo $pageUrl; ?>" class="btn btn-warning">
                                                            Cancel
                                                        </a>
                                                    </div>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Complex headers (rowspan and colspan) Ends-->
                            </div>
                            <!-- Container-fluid Ends-->
                        </div>
                        <!-- footer start-->
                        <?php include "include/footer.php"; ?>
                    </div>
                </div>
                <?php include "include/js.php"; ?>

                <?php include "include/extrajs.php"; ?>

                <?php include "include/msg.php"; ?>



                <script>
                    $(document).ready(function() {
                        $("#party_status").click(function() {
                            var party_status = $(this).val();
                            $.ajax({
                                type: "POST",
                                data: {
                                    party_status: party_status
                                },
                                url: "get_party_name.php",
                                success: function(data) {
                                    // console.log(data);
                                    $("#party").html(data);
                                }
                            });
                        });
                    });
                </script>


                <script>
                    // document.addEventListener("DOMContentLoaded", function() {
                    //     var partyStatus = document.getElementById("party_status");
                    //     var partySelect = document.getElementById("party");

                    //     var clients = <?php echo json_encode($clientsData); ?>;
                    //     var vendors = <?php echo json_encode($vendorsData); ?>;

                    //     function updatePartyOptions() {
                    //         var selectedStatus = partyStatus.value;
                    //         partySelect.innerHTML = '<option value="">Select Name</option>';

                    //         var options = selectedStatus === "sale" ? clients : (selectedStatus === "purchase" ? vendors : []);

                    //         options.forEach(function(item) {
                    //             var option = document.createElement("option");
                    //             option.value = item.id;
                    //             option.textContent = item.name;
                    //             partySelect.appendChild(option);
                    //         });
                    //     }

                    //     partyStatus.addEventListener("change", updatePartyOptions);

                    //     // Load correct options if status is pre-selected
                    //     updatePartyOptions();
                    // });
                </script>

                <style>
                    .dataTables_filter {
                        margin: 50px -35px 0px 0px;
                    }
                </style>

                <script>
                    // document.addEventListener("DOMContentLoaded", function() {
                    //     let today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                    //     document.getElementById("end_date").value = today; // Set end_date default to today
                    //     document.getElementById("end_date").setAttribute("min", today); // Prevent past dates for end_date

                    //     document.getElementById("start_date").addEventListener("change", function() {
                    //         let endDateField = document.getElementById("end_date");

                    //         if (endDateField.value < this.value) {
                    //             endDateField.value = this.value; // Adjust end date if it's before start date
                    //         }

                    //         endDateField.setAttribute("min", this.value); // Ensure end date is after start date
                    //     });
                    // });
                </script>
            </body>

            </html>
<?php
        } else {

            $ai_core->aiGoPage("dashboard.php");
        }
    }



?>