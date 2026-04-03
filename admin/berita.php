<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$aksi = $_GET['aksi'] ?? 'list';
?>
<div class="card p-4 shadow mb-4">
    <?php
switch($aksi){
    case 'list':
        echo '<div class="d-flex justify-content-between mb-3 align-items-center">
                <h4 class="mb-0">Berita</h4>
                <a href="index.php?page=berita&aksi=entri" class="btn btn-success"><i class="fa fa-plus me-1"></i> Tambah Berita</a>
              </div>';
        echo '<div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-light">
                      <tr>
                        <th>No</th><th>User</th><th>Kategori</th><th>Judul</th><th>Isi</th><th>Gambar</th><th>Aksi</th>
                      </tr>
                    </thead><tbody>';
        $no=1;
        $res=$koneksi->query("SELECT b.*, u.username, k.nama_kategori 
                              FROM berita b 
                              JOIN user u ON b.id_user=u.id 
                              JOIN kategori k ON b.id_kategori=k.id 
                              ORDER BY id_berita ASC");
        while($d=$res->fetch_assoc()){
            $gambar_html = ($d['gambar'] && file_exists('foto_berita/'.$d['gambar'])) ? "<img src='foto_berita/{$d['gambar']}' class='img-thumbnail' style='max-height:50px'>" : '';
            echo "<tr>
                    <td>$no</td>
                    <td>{$d['username']}</td>
                    <td>{$d['nama_kategori']}</td>
                    <td>{$d['judul']}</td>
                    <td>{$d['isi_berita']}</td>
                    <td>$gambar_html</td>
                    <td>
                        <a href='index.php?page=berita&aksi=edit&id={$d['id_berita']}' class='btn btn-sm btn-warning me-1' title='Edit'><i class='fa fa-pencil'></i></a>
                        <a href='aksi_berita.php?page=berita&proses=hapus&id={$d['id_berita']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin hapus?\")' title='Hapus'><i class='fa fa-trash'></i></a>
                    </td>
                  </tr>";
            $no++;
        }
        echo '</tbody></table></div>';
        break;

    case 'entri':
    case 'edit':
        $edit = $aksi=='edit';
        $id = $_GET['id'] ?? '';
        $judul=$isi=$kategori_id=$gambar_preview='';
        if($edit){
            $row=$koneksi->query("SELECT * FROM berita WHERE id_berita='$id'")->fetch_assoc();
            $judul=$row['judul']; $isi=$row['isi_berita']; $kategori_id=$row['id_kategori']; $gambar_preview=$row['gambar'];
        }
        $url = $edit?'aksi_berita.php?page=berita&proses=update':'aksi_berita.php?page=berita&proses=input';
        ?>
    <h4><?= $edit ? 'Edit' : 'Tambah' ?> Berita</h4>
    <form method="POST" action="<?= $url ?>" enctype="multipart/form-data" class="row g-3 mt-3">
        <?= $edit ? "<input type='hidden' name='id' value='$id'>" : '' ?>
        <div class="col-md-6">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select form-select-lg" required>
                <?php
                $resKat = $koneksi->query('SELECT * FROM kategori ORDER BY id ASC');
                while ($kat = $resKat->fetch_assoc()) {
                    $sel = $kat['id'] == $kategori_id ? 'selected' : '';
                    echo "<option value='{$kat['id']}' $sel>{$kat['nama_kategori']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control form-control-lg" value="<?= $judul ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label">Isi Berita</label>
            <textarea name="berita" class="form-control form-control-lg" rows="5" required><?= $isi ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Gambar</label>
            <input type="file" name="file_image" class="form-control" onchange="previewImage(event)">
            <?php if($gambar_preview): ?>
            <img id="preview" src="foto_berita/<?= $gambar_preview ?>" class="img-fluid mt-2"
                style="max-height:100px">
            <?php else: ?>
            <img id="preview" class="img-fluid mt-2" style="max-height:100px; display:none">
            <?php endif; ?>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy me-1"></i> Simpan</button>
            <a href="index.php?page=berita" class="btn btn-secondary">Batal</a>
        </div>
    </form>
    <script>
        function previewImage(event) {
            const output = document.getElementById('preview');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.style.display = 'block';
        }
    </script>
    <?php
        break;
}
?>
</div>
