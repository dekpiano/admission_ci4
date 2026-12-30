<?php if ($kind === 'card'): ?>
<template id="example-card">                <svg viewBox="0 0 340 214" style="width:100%;max-width:340px" role="img" aria-label="ภาพจำลองบัตรประชาชนด้านหน้า">
                    <rect x="2" y="2" width="336" height="210" rx="14" fill="#e2f7ff" stroke="#56ccf2" stroke-width="3"/>
                    <text x="170" y="35" text-anchor="middle" fill="#20496a" font-size="18">บัตรประจำตัวประชาชน</text>
                    <text x="24" y="67" fill="#20496a" font-size="15">X XXXX XXXXX XX X</text>
                    <path d="M24 90h166M24 112h139M24 134h177M24 156h110" stroke="#91b9d0" stroke-width="7"/>
                    <rect x="224" y="61" width="92" height="115" rx="4" fill="#fff"/>
                    <circle cx="270" cy="100" r="24" fill="#779eba"/>
                    <path d="M230 172q4-84 80 0" fill="#779eba"/>
                    <text x="170" y="198" text-anchor="middle" fill="#af3155">ภาพจำลอง</text>
                </svg>
</template>
<?php foreach (['student' => 'ใบรับรองความเป็นนักเรียน', 'letter' => 'ใบรับรองผลการศึกษา', 'grades' => 'ใบรับรองผลการเรียน', 'front' => 'ระเบียนแสดงผลการเรียน', 'back' => 'ผลการประเมินกิจกรรมพัฒนาผู้เรียน'] as $side => $heading): ?>
<template id="example-<?= $side ?>">
    <svg viewBox="0 0 320 430" style="width:min(100%,320px);max-height:48vh" role="img" aria-label="<?= $heading ?>">
        <rect x="1" y="1" width="318" height="428" fill="#fffdf6" stroke="#aac0ce"/>
        <g fill="#263a4a" font-size="10">
            <text x="16" y="21"><?= in_array($side, ['front','back']) ? 'ปพ.1' : 'ปพ.7' ?></text>
            <text x="160" y="46" text-anchor="middle" font-size="14" font-weight="bold"><?= $heading ?></text>
            <?php if ($side !== 'back'): ?>
                <text x="17" y="71">โรงเรียน</text><text x="17" y="90">ชื่อผู้เรียน</text>
                <path d="M65 68h162 M65 87h162 M17 106h210 M17 120h210" stroke="#99a6ad" stroke-width="5"/>
                <?php if (in_array($side, ['letter', 'student'], true)): ?>
                    <path d="M17 145h285 M17 166h285 M17 187h285 M17 208h180 M60 250h200" stroke="#99a6ad" stroke-width="5"/>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (!in_array($side, ['letter', 'student'], true)): ?>
                <?php for ($i = 0; $i < 3; $i++): ?>
                    <g transform="translate(<?= 16 + 96*$i ?> <?= $side === 'back' ? 60 : 135 ?>)">
                        <rect width="96" height="<?= $side === 'back' ? 112 : 200 ?>" fill="none" stroke="#657780"/>
                        <text x="8" y="15"><?= $side === 'back' ? 'กิจกรรม' : 'รายวิชา' ?></text>
                        <path d="M0 23h96 M72 0v<?= $side === 'back' ? 112 : 200 ?> M84 0v<?= $side === 'back' ? 112 : 200 ?>" stroke="#657780"/>
                        <?php for ($y=34; $y < ($side === 'back' ? 110 : 194); $y+=12): ?>
                            <path d="M6 <?= $y ?>h54" stroke="#bbc5ca" stroke-width="3"/>
                        <?php endfor; ?>
                    </g>
                <?php endfor; ?>
            <?php endif; ?>
            <?php if ($side === 'back'): ?>
                <path d="M16 172v240h288V172M205 172v240M16 235h288M16 280h189M16 337h189" stroke="#657780" fill="none"/>
                <text x="30" y="195">สรุปผลการประเมิน</text><text x="215" y="195">กลุ่มสาระการเรียนรู้</text>
                <text x="30" y="260">ผลการทดสอบระดับชาติ</text><text x="30" y="360">คำอธิบายเกณฑ์การประเมิน</text>
            <?php else: ?>
                <g transform="translate(<?= $side === 'front' ? '248 54' : '24 347' ?>)">
                    <rect width="48" height="62" fill="#d9ecf4"/><text x="8" y="35">รูปถ่าย</text>
                </g>
            <?php endif; ?>
            <text x="225" y="386">ผู้รับรอง</text>
            <text x="160" y="225" transform="rotate(-25 160 225)" text-anchor="middle" font-size="26" fill="#b53356" opacity=".8">ภาพจำลอง</text>
        </g>
    </svg>
