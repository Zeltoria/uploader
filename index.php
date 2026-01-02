<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Clara Uploader ✨</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <div class="bg-decoration">
        <div class="cloud c1"></div>
        <div class="cloud c2"></div>
    </div>

    <div class="main-container">
        <div class="clara-card">
            <div class="header-section">
                <img src="https://zeltoria.github.io/m/command.png" class="profile-pic">
                <h1>Clara Uploader</h1>
                <p class="subtitle">Web Service And Tools APIs For Dev. ✨</p>
            </div>

            <div class="nav-tabs">
                <button onclick="switchTab('upload')" id="btn-upload" class="tab-btn active">
                    <i class="fas fa-cloud-upload-alt"></i> Upload
                </button>
                <button onclick="switchTab('api')" id="btn-api" class="tab-btn">
                    <i class="fas fa-book"></i> Docs API
                </button>
            </div>

            <div id="view-upload">
                <div class="upload-area" id="dropZone">
                    <input type="file" id="fileInput" hidden>
                    <div class="icon-circle"><i class="fas fa-image"></i></div>
                    <h3>Pilih File</h3>
                    <p style="font-size: 12px; color: #7aaac7;">Support: Gambar, Video, File (Max 100MB)</p>
                </div>

                <div id="loading" style="display:none;" class="loading-state">
                    <i class="fas fa-spinner fa-spin"></i> Lagi loading nih...
                </div>

                <div id="result" style="display:none;">
                    <div style="color: #41749e; font-weight:bold; margin-bottom:10px;">✨ Berhasil Disimpan!</div>
                    
                    <div class="url-group">
                        <input type="text" id="urlResult" readonly>
                        <button onclick="copyLink()" class="btn-copy"><i class="fas fa-copy"></i></button>
                    </div>

                    <div class="action-buttons">
                        <a id="openLink" href="#" target="_blank" class="btn-primary">
                            <i class="fas fa-external-link-alt"></i> Buka
                        </a>
                        <button onclick="reset()" class="btn-secondary">Upload Lagi</button>
                    </div>
                </div>
            </div>

            <div id="view-api" style="display: none;">
                <div class="api-docs">
                    <h3 style="margin-top:0; color:#41749e;">🔌 API Access</h3>
                    <p style="font-size:13px; margin-bottom:10px;">Endpoint untuk upload file otomatis.</p>
                    
                    <div class="endpoint">POST /upload.php</div>

                    <p style="font-size:12px; font-weight:bold; margin-top:15px;">Contoh Node.js (Axios)</p>
<pre><code>const axios = require('axios');
const FormData = require('form-data');
const fs = require('fs');

let form = new FormData();
form.append('claraFile', fs.createReadStream('./img.jpg'));

axios.post('https://' + window.location.hostname + '/upload.php', form, {
  headers: { ...form.getHeaders() }
}).then(r => console.log(r.data.url));</code></pre>
                </div>
            </div>
            
            <footer>Powered by Zetoria</footer>
        </div>
    </div>

    <script>
        // Logika Tab
        function switchTab(tab) {
            document.getElementById('view-upload').style.display = 'none';
            document.getElementById('view-api').style.display = 'none';
            document.getElementById('btn-upload').classList.remove('active');
            document.getElementById('btn-api').classList.remove('active');

            document.getElementById('view-' + tab).style.display = 'block';
            document.getElementById('btn-' + tab).classList.add('active');
        }

        // Logika Upload
        const fileInput = document.getElementById('fileInput');
        document.getElementById('dropZone').addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', function() {
            if(this.files[0]) {
                document.getElementById('dropZone').style.display = 'none';
                document.getElementById('loading').style.display = 'block';
                
                const formData = new FormData();
                formData.append('claraFile', this.files[0]);

                fetch('upload.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    document.getElementById('loading').style.display = 'none';
                    if(data.status) {
                        document.getElementById('result').style.display = 'block';
                        document.getElementById('urlResult').value = data.url;
                        document.getElementById('openLink').href = data.url;
                    } else { alert('Gagal: ' + data.error); reset(); }
                })
                .catch(() => { alert('Server Error / Koneksi Terputus'); reset(); });
            }
        });

        function copyLink() {
            const copyText = document.getElementById("urlResult");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");
            alert("Link tersalin! ✨");
        }

        function reset() {
            fileInput.value = '';
            document.getElementById('result').style.display = 'none';
            document.getElementById('dropZone').style.display = 'block';
        }
    </script>
</body>
</html>
