<?php

if (isset($_GET['msg']) && $_GET['msg'] == '1') {
    echo '<script> showSuccessNotification(); </script>';
}

if (isset($_GET['msg']) && $_GET['msg'] == '2') {
    echo '<script> showupadateNotification(); </script>';
}

if (isset($_GET['msg']) && $_GET['msg'] == '3') {
    echo '<script> showdelectNotification(); </script>';
}

if (isset($_GET['msg']) && $_GET['msg'] == '4') {
    echo '<script> showuniqNotification(); </script>';
}

if (isset($_GET['msg']) && $_GET['msg'] == '5') {
    echo '<script> showcompnayNotification(); </script>';
}
if (isset($_GET['msg']) && $_GET['msg'] == '8') {
    echo '<script> show20lakupNotification(); </script>';
}
?>



<script>
(function($) {
    "use strict";

    function showSuccessNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong>Record Inserted Successfully!</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000,
                showProgressbar: true,
                timer: 300,
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }

    $(document).ready(function() {
        if (window.location.search.includes('msg=1')) {
            showSuccessNotification();
        }
    });


    function showUpdateNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong>Record Updated Successfully!</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000, // Notification duration
                showProgressbar: true,
                timer: 300, // Timer for the notification to disappear
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }

    $(document).ready(function() {
        if (window.location.search.includes('msg=2')) {
            showUpdateNotification();

            setTimeout(function() {
                $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 2500);
        }
    });
    
    function showdelectNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong>Record Deleted Successfully!</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000,
                showProgressbar: true,
                timer: 300,
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }

    $(document).ready(function() {
        if (window.location.search.includes('msg=3')) {
            showdelectNotification();
        }
    });

    function showuniqNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong>This Email Or Mobile Number Is Already In Use.</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000, // Notification duration
                showProgressbar: true,
                timer: 300, // Timer for the notification to disappear
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }

    $(document).ready(function() {
        if (window.location.search.includes('msg=8')) {
            show20lakupNotification();

            setTimeout(function() {
                $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 2500);
        }
    });

    function show20lakupNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong> Transaction not available for amounts above 20 lakh!</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000, // Notification duration
                showProgressbar: true,
                timer: 300, // Timer for the notification to disappear
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }


    $(document).ready(function() {
        if (window.location.search.includes('msg=4')) {
            showuniqNotification();

            setTimeout(function() {
                $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 2500);
        }
    });

    $(document).ready(function() {
        if (window.location.search.includes('msg=5')) {
            showcompnayNotification();

            setTimeout(function() {
                $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 2500);
        }
    });



    function showcompnayNotification() {
        $.notify(
            '<i class="fa fa-bell-o"></i><strong>Company has reached the maximum record limit of 3. Cannot add more records.</strong>', {
                type: "theme",
                allow_dismiss: true,
                delay: 2000, // Notification duration
                showProgressbar: true,
                timer: 300, // Timer for the notification to disappear
                animate: {
                    enter: "animated fadeInDown",
                    exit: "animated fadeOutUp",
                },
            }
        );
    }

    $(document).ready(function() {
        // Check if URL contains 'msg=5' and show notification
        if (window.location.search.includes('msg=5')) {
            showCompanyNotification();
            setTimeout(function() {
                $(".notifyjs-corner").children().last().fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 2500);
        }

        // Attach click event to elements with .delete_check class
        $(document).on("click", ".delete_check", function(e) {
            e.preventDefault(); // Prevent default action
            var link = $(this).attr('href'); // Get delete URL from data attribute

            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to delete this item?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, keep it',
                reverseButtons: true,
                customClass: {
                    title: 'swal-title-black' // Custom class for title color
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = link;
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire(
                        'Cancelled',
                        'Your item is safe!',
                        'error',
                    );
                }
            });
        });
    });

})

(jQuery);
</script>