</template>
<?php endforeach; ?>
<style>
.document-upload {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: center;
    gap: .75rem;
}
.document-upload:has(.document-previews :is(img, p):not(.d-none)) {
    grid-template-columns: minmax(0, 2fr) minmax(0, 3fr);
}
.document-previews:not(:has(:is(img, p):not(.d-none))) { display: none; }
.document-previews, .document-previews figure { min-width: 0; overflow-wrap: anywhere; }
.document-previews img { max-width: 100%; object-fit: contain; }
#educationSelection {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
}
#educationSelection figure { flex: 1 1 85px; }
#educationSelection button { flex-basis: 100%; }
.document-drop {
    position: relative;
    display: grid;
    justify-items: center;
    gap: .4rem;
    padding: 1.25rem .75rem;
    border: 2px dashed #56ccf2;
    border-radius: 1rem;
    background: #f4fbff;
    color: #215473;
    text-align: center;
    overflow-wrap: anywhere;
}
.document-drop i { font-size: 2rem; color: #24779d; }
.document-drop:hover, .document-drop.is-over, .document-drop:focus-within {
    border-color: #ff6b8b;
    background: #fff4f7;
}
.document-drop:focus-within { outline: 2px solid #215473; outline-offset: 3px; }
.document-drop:has(.is-invalid) { border-color: #b42336; }
.document-drop input[type=file] {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const front = document.getElementById('recruit_certificateEdu');
    if (front.multiple) {
        const back = document.getElementById('recruit_certificateEduB');
        back.required = false;
        const selection = document.getElementById('educationSelection');
        const preview = document.getElementById('preview_certificate');
        const reverse = document.getElementById('preview_certificateB');
        if (reverse && !reverse.classList.contains('d-none')) {
            const savedBack = reverse.cloneNode(false);
            savedBack.removeAttribute('id');
            selection.append(savedBack);
        }
        front.removeAttribute('onchange');
        let files = [];
        let urls = [];
        function render() {
            urls.forEach(url => URL.revokeObjectURL(url));
            urls = [];
            selection.replaceChildren();
            files.forEach((file, index) => {
                const figure = document.createElement('figure');
                figure.className = 'd-inline-block m-1';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                urls.push(img.src);
                img.className = 'img-thumbnail';
                img.style.height = '120px';
                const caption = document.createElement('figcaption');
                caption.textContent = files.length === 2 ? ['ด้านหน้า', 'ด้านหลัง'][index] : 'ปพ.7 / ใบรับรองผลการเรียน';
                img.alt = caption.textContent;
                figure.append(img, caption);
                selection.append(figure);
            });
            if (files.length === 2) {
                const swap = document.createElement('button');
                swap.type = 'button';
                swap.className = 'btn btn-sm btn-outline-primary mb-2';
                swap.textContent = 'สลับหน้า–หลัง';
                swap.onclick = () => { files.reverse(); render(); };
                selection.append(swap);
            }
        }
        front.addEventListener('change', () => {
            files = Array.from(front.files);
            if (files.length > 2 || files.some(file => !['image/jpeg','image/png'].includes(file.type))) {
                files = [];
                front.value = '';
                Swal.fire({icon:'warning', text:'เลือกภาพ JPG หรือ PNG ได้ไม่เกิน 2 ไฟล์'});
            }
            preview?.classList.toggle('d-none', files.length > 0 || !preview.getAttribute('src') || preview.getAttribute('src') === '#');
            render();
        });
        front.form.addEventListener('formdata', ({formData}) => {
            if (!files.length || !front.files.length) return;
            formData.set(front.name, files[0]);
            formData.set('educationType', files.length === 2 ? 'pp1' : 'pp7');
            if (files.length === 2) formData.set(back.name, files[1]);
        });
    }
    const documents = [
        [front, front.multiple ? 'choice' : 'front'],
        [document.getElementById('recruit_certificateEduB'), 'back'],
        [document.getElementById('recruit_studentCertificate'), 'student'],
        [document.getElementById('recruit_copyidCard'), 'card']
    ];
    documents.forEach(([input, kind]) => {
        if (!input || input.disabled) return;
        const limit = input.multiple ? 2 : 1;
        const zone = document.createElement('div');
        zone.className = 'document-drop';
        zone.innerHTML = '<i class="bx bx-cloud-upload" aria-hidden="true"></i>' +
            '<strong>ลากไฟล์มาวางที่นี่ หรือแตะเพื่อเลือกไฟล์</strong>' +
            '<small>JPG, JPEG, PNG · สูงสุด ' + limit + ' ไฟล์</small>';
        const status = document.createElement('small');
        status.setAttribute('aria-live', 'polite');
        const layout = document.createElement('div');
        layout.className = 'document-upload';
        const previews = document.createElement('div');
        previews.className = 'document-previews text-center';
        const existingPreview = input.nextElementSibling;
        input.before(layout);
        layout.append(previews, zone);
        previews.append(existingPreview);
        if (input.multiple) previews.append(document.getElementById('educationSelection'));
        zone.append(status, input);
        input.addEventListener('change', () => {
            status.textContent = Array.from(input.files, file => file.name).join(' · ');
        });
        zone.addEventListener('dragover', event => {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'copy';
            zone.classList.add('is-over');
        });
        zone.addEventListener('dragleave', event => {
            if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-over');
        });
        zone.addEventListener('drop', event => {
            event.preventDefault();
            zone.classList.remove('is-over');
            const dropped = event.dataTransfer.files;
            if (!dropped.length || dropped.length > limit ||
                Array.from(dropped).some(file => !['image/jpeg', 'image/png'].includes(file.type))) {
                Swal.fire({icon: 'warning', text: 'กรุณาวางภาพ JPG หรือ PNG ไม่เกิน ' + limit + ' ไฟล์'});
                return;
            }
            input.files = dropped;
            input.dispatchEvent(new Event('change', {bubbles: true}));
        });
        let choosing = false;
        function showExamples() {
            const sides = kind === 'choice' ? ['letter','grades','front','back'] : [kind];
            const titles = {front:'ปพ.1 ด้านหน้า', back:'ปพ.1 ด้านหลัง', card:'บัตรประชาชนตัวจริง', letter:'ปพ.7 แบบใบรับรอง', grades:'ปพ.7 แบบแสดงผลการเรียน'};
            titles.student = 'ใบรับรองความเป็นนักเรียน';
            const width = sides.length > 1 ? '49%' : '100%';
            const html = sides.map(side => '<div style="display:inline-block;width:' + width + ';vertical-align:top;font-size:14px"><strong>' + titles[side] + '</strong><br>' + document.getElementById('example-' + side).innerHTML + '</div>').join('');
            Swal.fire({
                title: 'ตัวอย่างก่อนเลือกไฟล์',
                html: (sides.length > 1 ? '<p>ปพ.7 เลือก 1 ไฟล์ หรือ ปพ.1 เลือกทั้งหน้าและหลังพร้อมกัน</p>' : '') + html +
                    '<p class="fs-6 mb-0">ถ่ายให้ครบทั้ง 4 มุม ข้อความชัด ไม่มีแสงสะท้อน</p>',
                showCancelButton: true, cancelButtonText: 'ยกเลิก', confirmButtonText: 'เลือกไฟล์',
                preConfirm: () => {
                    choosing = true;
                    try { input.click(); } finally { choosing = false; }
                }
            });
        }
        input.addEventListener('click', event => {
            if (choosing) return;
            event.preventDefault();
            showExamples();
        });
    });
});
</script>
<?php endif; ?>
