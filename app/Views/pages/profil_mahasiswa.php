<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url('assets/img/profile.jpeg') ?>"
                         alt="Foto Mahasiswa">
                </div>
                <h3 class="profile-username text-center"><?= $mahasiswa['nama'] ?></h3>
                <p class="text-muted text-center"><?= $mahasiswa['jurusan'] ?></p>
                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item"><b>NIM</b> <span class="float-right"><?= $mahasiswa['nim'] ?></span></li>
                    <li class="list-group-item"><b>IPK</b> <span class="float-right"><?= $mahasiswa['ipk'] ?></span></li>
                    <li class="list-group-item"><b>Semester</b> <span class="float-right"><?= $mahasiswa['semester'] ?></span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user mr-2"></i> Data Diri Mahasiswa</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <tr><th style="width:35%">Nama Lengkap</th><td><?= $mahasiswa['nama'] ?></td></tr>
                    <tr><th>NIM</th><td><?= $mahasiswa['nim'] ?></td></tr>
                    <tr><th>Jurusan</th><td><?= $mahasiswa['jurusan'] ?></td></tr>
                    <tr><th>Tempat, Tgl Lahir</th><td><?= $mahasiswa['tempat_lahir'] ?>, <?= $mahasiswa['tgl_lahir'] ?></td></tr>
                    <tr><th>Jenis Kelamin</th><td><?= $mahasiswa['jenis_kelamin'] ?></td></tr>
                    <tr><th>Alamat</th><td><?= $mahasiswa['alamat'] ?></td></tr>
                    <tr><th>No. HP</th><td><?= $mahasiswa['no_hp'] ?></td></tr>
                    <tr><th>Email</th><td><?= $mahasiswa['email'] ?></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>