<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>

        body{
            background:#eef2f7;
            font-family:'Segoe UI',sans-serif;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 6px 20px rgba(0,0,0,0.08);
        }

        .page-header{
            background:linear-gradient(135deg,#0d6efd,#4f8cff);
            padding:25px;
            border-radius:20px;
            color:white;
            margin-bottom:25px;
        }

        .page-header h2{
            font-weight:700;
        }

        .btn-add{
            border-radius:12px;
            padding:10px 20px;
            font-weight:600;
        }

        .table thead{
            background:#0d6efd;
            color:white;
        }

        .table tbody tr{
            transition:0.3s;
        }

        .table tbody tr:hover{
            background:#f8f9ff;
        }

        .employee-img{
            width:50px;
            height:50px;
            border-radius:50%;
            object-fit:cover;
            border:2px solid #0d6efd;
        }

        .modal-content{
            border:none;
            border-radius:20px;
        }

        .modal-header{
            background:linear-gradient(135deg,#0d6efd,#4f8cff);
        }

        .form-control,
        .form-select{
            border-radius:12px;
            padding:12px;
        }

        .action-btn{
            border-radius:8px;
        }

        @media(max-width:768px){

            .page-header{
                text-align:center;
            }

            .btn-add{
                width:100%;
                margin-top:15px;
            }

        }

    </style>
</head>
<body>

<div class="container py-5">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap">

        <div>
            <h2>
                <i class="bi bi-people-fill"></i>
                Employee Management
            </h2>

            <small>
                Manage all employee records easily
            </small>
        </div>

        <button class="btn btn-light text-primary btn-add"
                onclick="addEmployee()"
                data-bs-toggle="modal"
                data-bs-target="#employeeModal">

            <i class="bi bi-plus-circle-fill"></i>
            Add Employee

        </button>

    </div>

    <!-- SUCCESS -->
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="row">

        <!-- CHART -->
        <div class="col-md-4 mb-4">

            <div class="card">

                <div class="card-header bg-white border-0 pt-4">

                    <h4 class="fw-bold text-center">
                        Department Overview
                    </h4>

                </div>

                <div class="card-body">

                    <canvas id="barChart"
                            height="220"></canvas>

                </div>

            </div>

        </div>

         <div class="col-md-4 mb-4">

            <div class="card">

                <div class="card-header bg-white border-0 pt-4">

                    <h4 class="fw-bold text-center">
                        Salary Pie Chart
                    </h4>

                </div>

                <div class="card-body">

                       <canvas id="salaryChart"
                            height="120"></canvas>

                </div>

            </div>

        </div>


        <!-- TABLE -->
        <div class="col-md-12">

            <div class="card p-4">

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                        <tr>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Salary</th>
                            <th>Photo</th>
                            <th>Action</th>

                        </tr>
                        </thead>

                        <tbody>

                        @foreach($employees as $key => $employee)

                            <tr>

                                <td>{{ $key+1 }}</td>

                                <td>{{ $employee->name }}</td>

                                <td>{{ $employee->email }}</td>

                                <td>

                                    <span class="badge bg-primary">
                                        {{ $employee->department }}
                                    </span>

                                </td>

                                <td>
                                    ₹ {{ $employee->salary }}
                                </td>

                               <td>

                            <button class="btn btn-success btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#salaryModal"

                                    onclick="paySalary(
                                        '{{ $employee->id }}',
                                        '{{ $employee->name }}',
                                        '{{ $employee->salary }}'
                                    )">

                                <i class="bi bi-cash"></i> Pay Salary

                            </button>

                             </td>

                                <td>

                                    @if($employee->image)

                                        <img src="{{ asset('employees/'.$employee->image) }}"
                                             class="employee-img">

                                    @endif

                                </td>

                                <td>

                                    <!-- EDIT -->

                                    <button class="btn btn-warning btn-sm action-btn"

                                            data-bs-toggle="modal"
                                            data-bs-target="#employeeModal"

                                            onclick="editEmployee(
                                                '{{ $employee->id }}',
                                                '{{ $employee->name }}',
                                                '{{ $employee->email }}',
                                                '{{ $employee->phone }}',
                                                '{{ $employee->department }}',
                                                '{{ $employee->salary }}',
                                                '{{ $employee->address }}'
                                            )">

                                        <i class="bi bi-pencil-square"></i>

                                    </button>

                                    <!-- DELETE -->

                                    <form action="{{ route('emp.destroy',$employee->id) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm action-btn">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade"
     id="employeeModal"
     tabindex="-1">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header text-white">

                <h5 class="modal-title"
                    id="modalTitle">

                    Add Employee

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <!-- BODY -->
            <div class="modal-body p-4">

                <form action="{{ route('emp.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <input type="hidden"
                           name="employee_id"
                           id="employee_id">

                    <div class="row">

                        <!-- NAME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="name"
                                   id="name">

                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="email"
                                   id="email">

                        </div>

                        <!-- PHONE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Phone
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="phone"
                                   id="phone">

                        </div>

                        <!-- DEPARTMENT -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Department
                            </label>

                            <select class="form-select"
                                    name="department"
                                    id="department">

                                <option value="">Select</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="Accounts">Accounts</option>
                                <option value="Sales">Sales</option>

                            </select>

                        </div>

                        <!-- SALARY -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Salary
                            </label>

                            <input type="number"
                                   class="form-control"
                                   name="salary"
                                   id="salary">

                        </div>

                        <!-- IMAGE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Profile Image
                            </label>

                            <input type="file"
                                   class="form-control"
                                   name="image">

                        </div>

                        <!-- ADDRESS -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea class="form-control"
                                      rows="3"
                                      name="address"
                                      id="address"></textarea>

                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="text-end">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                            Close

                        </button>

                        <button type="submit"
                                class="btn btn-primary">

                            Save Employee

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script>

    // ADD
    function addEmployee()
    {

        document.getElementById('modalTitle')
        .innerHTML = "Add Employee";

        document.getElementById('employee_id').value = "";
        document.getElementById('name').value = "";
        document.getElementById('email').value = "";
        document.getElementById('phone').value = "";
        document.getElementById('department').value = "";
        document.getElementById('salary').value = "";
        document.getElementById('address').value = "";

    }

    // EDIT
    function editEmployee(
        id,
        name,
        email,
        phone,
        department,
        salary,
        address
    )
    {

        document.getElementById('modalTitle')
        .innerHTML = "Edit Employee";

        document.getElementById('employee_id').value = id;
        document.getElementById('name').value = name;
        document.getElementById('email').value = email;
        document.getElementById('phone').value = phone;
        document.getElementById('department').value = department;
        document.getElementById('salary').value = salary;
        document.getElementById('address').value = address;

    }

