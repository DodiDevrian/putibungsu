<?php $this->view('admin/layouts/header'); ?>
<?php $this->view('admin/layouts/sidebar'); ?>
<main class="admin-content">
  <header class="admin-header d-flex flex-column flex-lg-row justify-content-between align-items-stretch align-items-lg-center gap-3">
    <div class="d-flex align-items-center gap-2">
      <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3 py-1 px-2 flex-shrink-0" id="adminSidebarToggle" aria-label="Toggle Menu">
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="overflow-hidden">
        <h4 class="fw-bold text-primary-dark mb-0 fs-5 fs-sm-4 text-truncate">
          <?php echo !empty($article) ? 'Edit Artikel: ' . html_escape($article['title']) : 'Tambah Artikel Baru'; ?>
        </h4>
        <p class="small text-muted mb-0 d-none d-sm-block">Tulis artikel edukasi kesehatan dengan Rich Text Editor bergaya Microsoft Word.</p>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
      <a href="<?php echo site_url('admin/articles'); ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
      </a>
      <button type="button" class="btn btn-outline-custom btn-sm rounded-pill px-3" id="btnOpenLivePreview" data-bs-toggle="modal" data-bs-target="#modalArticlePreview">
        <i class="bi bi-eye-fill me-1"></i> Pratinjau Tampilan
      </button>
      <button type="submit" form="formArticle" class="btn btn-primary-custom btn-sm rounded-pill px-4">
        <i class="bi bi-save-fill me-1"></i> Simpan Artikel
      </button>
    </div>
  </header>

  <div class="admin-page-body">
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <form action="<?php echo !empty($article) ? site_url('admin/article_edit/' . $article['id']) : site_url('admin/article_add'); ?>" 
          method="post" 
          enctype="multipart/form-data" 
          id="formArticle">

      <div class="row g-4">
        
        <!-- Left / Main Column: Title, Slug, Rich Text Editor, Excerpt -->
        <div class="col-lg-8">
          
          <!-- Article Title & Slug -->
          <div class="admin-card p-4 rounded-4 shadow-sm border bg-white mb-4">
            <div class="mb-3">
              <label for="articleTitle" class="form-label fw-bold text-dark">
                Judul Artikel <span class="text-danger">*</span>
              </label>
              <input type="text" 
                     name="title" 
                     id="articleTitle" 
                     class="form-control form-control-lg rounded-3 fw-bold" 
                     placeholder="Contoh: Tips Menjaga Nutrisi Ibu Hamil di Trimester Pertama" 
                     value="<?php echo !empty($article) ? html_escape($article['title']) : ''; ?>" 
                     required>
            </div>

            <div class="mb-0">
              <label for="articleSlug" class="form-label small fw-semibold text-muted">
                URL Slug (SEO-Friendly) <span class="text-danger">*</span>
              </label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted">/artikel/</span>
                <input type="text" 
                       name="slug" 
                       id="articleSlug" 
                       class="form-control border-start-0" 
                       placeholder="otomatis-dibuat-dari-judul" 
                       value="<?php echo !empty($article) ? html_escape($article['slug']) : ''; ?>" 
                       required>
                <button type="button" class="btn btn-outline-secondary" id="btnRegenerateSlug" title="Buat ulang slug dari judul">
                  <i class="bi bi-magic"></i> Auto
                </button>
              </div>
              <div class="form-text text-muted" style="font-size: 0.75rem;">
                Slug digunakan sebagai alamat URL artikel. Gunakan huruf kecil, angka, dan tanda hubung (-).
              </div>
            </div>
          </div>

          <!-- Excerpt / Ringkasan -->
          <div class="admin-card p-4 rounded-4 shadow-sm border bg-white mb-4">
            <label for="articleExcerpt" class="form-label fw-bold text-dark">
              Ringkasan Artikel (Excerpt) <span class="text-danger">*</span>
            </label>
            <textarea name="excerpt" 
                      id="articleExcerpt" 
                      rows="3" 
                      class="form-control rounded-3" 
                      placeholder="Ringkasan singkat (1-3 kalimat) untuk ditampilkan pada kartu artikel dan meta deskripsi Google..." 
                      required><?php echo !empty($article) ? html_escape($article['excerpt']) : ''; ?></textarea>
            <div class="form-text text-muted" style="font-size: 0.75rem;">
              Disarankan antara 120-160 karakter untuk optimasi SEO mesin pencari.
            </div>
          </div>

          <!-- Rich Text WYSIWYG Editor Container -->
          <div class="admin-card p-4 rounded-4 shadow-sm border bg-white mb-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <label class="form-label fw-bold text-dark mb-0">
                  Isi Artikel (Rich Text Editor) <span class="text-danger">*</span>
                </label>
                <div class="small text-muted">Pengalaman mengetik seperti Microsoft Word (Otomatis dikonversi ke format aman Markdown).</div>
              </div>
              <span class="badge bg-soft-primary text-primary px-2.5 py-1">
                <i class="bi bi-markdown-fill me-1"></i> Markdown Storage
              </span>
            </div>

            <!-- TinyMCE Visual Editor Area -->
            <div class="editor-wrapper mb-2">
              <textarea id="richTextEditor" class="form-control" style="min-height: 480px;">
                <?php 
                  if (!empty($article['content_markdown'])) {
                    echo markdown_to_html($article['content_markdown']);
                  }
                ?>
              </textarea>
            </div>

            <!-- Hidden Input where Markdown string is stored on submit -->
            <textarea name="content_markdown" id="hiddenMarkdownInput" style="display: none;"><?php echo !empty($article) ? html_escape($article['content_markdown']) : ''; ?></textarea>

            <div class="d-flex align-items-center justify-content-between text-muted small mt-2">
              <div><i class="bi bi-shield-check text-success"></i> Dilengkapi sanitasi XSS & allowlist elemen HTML.</div>
              <div id="wordCountBadge" class="fw-semibold">0 kata</div>
            </div>
          </div>

        </div>

        <!-- Right Column / Sidebar: Publishing Options, Category, Cover Image -->
        <div class="col-lg-4">
          
          <!-- Publication Settings Card -->
          <div class="admin-card p-4 rounded-4 shadow-sm border bg-white mb-4">
            <h5 class="fw-bold text-primary-dark mb-3 d-flex align-items-center gap-2">
              <i class="bi bi-sliders text-primary"></i> Pengaturan Publikasi
            </h5>

            <!-- Status -->
            <div class="mb-3">
              <label for="articleStatus" class="form-label fw-semibold small text-dark">Status Artikel</label>
              <select name="status" id="articleStatus" class="form-select rounded-3">
                <option value="published" <?php echo (!empty($article) && $article['status'] === 'published') ? 'selected' : ''; ?>>
                  Published (Tampil di Website Publik)
                </option>
                <option value="draft" <?php echo (!empty($article) && $article['status'] === 'draft') ? 'selected' : (empty($article) ? 'selected' : ''); ?>>
                  Draft (Hanya Dilihat Admin)
                </option>
              </select>
            </div>

            <!-- Publish Date -->
            <div class="mb-3">
              <label for="publishedAt" class="form-label fw-semibold small text-dark">Tanggal Publikasi</label>
              <?php
                $current_pub = !empty($article['published_at']) ? date('Y-m-d\TH:i', strtotime($article['published_at'])) : date('Y-m-d\TH:i');
              ?>
              <input type="datetime-local" 
                     name="published_at" 
                     id="publishedAt" 
                     class="form-control form-control-sm rounded-3" 
                     value="<?php echo $current_pub; ?>">
              <div class="form-text text-muted" style="font-size: 0.72rem;">
                Jika status Published, artikel akan tampil sesuai tanggal ini.
              </div>
            </div>

            <!-- Category -->
            <div class="mb-3">
              <label for="articleCategory" class="form-label fw-semibold small text-dark">Kategori Artikel <span class="text-danger">*</span></label>
              <select name="category_id" id="articleCategory" class="form-select rounded-3" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?php echo $cat['id']; ?>" <?php echo (!empty($article) && $article['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                    <?php echo html_escape($cat['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Author Name -->
            <div class="mb-3">
              <label for="authorName" class="form-label fw-semibold small text-dark">Nama Penulis / Dokter</label>
              <input type="text" 
                     name="author_name" 
                     id="authorName" 
                     class="form-control form-control-sm rounded-3" 
                     placeholder="dr. Annisa Rahma, Sp.OG" 
                     value="<?php echo !empty($article) ? html_escape($article['author_name']) : html_escape($this->session->userdata('admin_name')); ?>">
            </div>

            <div class="pt-2 border-top">
              <button type="submit" class="btn btn-primary-custom w-100 justify-content-center py-2.5">
                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
              </button>
            </div>
          </div>

          <!-- Cover Image Upload Card -->
          <div class="admin-card p-4 rounded-4 shadow-sm border bg-white mb-4">
            <h5 class="fw-bold text-primary-dark mb-3 d-flex align-items-center gap-2">
              <i class="bi bi-image-fill text-primary"></i> Gambar Cover
            </h5>

            <!-- Current Cover Preview -->
            <div class="mb-3 text-center">
              <?php $cover_img_url = !empty($article['cover_image']) ? base_url($article['cover_image']) : base_url('assets/images/hero_mother_baby.png'); ?>
              <div class="cover-preview-box rounded-3 border overflow-hidden p-1 bg-light position-relative mb-2">
                <a id="coverOriginalImgLink" href="<?php echo $cover_img_url; ?>" target="_blank" title="Klik untuk lihat file gambar original">
                  <img id="coverImagePreview" 
                       src="<?php echo $cover_img_url; ?>" 
                       alt="Cover Preview" 
                       class="img-fluid rounded-2 object-fit-cover w-100" 
                       style="max-height: 180px;">
                </a>
              </div>
              <a id="coverOriginalTextLink" href="<?php echo $cover_img_url; ?>" target="_blank" class="small text-primary fw-semibold text-decoration-none">
                <i class="bi bi-box-arrow-up-right me-1"></i>Lihat File Original
              </a>
            </div>

            <!-- Upload Input -->
            <div class="mb-3">
              <label for="coverImageInput" class="form-label small fw-semibold text-dark">
                Pilih Berkas Gambar <?php echo empty($article) ? '<span class="text-danger">*</span>' : ''; ?>
              </label>
              <input type="file" 
                     name="cover_image" 
                     id="coverImageInput" 
                     class="form-control form-control-sm" 
                     accept="image/*" 
                     <?php echo empty($article) ? 'required' : ''; ?>>
              <div class="form-text text-muted" style="font-size: 0.72rem;">
                Format: JPG, PNG, WebP, GIF, BMP, AVIF. Tanpa batas ukuran file (kualitas original). Disarankan rasio 16:9.
              </div>
            </div>

            <!-- Alt Text for Accessibility & SEO -->
            <div class="mb-0">
              <label for="coverAlt" class="form-label small fw-semibold text-dark">Alt Text Gambar</label>
              <input type="text" 
                     name="cover_alt" 
                     id="coverAlt" 
                     class="form-control form-control-sm rounded-3" 
                     placeholder="Deskripsi singkat gambar untuk SEO & tuna netra" 
                     value="<?php echo !empty($article) ? html_escape($article['cover_alt']) : ''; ?>">
            </div>

          </div>

        </div>

      </div>
    </form>
  </div>
