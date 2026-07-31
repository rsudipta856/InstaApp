<?php $currentUser = $currentUser ?? null; ?>
<?php if ($currentUser): ?>
<div class="modal fade" id="createPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-semibold">Buat Postingan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="/create-post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="upload-area" id="uploadArea">
                        <i class="bi bi-image"></i>
                        <p>Klik untuk upload gambar</p>
                        <small>JPG, PNG, GIF, WebP</small>
                        <input type="file" name="image" accept="image/*" id="postImageInput" hidden>
                    </div>
                    <div class="img-preview-wrap" id="previewWrap" style="display:none">
                        <img id="previewImg" src="" alt="Preview">
                        <button type="button" class="btn btn-sm btn-dark btn-remove" id="removeImage">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div class="mt-3">
                        <textarea class="form-control" name="text" rows="3" placeholder="Tulis caption..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Bagikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
