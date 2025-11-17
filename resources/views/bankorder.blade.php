<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <title>Document</title>
</head>

<body>
    <div class="col-11">
        <section class="invoice-view-wrapper">
            <div class="col-1"></div>
            <div class="col-10 mt-3">
                <div class="card ml-5">
                    <div class="card-content">
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-2">
                                <img src="img/alfaMohuha.png" alt="description of myimage" class="imgLogo">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-1">
                            </div>
                            <div class="col-lg-10 text-right">
                                <span class="font-weight-normal">Alfa Mohuha Limited</span><br>
                                <span class="font-weight-normal">54 Bridge Colony, Cantt</span><br>
                                <span class="font-weight-normal">Lahore, Pakistan</span><br>
                                <p class="font-weight-bold mt-3">{{$date}}</p>
                            </div>
                            <div class="col-lg-1">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-1">
                            </div>
                            <div class="col-lg-3">
                                <span class="font-weight-normal">{{$managerName}} - Branch Manager</span><br>
                                <span class="font-weight-normal">{{$bankAddress}}</span>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-2"></div>
                            <div class="col-10 font-weight-bold">
                                <p class="mt-3 ml-5">RE: {{$date}} Salary disbursement for Alfa Mohuha</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-1">
                            </div>
                            <div class="col-lg-3">
                                <span>Dear {{$managerName}},</span><br>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-1"></div>
                            <div class="col-11">
                                <label class="mt-2">Please disburse funds to staff listed in the table below on <label class="font-weight-bold mt-1">{{$date}}:</label></label>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-1">
                            </div>
                            <div class="col-lg-10">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="py-0 ">#</th>
                                            <th class="py-0 ">Name</th>
                                            <th class="py-0 ">Account Number</th>
                                            <th class="py-0 ">Salary</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employeeSalaries as $employeeSalary)
                                        <tr>
                                            <td class="py-0 "> {{ $loop->index+1}}</td>
                                            <td class="py-0 ">{{$employeeSalary->employee->name}}</td>
                                            <td class="py-0 ">{{ $employeeSalary->employee->account? $employeeSalary->employee->account->account_no: ""}}</td>
                                            <td class="py-0 ">{{ $employeeSalary->net_total }}</td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <th></th>
                                            <td></td>
                                            <td class="font-weight-bold text-right">Total </td>
                                            <td>{{ $employeeSalary->sum('net_total') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-lg-1">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-1"></div>
                            <div class="col-2">
                                <div>Your sincerely,</div>
                                <div class="mt-5">Mohsin Shah</div>
                                <div>CEO</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-1"></div>
        </section>
    </div>
</body>
<style>
    .manifest {
        background-color: white;
        width: 95%;
        margin-top: 13px;
        margin-left: 22px;
        border: solid #bab8b8 1px;
        margin-bottom: 38px;
    }
    .imgLogo {
        height: 60px;
        margin-top: 40px;
    }

    body {
        font-size: 16px;
        background-color: #f2f2f4;
        orientation: landscape;
        font-family: Rubik, Helvetica, Arial, serif;
    }

    thead tr th,
    tbody tr td {
        padding-bottom: 8px;
    }

    .istar {
        margin-left: 661px;
        font-size: 20px;
        margin-top: 25px;
        font-family: system-ui;
    }
</style>