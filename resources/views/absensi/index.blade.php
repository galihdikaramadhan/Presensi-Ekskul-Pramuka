<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Presensi Siswa</title>
    <style>
        body {
            background-color: #600000;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            height: 100vh;
            padding: 20px;
            gap: 30px;
        }

        .photo-box {
            background-color: #aa0c0c;
            height: 350px;
            width: 250px;
            border-radius: 20px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-box img {
            max-height: 100%;
            max-width: 100%;
            object-fit: cover;
        }

        .rfid-input {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .rfid-input input {
            padding: 10px;
            font-size: 20px;
            border: none;
            border-radius: 8px;
            width: 250px;
            background-color: #0033cc;
            color: white;
            text-align: center;
        }

        .info-box {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .info {
            background-color: white;
            color: #333;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 18px;
        }

        .clock {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: white;
            color: black;
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: bold;
        }

        .time-log {
            margin-top: 10px;
            font-size: 14px;
            font-weight: normal;
            color: #bbb;
        }
    </style>
</head>
<body>
    <div class="clock" id="clock">00:00:00</div>

    <div class="container">
        <!-- Foto -->
        <div class="photo-box">
            <img id="foto" src="{{ asset('images/default.png') }}" alt="Foto Siswa">
        </div>

        <!-- Input RFID -->
        <div class="rfid-input">
            <input type="text" id="rfid" placeholder="Scan RFID..." autofocus autocomplete="off">
            <div class="time-log" id="waktu-presensi"></div>
        </div>

        <!-- Info Siswa -->
        <div class="info-box">
            <div class="info" id="nama">NAMA</div>
            <div class="info" id="kelas">KELAS</div>
            <div class="info" id="sangga">NOMOR SANGGA</div>
        </div>
    </div>

    <script>
        // Realtime clock
        function updateClock() {
            const now = new Date();
            document.getElementById("clock").innerText = now.toLocaleTimeString('id-ID');
        }
        setInterval(updateClock, 1000);
        updateClock();

        // RFID event handler
        document.getElementById("rfid").addEventListener("change", function () {
            const rfid = this.value;

            fetch(`/api/siswa/${rfid}`)
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        document.getElementById("nama").textContent = data.nama;
                        document.getElementById("kelas").textContent = data.kelas;
                        document.getElementById("sangga").textContent = data.nomor_sangga;
                        document.getElementById("foto").src = data.foto_url;
                        document.getElementById("waktu-presensi").textContent = "Presensi dicatat pada: " + new Date().toLocaleTimeString('id-ID');
                    } else {
                        alert("RFID tidak ditemukan!");
                    }
                    document.getElementById("rfid").value = "";
                    document.getElementById("rfid").focus();
                })
                .catch(error => {
                    console.error("Error:", error);
                    document.getElementById("rfid").value = "";
                });
        });
    </script>
</body>
</html>
