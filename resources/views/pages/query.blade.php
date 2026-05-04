{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
<div class="container">
    <h2>Export Data Orders</h2>
    <form id="queryForm">
        <div class="row">
            <div class="col-md-4">
                <label for="start_date">Tanggal Mulai:</label>
                <input type="date" id="start_date" name="start_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="end_date">Tanggal Selesai:</label>
                <input type="date" id="end_date" name="end_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label for="type">Tipe Transportasi:</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="1">Udara</option>
                    <option value="2">Laut</option>
                </select>
            </div>
        </div>
        <br>
        <button type="button" class="btn btn-primary" onclick="fetchData()">Tampilkan Data</button>
        <button type="button" class="btn btn-success" onclick="exportCsv()">Export CSV</button>
    </form>

    <hr>
    <h3>Hasil</h3>
    <div id="queryResult" class="table-responsive"></div>
</div>

<script>
function fetchData() {
    let formData = new FormData(document.getElementById('queryForm'));

    fetch("{{ route('cust-query.fetch') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        let resultDiv = document.getElementById('queryResult');
        resultDiv.innerHTML = "";

        if (data.error) {
            resultDiv.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
            return;
        }

        if (data.data.length > 0) {
            let table = "<table class='table table-bordered'><thead><tr>";
            let columns = Object.keys(data.data[0]);
            columns.forEach(col => table += `<th>${col}</th>`);
            table += "</tr></thead><tbody>";

            data.data.forEach(row => {
                table += "<tr>";
                columns.forEach(col => table += `<td>${row[col]}</td>`);
                table += "</tr>";
            });

            table += "</tbody></table>";
            resultDiv.innerHTML = table;
        } else {
            resultDiv.innerHTML = "<div class='alert alert-warning'>Tidak ada data.</div>";
        }
    });
}

function exportCsv() {
    let form = document.getElementById('queryForm');
    let formData = new FormData(form);

    // Tambahkan CSRF token ke dalam FormData
    formData.append('_token', "{{ csrf_token() }}");

    fetch("{{ route('cust-query.export') }}", {
        method: "POST",
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => {
                throw new Error(data.error || "Export failed");
            });
        }
        return response.blob();
    })
    .then(blob => {
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = "export_orders.csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
    })
    .catch(error => alert("Error: " + error.message));
}
</script>
@endsection