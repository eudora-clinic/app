<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eudora - Report Guest Online Admin</title>

    <style>
        .btn-primary {
            background-color: #e0bfb2 !important;
            color: #666666 !important;
            border: none;
            transition: background-color 0.3s ease;
        }


        .nav-tabs {
            border-bottom: 2px solid #e0bfb2;
        }

        .nav-tabs .nav-item {
            margin-right: 5px;
        }

        .nav-tabs .nav-link {
            background-color: #f5e5de;
            /* Warna latar belakang tab */
            border: 1px solid #e0bfb2;
            color: #8b5e4d;
            /* Warna teks */
            border-radius: 8px 8px 0 0;
            /* Membuat sudut atas membulat */
            padding: 10px 15px;
            font-weight: bold;
            transition: all 0.3s ease-in-out;
        }

        .nav-tabs .nav-link:hover {
            background-color: #e0bfb2;
            color: white;
        }

        .nav-tabs .nav-link.active {
            background-color: #e0bfb2 !important;
            color: white;
            border-bottom: 2px solid #d1a89b;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 15px !important;
            margin-bottom: 10px !important;
        }

        .tab-content {
            padding: 0 !important;
        }

        .bg-thead {
            background-color: #f5e0d8 !important;
            color: #666666 !important;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 100 !important;
        }

        .mycontaine {
            font-size: 12px !important;
        }

        /* Jika diperlukan, pastikan semua elemen di dalamnya mewarisi ukuran font tersebut */
        .mycontaine * {
            font-size: inherit !important;
        }

        .card-header-info {
            background: #f5e0d8;
        }
    </style>
</head>

