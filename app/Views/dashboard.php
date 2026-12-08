<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>150</h3><p>Mahasiswa Aktif</p></div>
            <div class="icon"><i class="ion ion-person"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>24</h3><p>Dosen</p></div>
            <div class="icon"><i class="ion ion-person-stalker"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3><?= esc($jumlahMataKuliah) ?></h3><p>Mata Kuliah</p></div>
            <div class="icon"><i class="ion ion-ios-book"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3><?= esc($jumlahKelas) ?></h3><p>Kelas</p></div>
            <div class="icon"><i class="ion ion-ios-people"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-alt mr-2"></i> Jadwal Kuliah
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped table-bordered mb-0" style="min-width: 1200px">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Ruang</th>
                            <th>Kd MK</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Jenis</th>
                            <th>Kode Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jadwal as $item): ?>
                            <tr>
                                <td><?= esc($item['hari']) ?></td>
                                <td><?= esc($item['jam_mulai']) ?></td>
                                <td><?= esc($item['jam_selesai']) ?></td>
                                <td><?= esc($item['ruang']) ?></td>
                                <td><?= esc($item['kode_mk']) ?></td>
                                <td><?= esc($item['mata_kuliah']) ?></td>
                                <td><?= esc($item['dosen']) ?></td>
                                <td><?= esc($item['jenis']) ?></td>
                                <td><?= esc($item['kode_kelas']) ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>