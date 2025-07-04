$(function () {
    "use strict";
    $(document).on('click', '.delete-confirm', function () {
        let $button = $(this);
        let parentTable = $(this).parents('.dataTable');
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');
        let reload = $(this).data('reload');
        let type = $(this).attr('type');

        if(type === 'remove') return;
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Delete Data",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete it!',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                        _method: 'DELETE'
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            ).then(r =>{
                                //location.reload();
                                const dt = parentTable.DataTable();

                                if (reload && parentTable) {
                                    location.reload();
                                } else if (parentTable) {
                                    if (dt.ajax?.url()) {
                                        // AJAX-based DataTable
                                        dt.ajax.reload();
                                    } else {
                                        // Non-AJAX DataTable (client-side)
                                        dt.draw(); // Just redraw (e.g. after data mutation)
                                    }
                                }
                                // Refresh all select2 for data;
                                refreshSelect2();

                            })


                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });


            }
        })
    });
});

$(function () {
    "use strict";
    $(document).on('click', '.archive-confirm', function () {

        let parentTable = $(this).parents('.dataTable');
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');
        let reload = $(this).data('reload');
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Archive",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Archive it!',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                        _method: 'PUT'
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Archived!',
                                'Your entry has been archived.',
                                'success'
                            ).then(r =>{
                                //location.reload();
                                const dt = parentTable.DataTable();

                                if (reload && parentTable) {
                                    location.reload();
                                } else if (parentTable) {
                                    if (dt.ajax?.url()) {
                                        // AJAX-based DataTable
                                        dt.ajax.reload();
                                    } else {
                                        // Non-AJAX DataTable (client-side)
                                        dt.draw(); // Just redraw (e.g. after data mutation)
                                    }
                                }
                                // Refresh all select2 for data;
                                refreshSelect2();

                            })


                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });


            }
        })
    });
});


$(function () {
    "use strict";
    $(document).on('click', '.reminder-confirm', function () {

        let parentTable = $(this).parents('.dataTable');
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');
        let reload = $(this).data('reload');
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to send a reminder notification",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                        _method: 'GET'
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Sent!',
                                'Reminder notification has been sent.',
                                'success'
                            ).then(r =>{
                                //location.reload();
                                const dt = parentTable.DataTable();

                                if (reload && parentTable) {
                                    location.reload();
                                } else if (parentTable) {
                                    if (dt.ajax?.url()) {
                                        // AJAX-based DataTable
                                        dt.ajax.reload();
                                    } else {
                                        // Non-AJAX DataTable (client-side)
                                        dt.draw(); // Just redraw (e.g. after data mutation)
                                    }
                                }

                                // Refresh all select2 for data;
                                refreshSelect2();

                            })


                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });


            }
        })
    });
});


$(function () {
    "use strict";
    $(document).on('click', '.cancel-application', function () {
        let parentTable = $(this).parents('.dataTable');
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');
        let reload = $(this).data('reload');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to cancel application, This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Cancel it!',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Cancel!',
                                'Your application has been canceled.',
                                'success'
                            ).then(r =>{
                                //location.reload();
                                const dt = parentTable.DataTable();

                                if (reload && parentTable) {
                                    location.reload();
                                } else if (parentTable) {
                                    if (dt.ajax?.url()) {
                                        // AJAX-based DataTable
                                        dt.ajax.reload();
                                    } else {
                                        // Non-AJAX DataTable (client-side)
                                        dt.draw(); // Just redraw (e.g. after data mutation)
                                    }
                                }
                                // Refresh all select2 for data;
                                refreshSelect2();

                            })


                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });


            }
        })
    });
});

$(function () {
    "use strict";
    $(document).on('click', '.leave-approval-confirm, .approval-confirm', function () {
        let parentTable = $(this).parents('.dataTable');
        let url = $(this).data('route');
        let title = $(this).data('user-name');
        let csrf = $(this).data('csrf');
        let approval_id = $(this).data('approval-id');
        let canApprove = $(this).data('bs-approved-permission');
        let canReject = $(this).data('bs-reject-permission');

        Swal.fire({
            title: "Application approved by " + title,
            input: "text",
            inputPlaceholder: "Type here if any comments...",
            showConfirmButton: canApprove,
            showCancelButton: true,
            showDenyButton: canReject,
            confirmButtonColor: '#0EA5DF',
            cancelButtonColor: '#030303',
            denyButtonColor: '#d33',
            confirmButtonText: 'Approve it!',
            denyButtonText: "Reject it!",
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                console.log(result.value);
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                        _method: 'PUT',
                        reason: result.value,
                        status: 'approved',
                        approval_id: approval_id
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Approved!',
                                data.message,
                                'success'
                            ).then(r =>{
                                //location.reload();
                                if(parentTable) {
                                    parentTable.DataTable().ajax.reload();
                                }
                                // Refresh all select2 for data;
                                refreshSelect2();
                            })
                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });


            }else if (result.isDenied) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _token: csrf,
                        _method: 'PUT',
                        reason: null,
                        status: 'rejected',
                        approval_id: approval_id
                    },
                    success: function (data) {
                        if (data.error) {
                            Swal.fire(
                                'Error!',
                                data.error,
                                'error'
                            )
                        }else{
                            Swal.fire(
                                'Rejected!',
                                data.message,
                                'success'
                            ).then(r =>{
                                //location.reload();
                                if(parentTable) {
                                    parentTable.DataTable().ajax.reload();
                                }
                                // Refresh all select2 for data;
                                refreshSelect2();
                            })
                        }

                    },
                    error: function (request, status, error) {
                        alert(error);
                    }
                });
            }
        })
    });
});

$(function () {
    "use strict";
    $(document).on('click', '.transfer-approve', function () {
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Approve Transfer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _method: 'POST',
                        _token: csrf,
                    },
                    success: function (data) {

                        location.reload();

                    }
                });
                Swal.fire(
                    'Approved!',
                    'Your Transfer has been Approved.',
                    'success'
                )
            }
        })


    });
});

$(function () {
    "use strict";
    $(document).on('click', '.voucher-approve', function () {
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Approve Voucher",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Approve it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _method: 'POST',
                        _token: csrf,
                    },
                    success: function (data) {

                        location.reload();

                    }
                });
                Swal.fire(
                    'Approved!',
                    'Your Voucher has been Approved.',
                    'success'
                )
            }
        })


    });
});


function confirm() {
    let link = $('#status_route').val();
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to Approve 2",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, confirm it!'
    }).then((result) => {
        if (result.value) {
            window.location.href = link;
            Swal.fire(
                'Confirmed!',
                'Your Enrollment has been approved.',
                'success'
            )
        }
    })
}

$(function () {
    "use strict";
    $(document).on('click', '.reverse-voucher', function () {
        let url = $(this).data('route');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Reverse this Voucher",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'GET',
                    dataType: 'json',
                    url: url,
                    data: {
                        _method: 'GET'
                    },
                    success: function (data) {

                        location.reload();

                    }
                });
                Swal.fire(
                    'Done!',
                    'Voucher has been Reversed.',
                    'success'
                )
            }
        })


    });
});


$(function () {
    "use strict";
    $(document).on('click', '.deactive-employee', function () {
        let url = $(this).data('route');
        let csrf = $(this).data('csrf');

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to Deactive Data",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Deactive it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: url,
                    data: {
                        _method: 'POST',
                        _token: csrf,
                    },
                    success: function (data) {
                        location.reload();
                    }
                });
                Swal.fire(
                    'Deactived!',
                    'Your Employee has been Deactived.',
                    'success'
                )
            }
        })
    });
});