</main>

<!-- Live Article Preview Modal -->
<div class="modal fade" id="modalArticlePreview" tabindex="-1" aria-labelledby="modalArticlePreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary text-white py-3 px-4">
        <h5 class="modal-title fw-bold" id="modalArticlePreviewLabel">
          <i class="bi bi-eye-fill me-2"></i> Pratinjau Tampilan Artikel
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 p-md-5 bg-white">
        <div class="preview-container" style="max-width: 820px; margin: 0 auto;">
          <span class="badge bg-primary text-white rounded-pill px-3 py-1.5 mb-2" id="previewBadgeCategory">Kategori</span>
          <h1 class="display-6 fw-extrabold text-primary-dark mb-3" id="previewTitle">Judul Artikel</h1>
          <div class="d-flex align-items-center gap-3 text-muted small mb-4 pb-2 border-bottom">
            <span><i class="bi bi-person text-primary"></i> <span id="previewAuthor">Penulis</span></span>
            <span>&bull;</span>
            <span><i class="bi bi-calendar3 text-primary"></i> <?php echo date('d F Y'); ?></span>
          </div>

          <div class="preview-cover mb-4">
            <img id="previewCoverImg" src="" alt="Cover" class="img-fluid rounded-4 shadow-sm w-100" style="max-height: 400px; object-fit: cover;">
          </div>

          <div class="alert alert-light border-start border-4 border-primary p-3 mb-4 rounded-3" id="previewExcerptBox">
            <p class="lead mb-0 text-dark fw-medium" id="previewExcerpt">Ringkasan artikel...</p>
          </div>

          <div class="preview-body fs-6 lh-lg text-secondary" id="previewRenderedBody">
            <!-- Rendered content preview -->
          </div>
        </div>
      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- TinyMCE 6 WYSIWYG Editor Script -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6.8.3/tinymce.min.js"></script>
