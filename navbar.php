<!DOCTYPE html>
<html>
<head>
    <title>Smart Traffic</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f4f4f4;
        }

        .navbar{
            background:#007bff;
            padding:15px;
        }

        .navbar a{
            color:white;
            text-decoration:none;
            margin-right:20px;
            font-weight:bold;
        }

        .container{
            width:90%;
            margin:auto;
            margin-top:20px;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background:#007bff;
            color:white;
        }

        th, td{
            padding:12px;
            text-align:center;
        }

        .btn{
            padding:8px 12px;
            text-decoration:none;
            border-radius:5px;
            color:white;
        }

        .btn-edit{
            background:orange;
        }

        .btn-hapus{
            background:red;
        }

        .btn-tambah{
            background:green;
        }

        input, select{
            width:100%;
            padding:10px;
            margin-top:10px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            margin-top:15px;
            padding:10px 15px;
            border:none;
            background:#007bff;
            color:white;
            border-radius:5px;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="navbar">

    <a href="dashboard.php">Dashboard</a>

    <a href="monitoring.php">Monitoring</a>

    <a href="tambah_monitoring.php">Tambah Data</a>

    <a href="logout.php">Logout</a>

</div>

<div class="container">