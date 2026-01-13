<div class="container">
    <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah User
    </button>

    <div class="row">
        <div class="table-responsive" id="user_data">
        </div>

        <!-- Awal Modal Tambah -->
        <div class="modal fade" id="modalTambah" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah User</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Tuliskan Username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Tuliskan Password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto</label>
                                <input type="file" class="form-control" name="foto">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Tambah -->
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        load_data();

        function load_data(hlm) {
            $.ajax({
                url: "user_data.php",
                method: "POST",
                data: {
                    hlm: hlm
                },
                success: function(data) {
                    $('#user_data').html(data);
                }
            })
        }

        $(document).on('click', '.halaman', function() {
            var hlm = $(this).attr("id");
            load_data(hlm);
        });
    });
</script>

<?php
include "koneksi.php";
include "upload_foto.php";

// JIKA TOMBOL SIMPAN DIKLIK
// JIKA TOMBOL SIMPAN DIKLIK
if (isset($_POST['simpan'])) {
    $username = $_POST['username'] ?? '';
    $password = md5($_POST['password'] ?? '');
    $foto = '';
    $nama_foto = $_FILES['foto']['name'] ?? '';

    // Validasi input
    if (empty($username)) {
        echo "<script>
            alert('Username tidak boleh kosong');
            document.location='admin.php?page=user';
        </script>";
        die;
    }

    // Jika ada file yang diupload (baik insert baru atau update)
    if ($nama_foto != '') {
        // Cek fungsi upload_foto yg ada di upload_foto.php 
        // pastikan input namenya match, disini $_FILES["foto"]
        $cek_upload = upload_foto($_FILES["foto"]);
        if ($cek_upload['status']) {
            $foto = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=user';
            </script>";
            die;
        }
    }

    if (isset($_POST['id'])) {
        // --- UPDATE DATA USER ---
        $id = $_POST['id'];
        
        // Cek apakah password diisi atau tidak (jika input password kosong, berarti tdk diganti)
        // Note: $_POST['password'] akan encrypted md5('') if empty input? 
        // Wait, input type password value is empty string. 
        // md5('') is "d41d8cd98f00b204e9800998ecf8427e". 
        // We should check the RAW password input before md5 if we want to know if it's empty.
        // Let's re-read the logic.
        
        // CORRECT LOGIC:
        $raw_password = $_POST['password'] ?? '';
        
        if (empty($raw_password)) {
            // Pasword tidak diganti
            if ($nama_foto == '') {
                // Foto juga tidak diganti
                $foto_lama = $_POST['foto_lama'] ?? '';
                $stmt = $conn->prepare("UPDATE user SET username=? WHERE id=?");
                $stmt->bind_param("si", $username, $id);
                // Note: If foto is not changed, we don't update it. 
                // But previous code updated it with $foto_lama. 
                // Let's stick to updating username only if others are empty for cleaner logic, 
                // OR update foto if we have it.
                // Reverting to previous logic structure but safer:
                
                if (!empty($foto_lama)) {
                    // update with same foto? Not needed usually, but let's be safe.
                }
            } else {
                // Foto baru, password lama
                // Hapus foto lama
                $foto_lama = $_POST['foto_lama'] ?? '';
                if(!empty($foto_lama) && file_exists('img/'.$foto_lama)){
                    unlink("img/" . $foto_lama);
                }
                $stmt = $conn->prepare("UPDATE user SET username=?, foto=? WHERE id=?");
                $stmt->bind_param("ssi", $username, $foto, $id);
            }
        } else {
            // Password baru
            $password_hashed = md5($raw_password);
             if ($nama_foto == '') {
                // Password baru, foto lama
                $stmt = $conn->prepare("UPDATE user SET username=?, password=? WHERE id=?");
                $stmt->bind_param("ssi", $username, $password_hashed, $id);
            } else {
                // Password baru, foto baru
                 $foto_lama = $_POST['foto_lama'] ?? '';
                 if(!empty($foto_lama) && file_exists('img/'.$foto_lama)){
                    unlink("img/" . $foto_lama);
                }
                $stmt = $conn->prepare("UPDATE user SET username=?, password=?, foto=? WHERE id=?");
                $stmt->bind_param("sssi", $username, $password_hashed, $foto, $id);
            }
        }
        
        $simpan = $stmt->execute();
    } else {
        // --- INSERT DATA BARU ---
        // Password wajib untuk user baru
        $raw_password = $_POST['password'] ?? '';
        if (empty($raw_password)) {
             echo "<script>
                alert('Password wajib diisi untuk user baru');
                document.location='admin.php?page=user';
            </script>";
            die;
        }
        $password_hashed = md5($raw_password);
        
        $stmt = $conn->prepare("INSERT INTO user (username, password, foto) VALUES (?,?,?)");
        $stmt->bind_param("sss", $username, $password_hashed, $foto);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=user';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=user';
        </script>";
    }

    $stmt->close();
}

// JIKA TOMBOL HAPUS DIKLIK
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $foto = $_POST['foto'];

    if ($foto != '' && file_exists("img/" . $foto)) {
        unlink("img/" . $foto);
    }

    $stmt = $conn->prepare("DELETE FROM user WHERE id =?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=user';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=user';
        </script>";
    }

    $stmt->close();
}

$conn->close();
?>