<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi RFID</title>
    <style>
        body {
            background-color: #600000;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #400000;
            padding: 10px 20px;
        }
        .rfid-input input {
            font-size: 20px;
            padding: 8px;
            border-radius: 5px;
            border: none;
        }
        .clock {
            font-family: monospace;
            background-color: white;
            color: black;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 18px;
        }
        .dashboard-btn {
            background-color: #002e9c;
            padding: 10px 15px;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.2s;
        }
        .dashboard-btn:hover {
            background-color: #0040cc;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            height: calc(100vh - 80px);
        }
        .photo {
            background-color: #a00;
            width: 250px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 40px;
        }
        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 300px;
        }
        .info input {
            font-size: 18px;
            padding: 10px;
            color: black;
            background-color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="rfid-input">
            <input type="text" id="rfid" placeholder="Scan RFID..." autofocus>
        </div>
        <div class="clock" id="clock">00:00:00</div>
        <a href="{{ url('/dashboard') }}" class="dashboard-btn">Dashboard</a>
    </div>

    <div class="container">
        <div class="photo">
            <img id="foto" src="https://via.placeholder.com/250x300?text=Foto" alt="Foto Siswa">
        </div>
        <div class="info">
            <input type="text" id="nama" placeholder="NAMA" disabled>
            <input type="text" id="kelas" placeholder="KELAS" disabled>
            <input type="text" id="sangga" placeholder="NOMOR SANGGA" disabled>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            const h = String(now.getHours()).padStart(2, '0');
            const m = String(now.getMinutes()).padStart(2, '0');
            const s = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('clock').textContent = `${h}:${m}:${s}`;
        }
        setInterval(updateClock, 1000);
        updateClock();

        document.getElementById('rfid').addEventListener('input', function () {
            const id = this.value.trim();

            if (id.length >= 6) {
                fetch(`/api/siswa/${id}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data && !data.error) {
                            document.getElementById('nama').value = data.nama;
                            document.getElementById('kelas').value = data.kelas;
                            document.getElementById('sangga').value = data.nomor_sangga;
                            document.getElementById('foto').src = data.foto || "https://via.placeholder.com/250x300?text=Foto";

                            // Simpan absensi otomatis (opsional)
                            fetch('/absensi', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    rfid_id: id,
                                    nama: data.nama,
                                    kelas: data.kelas,
                                    nomor_sangga: data.nomor_sangga
                                })
                            });
                        } else {
                            document.getElementById('nama').value = "TIDAK DIKENAL";
                            document.getElementById('kelas').value = "-";
                            document.getElementById('sangga').value = "-";
                            document.getElementById('foto').src = "https://via.placeholder.com/250x300?text=Tidak+Dikenal";
                        }
                    });

                setTimeout(() => {
                    this.value = '';
                    this.focus();
                }, 1500);
            }
        });
    </script>

</body>
</html>
