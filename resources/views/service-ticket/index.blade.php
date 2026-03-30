<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ISP - Service Ticket Management</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
    body {
        background-color: #f8f9fa;
        padding: 20px;
    }

    .container {
        max-width: 1400px;
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .btn-add {
        margin-bottom: 20px;
    }

    .action-icons i {
        margin: 0 5px;
        cursor: pointer;
        font-size: 18px;
    }

    .fa-check-circle {
        color: green;
    }

    .fa-times-circle {
        color: red;
    }

    .fa-edit {
        color: blue;
    }

    .fa-trash {
        color: red;
    }

    .modal-header {
        background-color: #0d6efd;
        color: white;
    }

    .btn-group-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .btn-delete-multiple {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-delete-multiple:hover {
        background-color: #c82333;
        transform: translateY(-2px);
    }

    .btn-delete-multiple:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
        transform: none;
    }

    .checkbox-select {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }

    .dataTables_wrapper .dt-buttons {
        margin-bottom: 10px;
    }

    #selectAll {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4">Service Ticket Management</h2>

        <div class="btn-group-header">
            <button type="button" class="btn btn-primary btn-add" id="btnAddNew">
                <i class="fas fa-plus"></i> Add New
            </button>

            <button type="button" class="btn-delete-multiple" id="btnDeleteMultiple" disabled>
                <i class="fas fa-trash-alt"></i> Delete Selected (<span id="selectedCount">0</span>)
            </button>
        </div>

        <div class="table-responsive">
            <table id="serviceTicketTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th width="5%">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th>ID</th>
                        <th>Date WO</th>
                        <th>Branch</th>
                        <th>No WO Client</th>
                        <th>Type WO</th>
                        <th>Client</th>
                        <th>Status</th>
                        <th>Teknisi</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="ticketModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New Service Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="ticketForm">
                        <input type="hidden" id="ticketId" name="id">
                        <div class="mb-3">
                            <label for="date_wo" class="form-label">Date WO</label>
                            <input type="date" class="form-control" id="date_wo" name="date_wo" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="branch" class="form-label">Branch</label>
                            <input type="text" class="form-control" id="branch" name="branch" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="no_wo_client" class="form-label">No WO Client</label>
                            <input type="text" class="form-control" id="no_wo_client" name="no_wo_client" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="type_wo" class="form-label">Type WO</label>
                            <input type="text" class="form-control" id="type_wo" name="type_wo" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="client" class="form-label">Client</label>
                            <input type="text" class="form-control" id="client" name="client" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3">
                            <label for="teknisi" class="form-label">Teknisi</label>
                            <input type="text" class="form-control" id="teknisi" name="teknisi" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="btnSave">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function() {
        let selectedIds = [];

        // Initialize DataTable
        let table = $('#serviceTicketTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: '/service-ticket/data',
                type: 'GET',
                dataSrc: function(json) {
                    // Reset selected IDs when data reloads
                    selectedIds = [];
                    updateDeleteButton();
                    return json;
                }
            },
            columns: [{
                    data: null,
                    render: function(data) {
                        return `<input type="checkbox" class="checkbox-select" value="${data.Id}">`;
                    },
                    orderable: false
                },
                {
                    data: 'Id'
                },
                {
                    data: 'date_wo',
                    render: function(data) {
                        if (data) {
                            return data.split('T')[0];
                        }
                        return '';
                    }
                },
                {
                    data: 'branch'
                },
                {
                    data: 'no_wo_client'
                },
                {
                    data: 'type_wo'
                },
                {
                    data: 'client'
                },
                {
                    data: 'is_active',
                    render: function(data) {
                        return data == 1 ? '<span class="badge bg-success">Active</span>' :
                            '<span class="badge bg-danger">No Active</span>';
                    }
                },
                {
                    data: 'teknisi'
                },
                {
                    data: null,
                    render: function(data) {
                        let statusIcon = data.is_active == 1 ?
                            '<i class="fas fa-check-circle action-status" style="color: green; cursor: pointer;" title="Set Inactive"></i>' :
                            '<i class="fas fa-times-circle action-status" style="color: red; cursor: pointer;" title="Set Active"></i>';

                        return `
                                <div class="action-icons">
                                    ${statusIcon}
                                    <i class="fas fa-edit action-edit" style="cursor: pointer;" title="Edit"></i>
                                    <i class="fas fa-trash action-delete" style="cursor: pointer;" title="Delete"></i>
                                </div>
                            `;
                    }
                }
            ],
            columnDefs: [{
                    targets: 0,
                    width: '5%',
                    orderable: false
                },
                {
                    targets: 9,
                    width: '10%',
                    orderable: false
                }
            ],
            order: [
                [1, 'desc']
            ],
            language: {
                processing: "Processing...",
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            drawCallback: function() {
                // Re-attach checkbox events after table redraw
                attachCheckboxEvents();
                updateSelectAllState();
            }
        });

        // Function to attach checkbox events
        function attachCheckboxEvents() {
            $('.checkbox-select').off('change').on('change', function() {
                let id = parseInt($(this).val());
                if ($(this).is(':checked')) {
                    if (!selectedIds.includes(id)) {
                        selectedIds.push(id);
                    }
                } else {
                    let index = selectedIds.indexOf(id);
                    if (index !== -1) {
                        selectedIds.splice(index, 1);
                    }
                }
                updateDeleteButton();
                updateSelectAllState();
            });
        }

        // Update delete button state and count
        function updateDeleteButton() {
            let count = selectedIds.length;
            $('#selectedCount').text(count);
            if (count > 0) {
                $('#btnDeleteMultiple').prop('disabled', false);
            } else {
                $('#btnDeleteMultiple').prop('disabled', true);
            }
        }

        // Update select all checkbox state
        function updateSelectAllState() {
            let totalCheckboxes = $('.checkbox-select').length;
            let checkedCheckboxes = $('.checkbox-select:checked').length;

            if (totalCheckboxes > 0 && checkedCheckboxes === totalCheckboxes) {
                $('#selectAll').prop('checked', true);
                $('#selectAll').prop('indeterminate', false);
            } else if (checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes) {
                $('#selectAll').prop('indeterminate', true);
                $('#selectAll').prop('checked', false);
            } else {
                $('#selectAll').prop('checked', false);
                $('#selectAll').prop('indeterminate', false);
            }
        }

        // Select All functionality
        $('#selectAll').off('change').on('change', function() {
            let isChecked = $(this).is(':checked');
            $('.checkbox-select').each(function() {
                $(this).prop('checked', isChecked).trigger('change');
            });
        });

        // Delete Multiple
        $('#btnDeleteMultiple').click(function() {
            if (selectedIds.length === 0) return;

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to delete ${selectedIds.length} selected record(s)!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete them!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Kirim request menggunakan POST (bukan DELETE)
                    $.ajax({
                        url: '/service-ticket/delete-multiple',
                        type: 'POST', // Gunakan POST
                        data: {
                            ids: selectedIds,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            // Clear selected IDs
                            selectedIds = [];
                            updateDeleteButton();
                            // Reload table
                            table.ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            console.log('Error details:', xhr);
                            let errorMessage = 'Failed to delete selected records';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: errorMessage
                            });
                        }
                    });
                }
            });
        });

        // Refresh table
        function refreshTable() {
            table.ajax.reload(null, false);
        }

        // Add new button click
        $('#btnAddNew').click(function() {
            $('#ticketForm')[0].reset();
            $('#ticketId').val('');
            $('#modalTitle').text('Add New Service Ticket');
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            $('#ticketModal').modal('show');
        });

        // Save button click
        $('#btnSave').click(function() {
            let id = $('#ticketId').val();
            let url = id ? `/service-ticket/${id}` : '/service-ticket';
            let method = id ? 'PUT' : 'POST';

            let formData = {
                date_wo: $('#date_wo').val(),
                branch: $('#branch').val(),
                no_wo_client: $('#no_wo_client').val(),
                type_wo: $('#type_wo').val(),
                client: $('#client').val(),
                teknisi: $('#teknisi').val(),
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            $.ajax({
                url: url,
                type: method,
                data: formData,
                success: function(response) {
                    $('#ticketModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    refreshTable();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $('.is-invalid').removeClass('is-invalid');
                        $('.invalid-feedback').text('');

                        $.each(errors, function(key, value) {
                            $(`#${key}`).addClass('is-invalid');
                            $(`#${key}`).siblings('.invalid-feedback').text(value[
                                0]);
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server'
                        });
                    }
                }
            });
        });

        // Edit and Delete using event delegation
        $('#serviceTicketTable').on('click', '.action-edit', function() {
            let data = table.row($(this).closest('tr')).data();

            $('#ticketId').val(data.Id);
            $('#date_wo').val(data.date_wo.split('T')[0]);
            $('#branch').val(data.branch);
            $('#no_wo_client').val(data.no_wo_client);
            $('#type_wo').val(data.type_wo);
            $('#client').val(data.client);
            $('#teknisi').val(data.teknisi);
            $('#modalTitle').text('Edit Service Ticket');
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            $('#ticketModal').modal('show');
        });

        $('#serviceTicketTable').on('click', '.action-delete', function() {
            let data = table.row($(this).closest('tr')).data();

            Swal.fire({
                title: 'Are you sure?',
                text: `Delete ticket ${data.no_wo_client}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/service-ticket/${data.Id}`,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            refreshTable();
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Failed to delete data'
                            });
                        }
                    });
                }
            });
        });

        // Toggle status
        $('#serviceTicketTable').on('click', '.action-status', function() {
            let data = table.row($(this).closest('tr')).data();
            let newStatus = data.is_active == 1 ? 'inactive' : 'active';

            Swal.fire({
                title: 'Change Status?',
                text: `Set ticket to ${newStatus}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/service-ticket/${data.Id}/toggle-status`,
                        type: 'PATCH',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            refreshTable();
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Failed to update status'
                            });
                        }
                    });
                }
            });
        });
    });
    </script>
</body>

</html>