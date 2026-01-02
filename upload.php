<?php
header('Content-Type: application/json');

// Folder penyimpanan
$target_dir = "uploads/";

// Pastikan folder ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['claraFile'])) {
        $file = $_FILES['claraFile'];

        // Cek error upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['status' => false, 'error' => 'Upload error code: ' . $file['error']]);
            exit;
        }

        // Generate nama file unik biar gak ketimpa
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $cleanName = preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($file['name'], PATHINFO_FILENAME));
        $finalName = $cleanName . '-' . time() . '.' . $ext;

        $destination = $target_dir . $finalName;

        // Pindahkan file
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            // Buat URL Download
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
            $host = $_SERVER['HTTP_HOST'];
            // Jika aplikasi ada di folder root domain
            $url = "$protocol://$host/uploads/$finalName";

            echo json_encode([
                'status' => true,
                'message' => 'Berhasil tersimpan! 🌸',
                'file_name' => $file['name'],
                'url' => $url
            ]);
        } else {
            echo json_encode(['status' => false, 'error' => 'Gagal memindahkan file ke folder uploads/']);
        }
    } else {
        echo json_encode(['status' => false, 'error' => 'Tidak ada file yang dikirim']);
    }
} else {
    echo json_encode(['status' => false, 'error' => 'Metode salah']);
}
?>
