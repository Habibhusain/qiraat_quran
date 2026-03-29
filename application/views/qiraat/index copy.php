<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Al-Qur'an & Qiraat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .btn-ayat { cursor: pointer; }
    .arabic   { font-family: 'Amiri', serif; font-size: 1.4rem; direction: rtl; }
  </style>
</head>
<body>
<div class="container py-4">
  <h4 class="mb-3">📖 Daftar Ayat Al-Qur'an</h4>

  <table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th>No. Surat</th>
        <th>No. Ayat</th>
        <th class="text-end">Teks Ayat</th>
        <th class="text-center">Qiraat</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($quran as $row) : ?>
      <tr>
        <td><?= $row->sura ?></td>
        <td><?= $row->aya ?></td>
        <td class="arabic text-end"><?= $row->text ?></td>
        <td class="text-center">
          <!-- Tombol buka modal, simpan data sura & aya di data attribute -->
          <button
            class="btn btn-sm btn-outline-primary btn-ayat"
            data-sura="<?= $row->sura ?>"
            data-aya="<?= $row->aya ?>"
            data-bs-toggle="modal"
            data-bs-target="#modalQiraat">
            Lihat Qiraat
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- ===== MODAL QIRAAT ===== -->
<div class="modal fade" id="modalQiraat" tabindex="-1" aria-labelledby="modalQiraatLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="modalQiraatLabel">Data Qiraat</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body" id="modalBody">
        <!-- Konten diisi via AJAX -->
        <div class="text-center py-3" id="loadingSpinner">
          <div class="spinner-border text-primary" role="status"></div>
          <p class="mt-2">Memuat data...</p>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>

// Event: sebelum modal ditampilkan, fetch data qiraat via AJAX
$('#modalQiraat').on('show.bs.modal', function (event) {
  const btn  = $(event.relatedTarget);
  const sura = btn.data('sura');
  const aya  = btn.data('aya');

  // Update judul modal
  $('#modalQiraatLabel').text('Qiraat — Surat ' + sura + ', Ayat ' + aya);

  // Tampilkan spinner, reset konten lama
  $('#modalBody').html(`
    <div class="text-center py-3">
      <div class="spinner-border text-primary" role="status"></div>
      <p class="mt-2">Memuat data...</p>
    </div>
  `);

  // AJAX ke controller
  $.ajax({
    url  : `<?= site_url('qiraat/get_qiraat_ajax'); ?>`,
    type : 'POST',
    data : { sura: sura, aya: aya },
    dataType: 'json',
    success: function (res) {
      if (res.data.length === 0) {
        $('#modalBody').html(`
          <div class="alert alert-warning mb-0">
            <i class="bi bi-info-circle"></i>
            Tidak ada data qiraat untuk Surat <strong>${res.sura}</strong>, Ayat <strong>${res.aya}</strong>.
          </div>
        `);
        return;
      }

      // Bangun tabel hasil qiraat
      let html = `
        <table class="table table-striped table-bordered">
          <thead class="table-success">
            <tr>
              <th>#</th>
              <th>Teks Qiraat</th>
              <th>Surat</th>
              <th>Ayat</th>
            </tr>
          </thead>
          <tbody>
      `;
      $.each(res.data, function (i, qori) {
        html += `
          <tr>
            <td>${i + 1}</td>
            <td class="arabic text-end">${qori.text}</td>
            <td>${qori.sura}</td>
            <td>${qori.aya}</td>
          </tr>
        `;
      });
      html += '</tbody></table>';

      $('#modalBody').html(html);
    },
    error: function () {
      $('#modalBody').html(`
        <div class="alert alert-danger mb-0">
          Gagal memuat data. Silakan coba lagi.
        </div>
      `);
    }
  });
});
</script>
</body>
</html>