<!-- Turndown HTML-to-Markdown Library & GFM Plugin -->
<script src="https://cdn.jsdelivr.net/npm/turndown@7.1.2/dist/turndown.js"></script>
<script src="https://cdn.jsdelivr.net/npm/turndown-plugin-gfm@1.0.2/dist/turndown-plugin-gfm.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // 1. Initialize TurndownService
  const turndownService = new TurndownService({
    headingStyle: 'atx',
    hr: '---',
    bulletListMarker: '-',
    codeBlockStyle: 'fenced',
    emDelimiter: '*'
  });

  // Enable GFM plugin for tables, strikethrough, task lists
  if (typeof turndownPluginGfm !== 'undefined') {
    turndownService.use(turndownPluginGfm.gfm);
  }

  // 2. Initialize TinyMCE WYSIWYG Editor
  tinymce.init({
    selector: '#richTextEditor',
    height: 520,
    menubar: 'file edit view insert format tools table help',
    plugins: [
      'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
      'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
      'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | fontfamily fontsize | ' +
             'bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter ' +
             'alignright alignjustify | bullist numlist outdent indent | ' +
             'table link image blockquote hr | removeformat | fullscreen preview code',
    content_style: 'body { font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 15px; line-height: 1.75; color: #333; padding: 15px; } h1, h2, h3, h4 { color: #391E49; font-weight: 700; margin-top: 1.2em; margin-bottom: 0.6em; } blockquote { border-left: 4px solid #5F3B77; padding-left: 15px; color: #555; font-style: italic; background: #fdf8fe; padding: 10px 15px; border-radius: 4px; } table { width: 100%; border-collapse: collapse; margin: 15px 0; } table th { background: #5F3B77; color: white; padding: 8px 12px; } table td { border: 1px solid #ddd; padding: 8px 12px; }',
    automatic_uploads: true,
    images_upload_url: '<?php echo site_url("admin/article_upload_image"); ?>',
    relative_urls: false,
    remove_script_host: false,
    convert_urls: true,
    branding: false,
    setup: function(editor) {
      editor.on('change keyup NodeChange', function() {
        updateWordCount(editor);
      });
    }
  });

  function updateWordCount(editor) {
    const text = editor.getContent({ format: 'text' });
    const count = text.trim().split(/\s+/).filter(Boolean).length;
    document.getElementById('wordCountBadge').textContent = count + ' kata';
  }

  // 3. Auto Slug Generation
  const titleInput = document.getElementById('articleTitle');
  const slugInput = document.getElementById('articleSlug');
  const btnRegenerate = document.getElementById('btnRegenerateSlug');

  function generateSlug(text) {
    return text.toString().toLowerCase().trim()
      .replace(/&/g, '-and-')
      .replace(/[\s\W-]+/g, '-')
      .replace(/^-+|-+$/g, '');
  }

  <?php if (empty($article)): ?>
    titleInput.addEventListener('input', function() {
      slugInput.value = generateSlug(this.value);
    });
  <?php endif; ?>

  btnRegenerate.addEventListener('click', function() {
    if (titleInput.value) {
      slugInput.value = generateSlug(titleInput.value);
    }
  });

  // 4. Image Preview Handler
  const coverInput = document.getElementById('coverImageInput');
  const coverPreview = document.getElementById('coverImagePreview');
  const coverOriginalImgLink = document.getElementById('coverOriginalImgLink');
  const coverOriginalTextLink = document.getElementById('coverOriginalTextLink');
  coverInput.addEventListener('change', function() {
    if (this.files && this.files[0]) {
      const fileUrl = URL.createObjectURL(this.files[0]);
      coverPreview.src = fileUrl;
      if (coverOriginalImgLink) coverOriginalImgLink.href = fileUrl;
      if (coverOriginalTextLink) coverOriginalTextLink.href = fileUrl;
    }
  });

  // 5. Intercept Form Submit: Convert TinyMCE HTML to Markdown
  const formArticle = document.getElementById('formArticle');
  const hiddenMarkdown = document.getElementById('hiddenMarkdownInput');

  formArticle.addEventListener('submit', function(e) {
    const editor = tinymce.get('richTextEditor');
    if (editor) {
      const htmlContent = editor.getContent();
      if (!htmlContent.trim()) {
        alert('Isi artikel tidak boleh kosong!');
        e.preventDefault();
        return false;
      }
      // Convert HTML to Markdown
      const markdown = turndownService.turndown(htmlContent);
      hiddenMarkdown.value = markdown;
    }
  });

  // 6. Live Preview Modal Population
  const btnPreview = document.getElementById('btnOpenLivePreview');
  btnPreview.addEventListener('click', function() {
    const editor = tinymce.get('richTextEditor');
    const titleVal = titleInput.value || 'Judul Artikel';
    const excerptVal = document.getElementById('articleExcerpt').value || 'Ringkasan artikel...';
    const authorVal = document.getElementById('authorName').value || 'Admin';
    const catSelect = document.getElementById('articleCategory');
    const catText = catSelect.options[catSelect.selectedIndex] ? catSelect.options[catSelect.selectedIndex].text : 'Umum';

    document.getElementById('previewTitle').textContent = titleVal;
    document.getElementById('previewExcerpt').textContent = excerptVal;
    document.getElementById('previewAuthor').textContent = authorVal;
    document.getElementById('previewBadgeCategory').textContent = catText;
    document.getElementById('previewCoverImg').src = coverPreview.src;

    if (editor) {
      document.getElementById('previewRenderedBody').innerHTML = editor.getContent();
    }
  });
});
</script>
<?php $this->view('admin/layouts/footer'); ?>

