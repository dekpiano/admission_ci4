<div class="col-12 mb-4">
    <label for="recruit_studentCertificate" class="form-label d-block">ใบรับรองความเป็นนักเรียน
        <?= empty($filename) ? '<span class="text-danger">*</span>' : '' ?></label>
    <input class="form-control" type="file" id="recruit_studentCertificate"
           name="recruit_studentCertificate" accept=".jpg,.jpeg,.png"
           <?= empty($filename) ? 'required' : '' ?>
           onchange="previewImage(this, 'preview_studentCertificate')">
    <div class="mt-2 text-center">
        <img id="preview_studentCertificate" alt="ใบรับรองความเป็นนักเรียน"
             src="<?= !empty($filename) ? esc(get_recruit_file_url($filename, 4, 'copyAddress'), 'attr') : '#' ?>"
             class="img-thumbnail <?= empty($filename) ? 'd-none' : '' ?>" style="max-height:200px">
        <p id="preview_studentCertificate_name" class="d-none text-muted small"></p>
    </div>
</div>
