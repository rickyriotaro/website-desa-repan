<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Domisili</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #000;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 10px;
        }
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .header h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
            line-height: 1.2;
        }
        .header p {
            font-size: 11px;
            margin: 2px 0;
            line-height: 1.3;
        }
        .title {
            text-align: center;
            margin: 30px 0;
        }
        .title h3 {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin: 10px 0;
            letter-spacing: 1px;
        }
        .title p {
            font-size: 12px;
            margin: 5px 0;
        }
        .content {
            margin: 20px 0;
            text-align: justify;
            line-height: 1.8;
        }
        .content p {
            margin: 15px 0;
            text-indent: 30px;
        }
        .content p.no-indent {
            text-indent: 0;
        }
        .data-table {
            margin: 20px 0 20px 30px;
        }
        .data-table table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 3px 0;
            vertical-align: top;
            font-size: 12px;
        }
        .data-table td:first-child {
            width: 120px;
        }
        .data-table td:nth-child(2) {
            width: 10px;
            text-align: center;
        }
        .signature {
            margin-top: 50px;
            text-align: center;
            width: 300px;
            float: right;
        }
        .signature p {
            margin: 5px 0;
            font-size: 12px;
        }
        .signature-space {
            height: 80px;
        }
        .clear {
            clear: both;
        }
        .bold {
            font-weight: bold;
        }
        .underline {
            text-decoration: underline;
        }
        
        /* Print specific styles */
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            .header {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <?php if($villageProfile && $villageProfile->logo): ?>
        <div class="logo">
            <img src="<?php echo e(public_path('storage/' . $villageProfile->logo)); ?>" alt="Logo Desa">
        </div>
        <?php endif; ?>
        <h1>PEMERINTAH <?php echo e(strtoupper($villageProfile->village_name ?? 'DESA')); ?></h1>
        <h2>KECAMATAN <?php echo e(strtoupper($villageProfile->district ?? 'KECAMATAN')); ?></h2>
        <h2>KABUPATEN <?php echo e(strtoupper($villageProfile->regency ?? 'KABUPATEN')); ?></h2>
        <p><?php echo e($villageProfile->address ?? 'Alamat Desa'); ?></p>
        <?php if($villageProfile && $villageProfile->phone): ?>
        <p>Telp: <?php echo e($villageProfile->phone); ?></p>
        <?php endif; ?>
        <?php if($villageProfile && $villageProfile->email): ?>
        <p>Email: <?php echo e($villageProfile->email); ?></p>
        <?php endif; ?>
    </div>

    <div class="title">
        <h3>SURAT KETERANGAN DOMISILI</h3>
        <p>Nomor: <?php echo e($letterRequest->request_number); ?></p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala <?php echo e($villageProfile->village_name ?? 'Desa'); ?>, Kecamatan <?php echo e($villageProfile->district ?? '...'); ?>, Kabupaten <?php echo e($villageProfile->regency ?? '...'); ?>, dengan ini menerangkan bahwa:</p>

        <div class="data-table">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td class="bold"><?php echo e($letterRequest->applicant_name); ?></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td class="bold"><?php echo e($letterRequest->applicant_nik); ?></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->applicant_address); ?></td>
                </tr>
                <tr>
                    <td>No. Telepon</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->applicant_phone); ?></td>
                </tr>
                <?php if(isset($letterRequest->additional_data['tempat_lahir'])): ?>
                <tr>
                    <td>Tempat/Tgl Lahir</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->additional_data['tempat_lahir'] ?? ''); ?>, <?php echo e($letterRequest->additional_data['tanggal_lahir'] ?? ''); ?></td>
                </tr>
                <?php endif; ?>
                <?php if(isset($letterRequest->additional_data['jenis_kelamin'])): ?>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->additional_data['jenis_kelamin']); ?></td>
                </tr>
                <?php endif; ?>
                <?php if(isset($letterRequest->additional_data['agama'])): ?>
                <tr>
                    <td>Agama</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->additional_data['agama']); ?></td>
                </tr>
                <?php endif; ?>
                <?php if(isset($letterRequest->additional_data['pekerjaan'])): ?>
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td><?php echo e($letterRequest->additional_data['pekerjaan']); ?></td>
                </tr>
                <?php endif; ?>
            </table>
        </div>

        <p>Adalah benar-benar penduduk/berdomisili di <?php echo e($villageProfile->village_name ?? 'Desa'); ?> <?php echo e($villageProfile->district ? ', Kecamatan ' . $villageProfile->district : ''); ?><?php echo e($villageProfile->regency ? ', Kabupaten ' . $villageProfile->regency : ''); ?>.</p>

        <p>Surat keterangan ini dibuat untuk keperluan: <span class="bold"><?php echo e(strtoupper($letterRequest->purpose)); ?></span></p>

        <p>Demikian surat keterangan ini dibuat dengan sebenarnya dan dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <p><?php echo e($villageProfile->village_name ?? 'Desa'); ?>, <?php echo e($generatedAt); ?></p>
        <p>Kepala <?php echo e($villageProfile->village_name ?? 'Desa'); ?></p>
        <div class="signature-space"></div>
        <p><span class="bold underline"><?php echo e($villageProfile->head_of_village ?? 'Nama Kepala Desa'); ?></span></p>
        <?php if($villageProfile && $villageProfile->head_nip): ?>
        <p>NIP: <?php echo e($villageProfile->head_nip); ?></p>
        <?php endif; ?>
    </div>

    <div class="clear"></div>
</body>
</html><?php /**PATH C:\laragon\www\website-desa\resources\views/pdf/letter-domisili.blade.php ENDPATH**/ ?>