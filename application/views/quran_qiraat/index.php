<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Al-Qur'an & Qiraat — Hal. <?= $hal ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Amiri+Quran&family=Amiri:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        background: #c8b89a;
        background-image: radial-gradient(ellipse at top left, #d9c9a8 0%, #c8b89a 100%);
        font-family: 'Amiri', serif;
        min-height: 100vh;
    }

    .quran-wrapper {
        max-width: 660px;
        margin: 30px auto;
        padding: 0 12px;
    }

    .quran-frame {
        position: relative;
        background: #f7f2e2;
        border: 16px solid #3d6b35;
        padding: 5px;
        border-radius: 3px;
        box-shadow: 0 6px 32px rgba(0,0,0,0.28), inset 0 0 12px rgba(0,0,0,0.06);
    }

    .quran-frame::before {
        content: '';
        position: absolute;
        inset: -13px;
        border: 3px solid #c8a84a;
        border-radius: 2px;
        pointer-events: none;
        z-index: 1;
    }

    .quran-frame::after {
        content: '';
        position: absolute;
        inset: -9px;
        border: 1.5px solid #e8cc6a;
        border-radius: 1px;
        pointer-events: none;
        z-index: 1;
    }

    .quran-inner {
        border: 3px double #6a9e5a;
        background: #f7f2e2;
        min-height: 500px;
    }

    /* ── TOPBAR & BOTBAR ── */
    .page-topbar,
    .page-botbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #3d6b35;
        color: #f0e6b2;
        padding: 5px 10px;
        gap: 6px;
    }

    .page-topbar { margin-bottom: 12px; }
    .page-botbar { margin-top: 12px; }

    .topbar-surat {
        flex: 1;
        text-align: center;
        font-family: 'Amiri', serif;
        font-size: 15px;
        color: #f0e6b2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .page-number-box {
        font-family: 'Segoe UI', sans-serif;
        font-size: 13px;
        font-weight: bold;
        color: #f0e6b2;
        white-space: nowrap;
        flex: 1;
        text-align: center;
    }

    /* ── TOMBOL NAV ── */
    .btn-nav {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: rgba(255,255,255,0.15);
        border: 1px solid #c8a84a;
        color: #f0e6b2;
        font-family: 'Segoe UI', sans-serif;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 4px;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.2s;
    }

    .btn-nav:hover { background: rgba(200,168,74,0.35); color: #fff; }

    .btn-nav.disabled {
        opacity: 0.35;
        pointer-events: none;
    }

    /* ── AREA AYAT ── */
    .ayat-area { padding: 4px 20px; }

    .surat-header {
        display: flex;
        justify-content: center;
        background: linear-gradient(135deg, #4a7c3f, #3a6030);
        color: #f0e6b2;
        padding: 6px 18px;
        border-radius: 5px;
        margin: 14px 0 6px;
        border: 1px solid #c8a84a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .surat-header .sh-nama {
        font-size: 26px;
        font-weight: bold;
        font-family: 'Amiri Quran', 'Amiri', serif;
    }

    .bismillah {
        text-align: center;
        font-size: 28px;
        font-family: 'Amiri Quran', 'Amiri', serif;
        color: #1a3a1a;
        margin: 6px 0 10px;
        line-height: 2.2;
    }

    .ayat-text {
        direction: rtl;
        text-align: justify;
        text-align-last: right;
        font-family: 'Amiri Quran', 'Amiri', serif;
        font-size: 26px;
        line-height: 3.0;
        word-spacing: 6px;
        margin-bottom: 4px;
        overflow-wrap: break-word;
    }

    .kata {
        cursor: pointer;
        display: inline;
        border-radius: 3px;
        padding: 0 1px;
        transition: color 0.15s, background 0.15s;
    }

    .kata:hover {
        color: #3d6b35;
        background: rgba(61,107,53,0.12);
    }

    .nomor-ayat {
        display: inline;
        font-size: 19px;
        color: #4a7c3f;
        font-family: 'Amiri', serif;
        margin: 0 4px;
        white-space: nowrap;
    }

    @media (max-width: 600px) {
        .quran-frame        { border-width: 10px; }
        .ayat-text          { font-size: 20px; line-height: 2.6; }
        .ayat-area          { padding: 4px 12px; }
        .surat-header .sh-nama { font-size: 20px; }
        .bismillah          { font-size: 22px; }
        .btn-nav            { font-size: 11px; padding: 3px 7px; }
    }
  </style>
</head>
<body>

<?php
  $hal_int   = (int) $hal;
  $total_hal = $total_halaman ?? 604;

  $url_prev  = site_url('quran_qiraat/index/' . ($hal_int - 1));
  $url_next  = site_url('quran_qiraat/index/' . ($hal_int + 1));

  $is_first  = ($hal_int <= 1);
  $is_last   = ($hal_int >= $total_hal);

  // Label surat untuk topbar
  $first        = $quran[0]               ?? null;
  $last         = $quran[count($quran)-1] ?? null;
  $label_topbar = '';

  if ($first && $last) {
      $label_topbar = ($first->sura === $last->sura)
          ? 'سُورَةُ ' . ($first->nama_surat ?? '')
          : 'سُورَةُ ' . ($first->nama_surat ?? '') . ' — سُورَةُ ' . ($last->nama_surat ?? '');
  }
?>

<div class="container quran-wrapper">
  <div class="quran-frame">
    <div class="quran-inner">

      <!-- ══ AREA AYAT ══ -->
      <div class="ayat-area">
      <?php
        $current_surat = null;
        $div_text_open = false;
        $total         = count($quran);

        for ($i = 0; $i < $total; $i++):
            $row  = $quran[$i];
            $next = $quran[$i + 1] ?? null;

            // Ganti surat
            if ($current_surat !== $row->sura):
                if ($div_text_open):
                    echo '</div>';
                    $div_text_open = false;
                endif;

                $current_surat = $row->sura;

                if ((int)$row->aya == 1):
                    echo '<div class="surat-header">'
                       . '<span class="sh-nama">سُورَةُ ' . ($row->nama_surat ?? '') . '</span>'
                       . '</div>';
                endif;

                if ((int)$row->sura !== 9 && (int)$row->sura !== 1 && (int)$row->aya == 1):
                    echo '<div class="bismillah">بِسْمِ ٱللَّهِ ٱلرَّحۡمَٰنِ ٱلرَّحِيمِ</div>';
                endif;

                echo '<div class="ayat-text">';
                $div_text_open = true;
            endif;

            // Render kata
            echo '<span class="kata"'
               . ' data-sura="' . htmlspecialchars($row->sura) . '"'
               . ' data-aya="'  . htmlspecialchars($row->aya)  . '"'
               . ' data-bs-toggle="modal"'
               . ' data-bs-target="#modalQiraat"'
               . '>' . $row->text . '</span>';

            // Nomor ayat di akhir ayat
            $is_end_of_aya = (
                $next === null
                || (int)$next->aya  !== (int)$row->aya
                || (int)$next->sura !== (int)$row->sura
            );

            if ($is_end_of_aya):
                echo '<span class="nomor-ayat">﴿' . $row->aya . '﴾</span>';
            endif;

        endfor;

        if ($div_text_open) echo '</div>';
      ?>
      </div><!-- /.ayat-area -->

      <!-- ══ BOTBAR ══ -->
      <div class="page-botbar">
        <a href="<?= $is_first ? '#' : $url_prev ?>"
           class="btn-nav <?= $is_first ? 'disabled' : '' ?>">
            &#8592; sebelum
        </a>

        <span class="page-number-box"><?= $hal_int ?> / <?= $total_hal ?></span>

        <a href="<?= $is_last ? '#' : $url_next ?>"
           class="btn-nav <?= $is_last ? 'disabled' : '' ?>">
          sesudah &#8594;
        </a>
      </div>

    </div><!-- /.quran-inner -->
  </div><!-- /.quran-frame -->
</div><!-- /.quran-wrapper -->


<!-- ══ MODAL QIRAAT ══ -->
<div class="modal fade" id="modalQiraat" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="modalQiraatLabel">Data Qiraat</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalBody">
        <div class="text-center py-3">
          <div class="spinner-border text-success" role="status"></div>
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
  // Navigasi keyboard (← →)
  const URL_PREV = <?= json_encode($is_first ? '#' : $url_prev) ?>;
  const URL_NEXT = <?= json_encode($is_last  ? '#' : $url_next) ?>;
  const IS_FIRST = <?= json_encode($is_first) ?>;
  const IS_LAST  = <?= json_encode($is_last)  ?>;

  document.addEventListener('keydown', function (e) {
    if ($('#modalQiraat').hasClass('show')) return;
    if (['INPUT','TEXTAREA','SELECT'].includes(document.activeElement.tagName)) return;
    if (e.key === 'ArrowRight' && !IS_FIRST) window.location.href = URL_PREV;
    if (e.key === 'ArrowLeft'  && !IS_LAST)  window.location.href = URL_NEXT;
  });

  // Modal Qiraat
  $('#modalQiraat').on('show.bs.modal', function (event) {
    const btn  = $(event.relatedTarget);
    const sura = btn.data('sura');
    const aya  = btn.data('aya');

    $('#modalQiraatLabel').text('Qiraat — Surat ' + sura + ', Ayat ' + aya);
    $('#modalBody').html(`
      <div class="text-center py-3">
        <div class="spinner-border text-success" role="status"></div>
        <p class="mt-2">Memuat data...</p>
      </div>
    `);

    $.ajax({
      url      : '<?= site_url("quran_qiraat/get_qiraat_ajax") ?>',
      type     : 'POST',
      data     : { sura, aya },
      dataType : 'json',
      success  : function (res) {
        if (!res.data || res.data.length === 0) {
          $('#modalBody').html(`
            <div class="alert alert-warning mb-0">
              Tidak ada data qiraat untuk Surat <strong>${res.sura}</strong>,
              Ayat <strong>${res.aya}</strong>.
            </div>
          `);
          return;
        }

        let html = `
          <table class="table table-striped table-bordered align-middle">
            <thead class="table-success">
              <tr>
                <th width="40">#</th>
                <th>Teks Qiraat</th>
                <th width="70">Surat</th>
                <th width="60">Ayat</th>
              </tr>
            </thead>
            <tbody>
        `;
        $.each(res.data, function (i, q) {
          html += `<tr>
            <td>${i + 1}</td>
            <td class="text-end"
                style="font-family:'Amiri Quran','Amiri',serif;font-size:24px;direction:rtl;line-height:2;">
              ${q.text}
            </td>
            <td class="text-center">${q.sura}</td>
            <td class="text-center">${q.aya}</td>
          </tr>`;
        });
        html += '</tbody></table>';
        $('#modalBody').html(html);
      },
      error: function () {
        $('#modalBody').html(`
          <div class="alert alert-danger mb-0">Gagal memuat data. Silakan coba lagi.</div>
        `);
      }
    });
  });
</script>
</body>
</html>