<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pegawai</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to right, #f9f7f1, #c7e7f9);
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 60px auto;
            display: flex;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            overflow: hidden;
        }

        .left {
            background-color: #34495e;
            color: #f0f3f5;
            padding: 40px;
            width: 40%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 5px solid #27ae60;
        }

        .left h2 {
            font-size: 32px;
            margin-bottom: 10px;
            color: #f39c12;
            text-shadow: 1px 1px 2px #00000066;
        }

        .left p {
            font-size: 16px;
            font-weight: 600;
            color: #ecf0f1;
            letter-spacing: 1px;
        }

        .right {
            padding: 40px;
            width: 60%;
        }

        .info-row {
            margin-bottom: 20px;
        }

        .label {
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .label span.emoji {
            font-size: 20px;
        }

        /* Warna label berbeda-beda */
        .label.nama { color: #e74c3c; }          /* merah */
        .label.usia { color: #2980b9; }          /* biru */
        .label.jabatan { color: #8e44ad; }       /* ungu */
        .label.keahlian { color: #d35400; }      /* oranye */
        .label.tanggal { color: #16a085; }       /* hijau */
        .label.lama { color: #c0392b; }          /* merah gelap */
        .label.gaji { color: #27ae60; }           /* hijau cerah */
        .label.status { color: #f39c12; }        /* kuning */
        .label.cita { color: #2c3e50; }           /* navy */

        .value {
            font-size: 16px;
            color: #444;
            padding-left: 28px;
        }

        ul.skills {
            list-style-type: circle;
            padding-left: 30px;
            margin: 0;
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            letter-spacing: 0.05em;
            box-shadow: 0 2px 5px rgb(0 0 0 / 0.15);
        }

        .badge.senior {
            background-color: #27ae60;
        }

        .badge.junior {
            background-color: #f39c12;
            color: #000;
        }

        /* Hover effect di list skills */
        ul.skills li:hover {
            color: #e67e22;
            cursor: default;
            font-weight: 600;
            transition: 0.3s ease;
        }

        /* Footer kecil */
        .footer {
            margin-top: 40px;
            font-size: 14px;
            text-align: center;
            color: #888;
            font-style: italic;
            user-select: none;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="left">
            <h2>{{ $employee_name }} 🎉</h2>
            <p>{{ $position }}</p>
        </div>

        <div class="right">
            <div class="info-row">
                <div class="label nama"><span class="emoji">👤</span> Nama</div>
                <div class="value">{{ $employee_name }}</div>
            </div>

            <div class="info-row">
                <div class="label usia"><span class="emoji">🎂</span> Usia</div>
                <div class="value">{{ $age }} tahun</div>
            </div>

            <div class="info-row">
                <div class="label jabatan"><span class="emoji">💼</span> Jabatan</div>
                <div class="value">{{ $position }}</div>
            </div>

            <div class="info-row">
                <div class="label keahlian"><span class="emoji">🛠️</span> Keahlian</div>
                <div class="value">
                    <ul class="skills">
                        @foreach($skills as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="info-row">
                <div class="label tanggal"><span class="emoji">📅</span> Tanggal Mulai Bekerja</div>
                <div class="value">{{ $join_date }}</div>
            </div>

            <div class="info-row">
                <div class="label lama"><span class="emoji">⏳</span> Lama Bekerja</div>
                <div class="value">{{ intval($working_duration) }} hari</div>
            </div>

            <div class="info-row">
                <div class="label gaji"><span class="emoji">💰</span> Gaji Bulanan</div>
                <div class="value">Rp {{ number_format($salary, 0, ',', '.') }}</div>
            </div>

            <div class="info-row">
                <div class="label status"><span class="emoji">📢</span> Status</div>
                <div class="value">
                    <span class="badge {{ $working_duration < 730 ? 'junior' : 'senior' }}">
                        {{ $work_message }}
                    </span>
                </div>
            </div>

            <div class="info-row">
                <div class="label cita"><span class="emoji">🚀</span> Cita-cita Karir</div>
                <div class="value">{{ $career_goal }}</div>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Profil Pegawai - Laravel Framework Tugas
    </div>

</body>
</html>