<body>
    <div>
        <div class="mycontaine">
            <div class=" ">
                <div class="row gx-4">
                    <div class="col-md-12 mt-3">
                        <div class=" " id="dailySales">
                            <div class="card p-4">
                                <!-- <h3 class="card-header card-header-info d-flex justify-content-between align-items-center"
                                    style="font-weight: bold; color: #666666;">
                                    SUBACCOUNT XENDIT
                                </h3> -->
                                <ul class="nav nav-tabs mt-3" id="purchaseTabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link active" id="draft-tab" data-bs-toggle="tab" data-bs-target="#draftTab" type="button" role="tab" style="width:100%">CUSTOMER TRANSACTION APPROVEMENT</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejectedTab" type="button" role="tab" style="width:100%">CUSTOMER TRANSACTION HISTORY</button>
                                    </li>
                                </ul>

                                <div class="tab-content p-3 border border-top-0" id="purchaseTabsContent">

                               
                                <div class="tab-pane fade show active" id="draftTab" role="tabpanel">
                                    <div class="row">
                                        <div class="col">
                                            <h3 class="card-header card-header-info d-flex justify-content-between align-items-center m-3"
                                                style="font-weight: bold; color: #666666;">
                                                CUSTOMER TRANSACTION REPORT
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="row mb-3 m-3">
                                        <div class="col-md-3">
                                            <label for="filterDate" class="form-label">Filter by Date</label>
                                            <input type="date" id="filterDate" class="form-control" value="">
                                        </div>
                                    </div>

                                    <div class="table-wrapper p-4">
                                        <table class="table table-bordered table-striped">
                                            <tbody>
                                                <tr>
                                                    <th width="25%">Account Balance</th>
                                                    <td id="balance"></td>
                                                </tr>
                                        </table>       
                                    </div>

                                    <div class="table-wrapper p-4">   
                                        <div class="table-responsive">
                                            <table id="tableTransaction" class="table table-bordered table-striped table-hover" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Refference ID</th>
                                                        <th>Customer Name</th>
                                                        <th>Withdraw Amount</th>
                                                        <th>Channel Code</th>
                                                        <th>Account Number</th>
                                                        <th>Account Holder Name</th>
                                                        <th>Description</th>
                                                        <th>Withdraw Status</th>
                                                        <th>Request Date</th>
                                                        <th>Approve Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Approved Table -->
                                <div class="tab-pane fade" id="rejectedTab" role="tabpanel">
                                    <div class="row">
                                        <div class="col">
                                            <h3 class="card-header card-header-info d-flex justify-content-between align-items-center m-3"
                                                style="font-weight: bold; color: #666666;">
                                                CUSTOMER HISTORY TRANSACTION REPORT
                                            </h3>
                                        </div>
                                    </div>
                                    <div class="row mb-3 m-3">
                                        <div class="col-md-3">
                                            <label for="filterDate" class="form-label">Filter by Date</label>
                                            <input type="date" id="filterDate" class="form-control" value="">
                                        </div>
                                    </div>

                                    <div class="table-wrapper p-4">
                                        <table class="table table-bordered table-striped">
                                            <tbody>
                                                <tr>
                                                    <th width="25%">Account Balance</th>
                                                    <td id="balance2"></td>
                                                </tr>
                                        </table>       
                                    </div>
                                    <div class="table-wrapper p-4">   
                                        <div class="table-responsive">
                                            <table id="tableHistory" class="table table-bordered table-striped table-hover" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Refference ID</th>
                                                        <th>Customer Name</th>
                                                        <th>Withdraw Amount</th>
                                                        <th>Channel Code</th>
                                                        <th>Account Number</th>
                                                        <th>Account Holder Name</th>
                                                        <th>Description</th>
                                                        <th>Withdraw Status</th>
                                                        <th>Request Date</th>
                                                        <th>Approve Date</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal Add Transaction -->
                    <div class="modal fade" id="modalTransaction" tabindex="-1" aria-labelledby="modalTransactionLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                        
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalTransactionLabel">Request a Withdraw</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form id="formTransaction">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="reference_id" class="form-label"><strong>Reference ID</strong></label>
                                    <input type="text" class="form-control" id="reference_id" name="reference_id" value="MYREF-<?= date('YmdHis') ?>" required readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="channel_code" class="form-label"><strong>Choose Account</strong></label>
                                    <select id="accountSelect" style="width:100%"></select>
                                </div>
                                <small id="amountInfo" class="form-text text-muted" style="display:none;"></small>
                                <div class="mb-3">
                                    <label for="amount" class="form-label"><strong>Amount</strong></label>
                                    <input type="number" class="form-control" id="amount" name="amount" required>
                                </div>
                                <div class="mb-3">
                                    <label for="channel_code" class="form-label"><strong>Description</strong></label>
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Request Withdraw</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>


                    <!-- Modal Add Account -->
                    <div class="modal fade" id="modalAccount" tabindex="-1" aria-labelledby="modalAccountLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                            <div class="modal-header">
                                <h5 class="modal-title" id="modalAccountLabel">Add Account</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <form id="formAccount">
                                <div class="modal-body">
                                    <input type="hidden" name="subaccountid" value="<?= $id ?>">
                                    <div class="mb-3">
                                        <label for="account_holder_name" class="form-label">Account Holder Name</label>
                                        <input type="text" class="form-control" id="account_holder_name" name="account_holder_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="account_holder_name" class="form-label">Account Number</label>
                                        <input type="text" class="form-control" id="account_number" name="account_number" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="channel_name" class="form-label">Channel</label><br>
                                        <select class="form-control" id="payoutChannel" width="100%" name="channel_code"></select>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Account</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEditAccount" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <form id="formEditAccount">
                                <div class="modal-header">
                                <h5 class="modal-title">Edit Account</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                <input type="hidden" id="edit_id" name="id">

                                <div class="mb-3">
                                    <label class="form-label">Account Holder Name</label>
                                    <input type="text" class="form-control" id="edit_account_holder_name" name="account_holder_name" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Account Number</label>
                                    <input type="text" class="form-control" id="edit_account_number" name="account_number" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Channel Code</label>
                                    <input type="text" class="form-control" id="edit_channel_code" name="channel_code" required>
                                </div>
                                </div>
                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    const accountid = "<?= isset($id) ? $id : '' ?>";
    const baseUrl = "<?= base_url('') ?>";

    $('#accountSelect').select2({
        placeholder: '-- Pilih Account --',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#modalTransaction'),
        ajax: {
            url: baseUrl + "api/transactions/getAccountByAccountId/" + accountid,
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                if (data.status === "success") {
                    return {
                        results: data.data.map(function(acc) {
                            return {
                                id: acc.subaccountid,
                                text: acc.account_holder_name + " (" + acc.channel_code + " - " + acc.account_number + ")",
                                raw: acc,
                                disabled: acc.isactive == 0 // ✅ Nonaktifkan opsi jika isactive = 0
                            };
                        })
                    };
                } else {
                    return { results: [] };
                }
            },
            cache: true
        }
    });

    $('#accountSelect').on('select2:select', function (e) {
        const data = e.params.data.raw; // object hasil dari processResults

        if (data && data.channel_code) {
            // Panggil API getPayoutChannel
            $.ajax({
                url: "https://sys.eudoraclinic.com:84/app/api/transactions/getPayoutChannel",
                type: "GET",
                dataType: "json",
                success: function(res) {
                    if (res && Array.isArray(res)) {
                        // cari channel berdasarkan channel_code
                        const channel = res.find(c => c.channel_code === data.channel_code);

                        if (channel && channel.amount_limits) {
                            const min = channel.amount_limits.minimum;
                            const max = channel.amount_limits.maximum;
                            const inc = channel.amount_limits.minimum_increment;

                            // tampilkan info
                            $("#modalTransaction #amountInfo")
                            .html(`
                                <span class="badge bg-success">Mininal Withdraw: Rp ${min.toLocaleString()}</span>
                                <span class="badge bg-danger">Maximum Withdraw: Rp ${max.toLocaleString()}</span>
                                <span class="badge bg-primary">Minimum Increment: Rp ${inc.toLocaleString()}</span>
                            `)
                            .show();


                            // set batas di input amount
                            $("#modalTransaction #amount").attr({
                                "min": min,
                                "max": max,
                                "step": inc
                            });
                        } else {
                            $("#modalTransaction #amountInfo").hide();
                            $("#modalTransaction #amount").removeAttr("min max step");
                        }
                    } else {
                        console.warn("API payout channel kosong atau tidak sesuai format");
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Gagal ambil payout channel:", error);
                }
            });
        }
    });
        
    // Event ketika pilih account
    $('#accountSelect').on('select2:select', function (e) {
        let data = e.params.data.raw;
        console.log("Account ID:", data.subaccountid);
        console.log("Account Holder:", data.account_holder_name);
        console.log("Location:", data.locationid);
    });

    $('#payoutChannel').select2({
        placeholder: '-- Pilih Payout Channel --',
        allowClear: true,
        width: '100%',
        dropdownParent: $('#modalAccount'),
        minimumInputLength: 2,
        ajax: {
            url: baseUrl + "api/transactions/getPayoutChannel",
            dataType: 'json',
            delay: 250, 
            processResults: function (data) {
                return {
                    results: $.map(data, function (v) {
                        return {
                            id: v.channel_code, 
                            text: `[${v.channel_category}] ${v.channel_name}`, 
                            category: v.channel_category,
                            currency: v.currency
                        };
                    })
                };
            },
            cache: true
        }
    });

    $('#payoutChannel').on('select2:select', function (e) {
        let data = e.params.data;
        console.log("Kode:", data.id);
        console.log("Kategori:", data.category);
        console.log("Currency:", data.currency);
    });

    $(document).on('click', '.toggleactive', function() {
        let id = $(this).data('id');
        let confirmActive = confirm("Yakin ingin mengubah status keaktifan akun ini?");
        if (confirmActive) {
            $.ajax({
                url: baseUrl + "ControllerPaymentApps/toggleActive", 
                type: "POST",
                data: { id: id }, 
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        alert(response.message);
                        loadData(); 
                    } else {
                        alert("Gagal mengubah status!");
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan pada server.");
                }
            });
        }
    });
    

    $(document).on("click", ".btn-edit", function () {
        const id = $(this).data("id");

        $.ajax({
            url: baseUrl + "ControllerPaymentApps/getAccountById/" + id,
            type: "GET",
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    let data = res.data;

                    // isi form berdasarkan data
                    $("#formEditAccount #id").val(data.id);
                    $("#formEditAccount #edit_account_holder_name").val(data.account_holder_name);
                    $("#formEditAccount #edit_account_number").val(data.account_number);
                    $("#formEditAccount #channel_code").val(data.channel_code);

                    // tampilkan modal
                    $("#modalEditAccount").modal("show");
                } else {
                    Swal.fire("Error", res.message, "error");
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire("Error", "Server error", "error");
            }
        });
    });



    // submit form edit
    $("#formEditAccount").on("submit", function (e) {
        e.preventDefault();

        $.ajax({
            url: baseUrl + "api/transactions/updateAccount",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    Swal.fire("Success", res.message, "success");
                    $("#modalEditAccount").modal("hide");
                    table.ajax.reload();
                } else {
                    Swal.fire("Error", res.message, "error");
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire("Error", "Server error", "error");
            }
        });
    });

    const columnsTransaction = [
        { data: "id" },
        { data: "refference_id" },
        { data: "customername" },
        { data: "withdraw_amount",render: $.fn.dataTable.render.number(',', '.', 2, 'Rp ') },
        { data: "channel_code" },
        { data: "account_number" },
        { data: "account_holder_name" },
        { data: "description" },
        { data: "withdraw_status",  },
        { data: "request_date"},
        { data: "updatedat" },
        {
            data: null,
                render: function (data, type, row) {
                    let actionBtn = '';
                    let cancelBtn = '';

                    if (row.withdraw_status == "PENDING") {
                        actionBtn = `<button class="btn btn-sm btn-success approveBtn" data-id="${row.id}">Approve</button>`;
                        cancelBtn = `<button class="btn btn-sm btn-danger cancelBtn" data-id="${row.id}">Cancel</button>`;
                    } else if (row.withdraw_status == "ACCEPTED") {
                        actionBtn = `<button class="btn btn-sm btn-danger cancelBtn" data-id="${row.id}">Cancel</button>`;
                    } else if (row.withdraw_status == "SUCCEEDED") {
                        actionBtn = `<button class="btn btn-sm btn-success" data-id="${row.id}" disabled>SUCCESS</button>`;
                    }
                    return `
                        ${actionBtn}${cancelBtn}
                    `;
            }
        }
    ];

    const columnsHistory = [
        { data: "id" },
        { data: "refference_id" },
        { data: "customername" },
        { data: "withdraw_amount",render: $.fn.dataTable.render.number(',', '.', 2, 'Rp ') },
        { data: "channel_code" },
        { data: "account_number" },
        { data: "account_holder_name" },
        { data: "description" },
        { data: "withdraw_status",  },
        { data: "request_date"},
        { data: "updatedat" },
        {
            data: null,
                render: function (data, type, row) {
                    let actionBtn = '';

                    if (row.withdraw_status == "PENDING") {
                        actionBtn = `<button class="btn btn-sm btn-success approveBtn" data-id="${row.id}">Approve</button>`;
                    } else if (row.withdraw_status == "ACCEPTED") {
                        actionBtn = `<button class="btn btn-sm btn-danger cancelBtn" data-id="${row.id}">Cancel</button>`;
                    } else if (row.withdraw_status == "SUCCEEDED") {
                        actionBtn = `<button class="btn btn-sm btn-success" data-id="${row.id}" disabled>SUCCESS</button>`;
                    } else if (row.withdraw_status == "CANCELED") {
                        actionBtn = `<button class="btn btn-sm btn-danger" data-id="${row.id}" disabled>CANCELED</button>`;
                    }
                    return `
                        ${actionBtn}
                    `;
            }
        }
    ];

    var tableTransaction = $('#tableTransaction').DataTable({
        columns: columnsTransaction,
        columnDefs: [
            { targets: 0, render: (d,t,r,m)=> m.row+1, className:"text-center" },
            { targets: "_all", className:"text-center" }
        ],
        order: [[1, "desc"]]
    });

    var tableHistory = $('#tableHistory').DataTable({
        columns: columnsHistory,
        columnDefs: [
            { targets: 0, render: (d,t,r,m)=> m.row+1, className:"text-center" },
            { targets: "_all", className:"text-center" }
        ],
        order: [[1, "desc"]]
    });

    function loadData(date = null) {
        $.ajax({
            url: "https://sys.eudoraclinic.com:84/app/ControllerPaymentApps/getPayoutCustomer",
            type: "GET",
            data: { date },
            dataType: "json",
            beforeSend: function() {
                // opsional: tampilkan loading
                $('#tableTransaction, #tableHistory').addClass('opacity-50');
            },
            success: function(res) {
                var data = res.data || res;

                // Pisahkan data berdasarkan status
                var pendingAccepted = data.filter(item => 
                    item.withdraw_status === "PENDING" || item.withdraw_status === "ACCEPTED"
                );
                var succeeded = data.filter(item => 
                    item.withdraw_status === "SUCCEEDED" || item.withdraw_status === "CANCELED"
                );

                // Isi tabel
                tableTransaction.clear().rows.add(pendingAccepted).draw();
                tableHistory.clear().rows.add(succeeded).draw();
            },
            complete: function() {
                $('#tableTransaction, #tableHistory').removeClass('opacity-50');
            },
            error: function(err) {
                console.error("ERROR loadData:", err);
                Swal.fire("Error", "Gagal memuat data transaksi!", "error");
            }
        });
    }

    loadData();

     $("#filterDate").on("change", function() {
        const date = $("#filterDate").val();
        loadData(date);
    });


    $(document).on('click', '.approveBtn', function() {
        let id = $(this).data('id');
        let confirmActive = confirm("Yakin ingin approve payout customer ini?");
        if (confirmActive) {
            $.ajax({
                url: baseUrl + "api/transactions/approvePayoutCustomer/"+id, 
                type: "POST",
                data: { id: id }, 
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        alert(response.message);
                        loadData(); 
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan pada server.");
                }
            });
        }
    });


    $.ajax({
        url: baseUrl + "api/transactions/getBalanceXenditMain",
        method: "GET",
        dataType: "json",
        success: function (res) {
            const balance = Number(res.balance) || 0;
            let balanceFormatted = new Intl.NumberFormat('id-ID', { 
                    style: 'currency', 
                    currency: 'IDR' 
                }).format(res.balance);
            
            $("#balance").text(balanceFormatted);
            $("#balance2").text(balanceFormatted);
        },
        error: function () {
            console.error("Gagal mengambil saldo dari API Xendit.");
        }
    });

    $(document).on('click', '.cancelBtn', function() {
        let id = $(this).data('id');
        let confirmActive = confirm("Yakin ingin cancel payout request customer ini?");
        if (confirmActive) {
            $.ajax({
                url: baseUrl + "api/transactions/cancelPayoutCustomer/"+id, 
                type: "POST",
                data: { id: id }, 
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        alert(response.message);
                        loadData(); 
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert("Terjadi kesalahan pada server.");
                }
            });
        }
    });
    
});
</script>

</html>