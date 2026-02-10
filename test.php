<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fan Club Data</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.jsdelivr.net/npm/datatables@1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">

    <!-- jQuery (required for DataTables) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.jsdelivr.net/npm/datatables@1.11.5/js/jquery.dataTables.min.js"></script>
</head>
<body>

    <div class="container mt-4">
        <h1>Fan Club Data</h1>

        <!-- DataTable -->
        <table id="fanClubTable" class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Number</th>
                    <th>IMEI No</th>
                    <th>Address</th>
                    <th>Customer Image</th>
                    <th>Invoice Image</th>
                    <th>Model Purchase</th>
                    <th>Gift Detail</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data will be populated here by JavaScript -->
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            const table = $('#fanClubTable').DataTable();

            // Fetch data from the PHP API
            $.get('https://3sprotect.com/admin/API/test_retrive.php', function(data) {
                const records = JSON.parse(data);

                // Add records to the DataTable
                records.forEach(record => 
                {
                    table.row.add([
                        record.name,
                        record.number,
                        record.imei_no,
                        record.address,
                        `<img src="${record.customer_image}" alt="Customer Image" width="50">`,
                        `<img src="${record.invoice_image}" alt="Invoice Image" width="50">`,
                        record.model_purchase,
                        record.gift_detail,
                        record.time
                    ]).draw();
                });
            });
        });
    </script>
    
</body>
</html>