<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yahia DevOps Dashboard</title>
    <style>
        body{
            margin:0;
            font-family:Arial;
            background:#0f172a;
            color:white;
        }

        .container{
            width:90%;
            margin:auto;
            padding:40px;
        }

        h1{
            text-align:center;
            color:#38bdf8;
            font-size:48px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:20px;
            margin-top:40px;
        }

        .card{
            background:#1e293b;
            padding:25px;
            border-radius:20px;
            box-shadow:0 0 20px rgba(0,0,0,0.3);
        }

        .status-online{
            color:#22c55e;
            font-weight:bold;
            font-size:24px;
        }

        .status-offline{
            color:#ef4444;
            font-weight:bold;
            font-size:24px;
        }

        .label{
            color:#94a3b8;
            margin-bottom:10px;
        }

        .value{
            font-size:22px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Yahia Enterprise DevOps Dashboard 🚀</h1>

    <div class="grid">

        <div class="card">
            <div class="label">Database Status</div>
            <div class="{{ $dbStatus == 'ONLINE' ? 'status-online' : 'status-offline' }}">
                {{ $dbStatus }}
            </div>
        </div>

        <div class="card">
            <div class="label">Redis Status</div>
            <div class="{{ $redisStatus == 'ONLINE' ? 'status-online' : 'status-offline' }}">
                {{ $redisStatus }}
            </div>
        </div>

        <div class="card">
            <div class="label">PHP Version</div>
            <div class="value">{{ $phpVersion }}</div>
        </div>

        <div class="card">
            <div class="label">Container Hostname</div>
            <div class="value">{{ $hostname }}</div>
        </div>

        <div class="card">
            <div class="label">Server Time</div>
            <div class="value">{{ $serverTime }}</div>
        </div>

        <div class="card">
            <div class="label">Memory Usage</div>
            <div class="value">{{ $memoryUsage }}</div>
        </div>

    </div>
</div>

</body>
</html>