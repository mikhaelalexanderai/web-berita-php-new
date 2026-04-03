<?php
$aksi = $_GET['aksi'] ?? 'list';
?>
<div class="card p-4 shadow mb-4">
    <?php
switch ($aksi) {
    case 'list':
        echo '<div class="d-flex justify-content-between mb-3 align-items-center">
                <h4 class="mb-0">Kategori</h4>
                <a href="index.php?page=kategori&aksi=entri" class="btn btn-success"><i class="fa fa-plus me-1"></i> Tambah Kategori</a>
              </div>';
        echo '<div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead><tbody>';
        $no=1;
        $res=$koneksi->query('SELECT * FROM kategori');
        while($d=$res->fetch_assoc()){
            echo "<tr>
                    <td>$no</td>
                    <td>{$d['nama_kategori']}</td>
                    <td>{$d['keterangan']}</td>
                    <td>
                        <a href='index.php?page=kategori&aksi=edit&id={$d['id']}' class='btn btn-sm btn-warning me-1' title='Edit'><i class='fa fa-pencil'></i></a>
                        <a href='aksi_kategori.php?proses=hapus&id={$d['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin hapus?\")' title='Hapus'><i class='fa fa-trash'></i></a>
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
        $nama=$ket='';
        if($edit){$r=$koneksi->query("SELECT * FROM kategori WHERE id='$id'")->fetch_assoc(); $nama=$r['nama_kategori']; $ket=$r['keterangan'];}
        $url = $edit?'aksi_kategori.php?proses=update':'aksi_kategori.php?proses=input';
        ?>
    <h4><?= $edit ? 'Edit' : 'Tambah' ?> Kategori</h4>
    <form method="POST" action="<?= $url ?>" class="row g-3 mt-3">
        <?= $edit ? "<input type='hidden' name='id' value='$id'>" : '' ?>
        <div class="col-md-6">
            <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="nama_kategori" class="form-control form-control-lg" value="<?= $nama ?>"
                placeholder="Masukkan nama kategori" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control form-control-lg" value="<?= $ket ?>"
                placeholder="Masukkan keterangan">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy me-1"></i> Simpan</button>
            <a href="index.php?page=kategori" class="btn btn-secondary">Batal</a>
        </div>
    </form>
    <?php
        break;
}
?>
</div>