</script>

<!-- CHART -->
<script>

    const departmentData = @json($departments);

    const labels = departmentData.map(item => item.department);

    const totals = departmentData.map(item => item.total);

    const ctx = document.getElementById('barChart');

    new Chart(ctx, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Employees',

                data: totals,

                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ],

                borderRadius:10,
                borderWidth:1

            }]

        },

        options: {

            responsive:true,

            scales: {

                y: {
                    beginAtZero:true
                }

            }

        }

    });

</script>

<!-- BAR CHART -->
<script>

    // Department Bar Chart

    const departmentData = @json($departments);

    const departmentLabels = departmentData.map(
        item => item.department
    );

    const departmentTotals = departmentData.map(
        item => item.total
    );

    const departmentCtx =
        document.getElementById('barChart');

    new Chart(departmentCtx, {

        type: 'bar',

        data: {

            labels: departmentLabels,

            datasets: [{

                label: 'Employees',

                data: departmentTotals,

                backgroundColor: [

                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545'

                ],

                borderRadius:10,
                borderWidth:1

            }]

        },

        options: {

            responsive:true,

            scales: {

                y: {
                    beginAtZero:true
                }

            }

        }

    });

</script>



<!-- SALARY PIE CHART -->
<script>

    // Salary Pie Chart

    const salaryChartData = @json($salaryData);

    const salaryLabels = salaryChartData.map(
        item => item.department
    );

    const salaryTotals = salaryChartData.map(
        item => item.total_salary
    );

    const salaryCtx =
        document.getElementById('salaryChart');

    new Chart(salaryCtx, {

        type: 'pie',

        data: {

            labels: salaryLabels,

            datasets: [{

                label: 'Department Salary',

                data: salaryTotals,

                backgroundColor: [

                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1',
                    '#fd7e14'

                ],

                hoverOffset:15,
                borderWidth:2

            }]

        },

        options: {

            responsive:true,

            plugins: {

                legend: {

                    position:'bottom'

                }

            }

        }

    });

</script>

<script>

function paySalary(id, name, salary)
{

    $.ajax({

        url: "{{ route('salary.order') }}",

        type: "POST",

        data: {

            _token: "{{ csrf_token() }}",

            employee_id: id,

            amount: salary
        },

        success: function(response)
        {

            var options = {

                "key": response.key,

                "amount": response.amount,

                "currency": "INR",

                "name": "Employee Salary",

                "description": "Salary Payment",

                "order_id": response.order_id,

                "handler": function (paymentResponse)
                {

                    $.ajax({

                        url: "{{ route('salary.success') }}",

                        type: "POST",

                        data: {

                            _token: "{{ csrf_token() }}",

                            employee_id: id,

                            amount: salary,

                            razorpay_payment_id:
                            paymentResponse.razorpay_payment_id,

                            razorpay_order_id:
                            paymentResponse.razorpay_order_id,

                            razorpay_signature:
                            paymentResponse.razorpay_signature
                        },

                        success: function(res)
                        {
                            alert(res.message);
                            location.reload();
                        }
                    });
                },

                "theme": {
                    "color": "#198754"
                }
            };

            var rzp = new Razorpay(options);

            rzp.open();
        }
    });
}

</script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>