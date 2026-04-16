<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans;
            padding-top: -10px
        }

        .card {
            width: 100%;
            border: 2px solid #333;
            border-radius: 15px;
            padding: 0px 4px;

        }

        .title {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }

        .list {
            font-size: 7px;
        }

        .list p {
            margin: -1px 0;
        }

        .label {
            font-weight: bold;
            width: 70px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="title">Asset Details</div>

    <div class="list">
        <p><span class="label">ID :</span> {{ $asset->id }}</p>
        <p><span class="label">Student ID :</span> {{ $asset->a_id }}</p>
        <p><span class="label">Student Name :</span> {{ $asset->a_name }}</p>
        <p><span class="label">Student Email :</span> {{ $asset->email }}</p>
        <p><span class="label">Student Number:</span> {{ $asset->phone }}</p>
        <p><span class="label">Department :</span> {{ $asset->dep }}</p>
        <p><span class="label">Session :</span> {{ $asset->suplay }}</p>
    </div>
</div>

</body>
</html>
