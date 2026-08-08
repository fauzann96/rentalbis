<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

<div class="table-responsive w-100">
  <table class="table table-bordered table-striped align-middle mb-0">
    <thead class="table-light">
      <tr>
        <th class="text-center" style="width: 50px;">No</th>
        <th>Tanggal</th>
        <th>ID Booking</th>
        <th>Tipe Pembayaran</th>
        <th>Metode</th>
        <th class="text-end">Jumlah Pembayaran</th>
        <th class="text-center">Bukti</th>
        <th class="text-center">Status</th>
        <th class="text-center" style="width: 100px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <!-- Baris 1: Pembayaran DP -->
      <tr>
        <td class="text-center fw-semibold text-secondary">1</td>
        <td>2026-07-10</td>
        <td><span class="text-monospace">BK-9982</span></td>
        <td>
          <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 fw-bold">
            <i class="bi bi-wallet2 me-1"></i> DP (Uang Muka)
          </span>
        </td>
        <td>Transfer BCA</td>
        <td class="text-end fw-semibold">Rp 500.000</td>
        <td class="text-center">
          <a href="#" class="btn btn-sm btn-outline-secondary" title="Lihat Nota">
            <i class="bi bi-image"></i>
          </a>
        </td>
        <td class="text-center">
          <span class="badge bg-success rounded-pill px-2">Verified</span>
        </td>
        <td class="text-center">
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-warning"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
          </div>
        </td>
      </tr>

      <!-- Baris 2: Pembayaran Pelunasan -->
      <tr>
        <td class="text-center fw-semibold text-secondary">2</td>
        <td>2026-07-12</td>
        <td><span class="text-monospace">BK-9982</span></td>
        <td>
          <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-bold">
            <i class="bi bi-check-circle me-1"></i> Pelunasan
          </span>
        </td>
        <td>Cash</td>
        <td class="text-end fw-semibold">Rp 1.200.000</td>
        <td class="text-center"><span class="text-muted small">-</span></td>
        <td class="text-center">
          <span class="badge bg-success rounded-pill px-2">Verified</span>
        </td>
        <td class="text-center">
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-warning"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>

<?= $this->endSection() ?> <!-- end content section -->