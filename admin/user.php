<?php
$aksi = $_GET['aksi'] ?? 'list';
?>
<div class="card p-4 shadow mb-4">
    <?php
switch ($aksi) {
    case 'list':
        echo '<div class="d-flex justify-content-between mb-3 align-items-center">
                <h4 class="mb-0">User</h4>
                <a href="index.php?page=user&aksi=entri" class="btn btn-success"><i class="fa fa-plus me-1"></i> Tambah User</a>
              </div>';
        echo '<div class="table-responsive">
                <table class="table table-striped table-hover align-middle text-center">
                    <thead class="table-light">
                      <tr>
                        <th>No</th><th>Username</th><th>Level</th><th>Aksi</th>
                      </tr>
                    </thead><tbody>';
        $no=1;
        $result=$koneksi->query('SELECT * FROM user ORDER BY id ASC');
        while($data=$result->fetch_assoc()){
            echo "<tr>
                    <td>$no</td>
                    <td>{$data['username']}</td>
                    <td>{$data['level']}</td>
                    <td>
                        <a href='index.php?page=user&aksi=edit&id={$data['id']}' class='btn btn-sm btn-warning me-1' title='Edit'><i class='fa fa-pencil'></i></a>
                        <a href='aksi_user.php?page=user&proses=hapus&id={$data['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Yakin hapus?\")' title='Hapus'><i class='fa fa-trash'></i></a>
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
        $username=$level='';
        if($edit){$row=$koneksi->query("SELECT * FROM user WHERE id='$id'")->fetch_assoc(); $username=$row['username']; $level=$row['level'];}
        $url = $edit?'aksi_user.php?page=user&proses=update':'aksi_user.php?page=user&proses=input';
        ?>
    <h4><?= $edit ? 'Edit' : 'Tambah' ?> User</h4>
    <form method="POST" action="<?= $url ?>" class="row g-3 mt-3">
        <?= $edit ? "<input type='hidden' name='id' value='$id'>" : '' ?>
        <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control form-control-lg" value="<?= $username ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="pass" class="form-control form-control-lg">
            <?php if($edit): ?><small class="text-muted">Kosongkan jika tidak ingin diubah</small><?php endif; ?>
        </div>
        <div class="col-md-6">
            <label class="form-label">Level</label>
            <select name="level" class="form-select form-select-lg" required>
                <option <?= $level == 'Administrator' ? 'selected' : '' ?>>Administrator</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary"><i class="fa fa-floppy me-1"></i> Simpan</button>
            <a href="index.php?page=user" class="btn btn-secondary">Batal</a>
        </div>
    </form>
    <?php
        break;
}
?>
</div>
