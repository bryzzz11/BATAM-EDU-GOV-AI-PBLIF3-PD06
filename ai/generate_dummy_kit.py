"""
=================================================================================
BATAM EDU-GOV AI - PBLIF3-PD06
Generator Test Kit Lengkap (10 Subjek Dummy + CSV Eksternal + Dokumen PNG/PDF)
Output folder: ./dummy_test_kit/
=================================================================================
"""

import csv
import os
import shutil
from PIL import Image, ImageDraw, ImageFilter, ImageFont

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT_DIR = os.path.join(BASE_DIR, 'dummy_test_kit')

FONT_REG = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'
FONT_BOLD = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'
FONT_MONO = '/usr/share/fonts/truetype/dejavu/DejaVuSansMono-Bold.ttf'


def fnt(path, size):
    return ImageFont.truetype(path, size)


SUBJECTS = [
    {
        'folder': '01_nadia_snbp_lolos_prima',
        'skenario': 'LOLOS PRIMA (Beasiswa Berprestasi SNBP)',
        'expected_xai': 'Layak Tinggi (~90-99%), seluruh SHAP positif',
        'jalur': 'SNBP',
        'nik': '2171015208050001',
        'nisn': '0051122331',
        'nama': 'Nadia Putri Ramadhani',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-08-12',
        'tgl_lahir_ktp': '12-08-2005',
        'jk': 'Perempuan',
        'no_hp': '081270010001',
        'email': 'nadia.ramadhani@example.com',
        'kecamatan': 'Batam Kota',
        'kelurahan': 'Belian',
        'alamat': 'Perumahan Orchard Park Blok B No. 12',
        'rtrw': '003/007',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 1 Batam',
        'jurusan_sekolah': 'MIPA',
        'tahun_lulus': 2026,
        'kampus_form': 'Politeknik Negeri Batam',
        'prodi_form': 'Teknik Informatika',
        'nim': '3312611001',
        'semester': 1,
        'nilai_form': 91.40,
        'kampus_db': 'Politeknik Negeri Batam',
        'prodi_db': 'Teknik Informatika',
        'nilai_rapor_db': 91.40,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '02_rafli_snbt_lolos_prima',
        'skenario': 'LOLOS PRIMA (Beasiswa Tidak Mampu SNBT + SKTM)',
        'expected_xai': 'Layak Tinggi (~90-99%), SKTM & UTBK terverifikasi',
        'jalur': 'SNBT',
        'nik': '2171071403050002',
        'nisn': '0052233442',
        'nama': 'Rafli Pratama Wijaya',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-03-14',
        'tgl_lahir_ktp': '14-03-2005',
        'jk': 'Laki-laki',
        'no_hp': '081270010002',
        'email': 'rafli.wijaya@example.com',
        'kecamatan': 'Sagulung',
        'kelurahan': 'Sei Binti',
        'alamat': 'Kavling Sagulung Baru Blok C No. 08',
        'rtrw': '002/005',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMK Negeri 1 Batam',
        'jurusan_sekolah': 'TKJ',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Maritim Raja Ali Haji',
        'prodi_form': 'Teknik Elektro',
        'nim': '2602010014',
        'semester': 1,
        'nilai_form': 642.50,
        'kampus_db': 'Universitas Maritim Raja Ali Haji',
        'prodi_db': 'Teknik Elektro',
        'nilai_rapor_db': 86.20,
        'skor_utbk_db': 642.50,
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '03_aisyah_hinterland_lolos_prima',
        'skenario': 'LOLOS PRIMA (Beasiswa Hinterland Kampus Mitra Polibatam)',
        'expected_xai': 'Layak Tinggi (~90-99%), afirmasi hinterland valid',
        'jalur': 'HINTERLAND',
        'nik': '2171096011040003',
        'nisn': '0043344553',
        'nama': 'Aisyah Wulandari',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2004-11-20',
        'tgl_lahir_ktp': '20-11-2004',
        'jk': 'Perempuan',
        'no_hp': '081270010003',
        'email': 'aisyah.wulandari@example.com',
        'kecamatan': 'Belakang Padang',
        'kelurahan': 'Tanjung Sari',
        'alamat': 'Kampung Tengah Pulau Penawar Rindu No. 05',
        'rtrw': '001/002',
        'kategori_wilayah': 'HINTERLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 2 Batam',
        'jurusan_sekolah': 'IPS',
        'tahun_lulus': 2026,
        'kampus_form': 'Politeknik Negeri Batam',
        'prodi_form': 'Akuntansi Manajerial',
        'nim': '4112611009',
        'semester': 1,
        'nilai_form': 88.00,
        'kampus_db': 'Politeknik Negeri Batam',
        'prodi_db': 'Akuntansi Manajerial',
        'nilai_rapor_db': 88.00,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '04_dimas_snbp_foto_buram',
        'skenario': 'KASUS REVISI (Foto KTP & KK Buram - Uji Deteksi Blur)',
        'expected_xai': 'Review/Perbaikan: blur terdeteksi oleh OCR Engine -> cocok diuji Kembalikan Revisi lalu upload ulang file di revisi_siap_upload/',
        'jalur': 'SNBP',
        'nik': '2171050904050004',
        'nisn': '0054455664',
        'nama': 'Dimas Saputra',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-04-09',
        'tgl_lahir_ktp': '09-04-2005',
        'jk': 'Laki-laki',
        'no_hp': '081270010004',
        'email': 'dimas.saputra@example.com',
        'kecamatan': 'Sekupang',
        'kelurahan': 'Tiban Indah',
        'alamat': 'Komplek Tiban Indah Permai Blok D No. 19',
        'rtrw': '004/006',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 1 Batam',
        'jurusan_sekolah': 'MIPA',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Riau',
        'prodi_form': 'Teknik Sipil',
        'nim': '2607110044',
        'semester': 1,
        'nilai_form': 87.50,
        'kampus_db': 'Universitas Riau',
        'prodi_db': 'Teknik Sipil',
        'nilai_rapor_db': 87.50,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': ['ktp', 'kk'],
    },
    {
        'folder': '05_putri_snbt_sktm_buram',
        'skenario': 'KASUS REVISI (SKTM Buram - Beasiswa Tidak Mampu SNBT)',
        'expected_xai': 'Review/Perbaikan: SKTM terdeteksi buram -> cocok diuji Revisi lalu upload ulang file di revisi_siap_upload/',
        'jalur': 'SNBT',
        'nik': '2171066107050005',
        'nisn': '0055566775',
        'nama': 'Putri Ayu Lestari',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-07-21',
        'tgl_lahir_ktp': '21-07-2005',
        'jk': 'Perempuan',
        'no_hp': '081270010005',
        'email': 'putri.lestari@example.com',
        'kecamatan': 'Batu Aji',
        'kelurahan': 'Buliang',
        'alamat': 'Perumahan Fanindo Blok F No. 22',
        'rtrw': '005/003',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 5 Batam',
        'jurusan_sekolah': 'MIPA',
        'tahun_lulus': 2026,
        'kampus_form': 'Institut Teknologi Sepuluh Nopember',
        'prodi_form': 'Sistem Informasi',
        'nim': '5026261015',
        'semester': 1,
        'nilai_form': 615.00,
        'kampus_db': 'Institut Teknologi Sepuluh Nopember',
        'prodi_db': 'Sistem Informasi',
        'nilai_rapor_db': 85.40,
        'skor_utbk_db': 615.00,
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': ['sktm'],
    },
    {
        'folder': '06_kevin_hinterland_domisili_salah',
        'skenario': 'ANOMALI DOMISILI (Daftar Hinterland tapi KTP Mainland Batam Kota)',
        'expected_xai': 'Tidak Memenuhi Syarat / Anomali: Verifikasi Afirmasi Hinterland gagal di SHAP',
        'jalur': 'HINTERLAND',
        'nik': '2171011102050006',
        'nisn': '0056677886',
        'nama': 'Kevin Alexander Tan',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-02-11',
        'tgl_lahir_ktp': '11-02-2005',
        'jk': 'Laki-laki',
        'no_hp': '081270010006',
        'email': 'kevin.tan@example.com',
        'kecamatan': 'Batam Kota',
        'kelurahan': 'Teluk Tering',
        'alamat': 'Komplek Rafflesia Blok G No. 03',
        'rtrw': '002/004',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 3 Batam',
        'jurusan_sekolah': 'MIPA',
        'tahun_lulus': 2026,
        'kampus_form': 'Institut Teknologi Sepuluh Nopember',
        'prodi_form': 'Teknik Mesin',
        'nim': '5007261088',
        'semester': 1,
        'nilai_form': 86.40,
        'kampus_db': 'Institut Teknologi Sepuluh Nopember',
        'prodi_db': 'Teknik Mesin',
        'nilai_rapor_db': 86.40,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '07_farhan_snbp_manipulasi_nilai',
        'skenario': 'ANOMALI NILAI (Input Form 95.50 vs Pangkalan Sekolah 68.40)',
        'expected_xai': 'Tidak Memenuhi Syarat: SHAP mendeteksi selisih nilai besar (27.10 poin)',
        'jalur': 'SNBP',
        'nik': '2171020509050007',
        'nisn': '0057788997',
        'nama': 'Farhan Maulana',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-09-05',
        'tgl_lahir_ktp': '05-09-2005',
        'jk': 'Laki-laki',
        'no_hp': '081270010007',
        'email': 'farhan.maulana@example.com',
        'kecamatan': 'Nongsa',
        'kelurahan': 'Batu Besar',
        'alamat': 'Perumahan Citra Nongsa Blok A No. 11',
        'rtrw': '001/001',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 8 Batam',
        'jurusan_sekolah': 'IPS',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Andalas',
        'prodi_form': 'Ilmu Ekonomi',
        'nim': '2610511002',
        'semester': 1,
        'nilai_form': 95.50,
        'kampus_db': 'Universitas Andalas',
        'prodi_db': 'Ilmu Ekonomi',
        'nilai_rapor_db': 68.40,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '08_bella_snbt_nik_nonaktif',
        'skenario': 'ANOMALI DUKCAPIL (Status Kependudukan TIDAK_AKTIF_PINDAH)',
        'expected_xai': 'Tidak Memenuhi Syarat: status kependudukan nonaktif/luar Batam',
        'jalur': 'SNBT',
        'nik': '2171045512040008',
        'nisn': '0048899008',
        'nama': 'Bella Oktaviani',
        'tempat_lahir': 'Tanjung Pinang',
        'tgl_lahir_iso': '2004-12-15',
        'tgl_lahir_ktp': '15-12-2004',
        'jk': 'Perempuan',
        'no_hp': '081270010008',
        'email': 'bella.oktaviani@example.com',
        'kecamatan': 'Lubuk Baja',
        'kelurahan': 'Kampung Pelita',
        'alamat': 'Jl. Sriwijaya No. 29',
        'rtrw': '002/006',
        'kategori_wilayah': 'LUAR_BATAM',
        'status_dukcapil': 'TIDAK_AKTIF_PINDAH',
        'asal_sekolah': 'SMA Negeri 1 Tanjung Pinang',
        'jurusan_sekolah': 'IPS',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Riau',
        'prodi_form': 'Ilmu Komunikasi',
        'nim': '2601110077',
        'semester': 1,
        'nilai_form': 560.00,
        'kampus_db': 'Universitas Riau',
        'prodi_db': 'Ilmu Komunikasi',
        'nilai_rapor_db': 81.00,
        'skor_utbk_db': 560.00,
        'status_kelulusan_db': 'DITERIMA',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '09_gilang_hinterland_tidak_lolos',
        'skenario': 'ANOMALI AKADEMIK (Wilayah Galang HINTERLAND tapi Status Kampus TIDAK_LOLOS)',
        'expected_xai': 'Tidak Memenuhi Syarat: status kelulusan akademik TIDAK_LOLOS',
        'jalur': 'HINTERLAND',
        'nik': '2171101801050009',
        'nisn': '0059900119',
        'nama': 'Gilang Ramadhan',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-01-18',
        'tgl_lahir_ktp': '18-01-2005',
        'jk': 'Laki-laki',
        'no_hp': '081270010009',
        'email': 'gilang.ramadhan@example.com',
        'kecamatan': 'Galang',
        'kelurahan': 'Sijantung',
        'alamat': 'Jl. Trans Barelang KM 22',
        'rtrw': '001/003',
        'kategori_wilayah': 'HINTERLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 11 Batam',
        'jurusan_sekolah': 'IPS',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Maritim Raja Ali Haji',
        'prodi_form': 'Ilmu Pemerintahan',
        'nim': '2603010051',
        'semester': 1,
        'nilai_form': 79.50,
        'kampus_db': 'Universitas Maritim Raja Ali Haji',
        'prodi_db': 'Ilmu Pemerintahan',
        'nilai_rapor_db': 79.50,
        'skor_utbk_db': '',
        'status_kelulusan_db': 'TIDAK_LOLOS',
        'include_akademik': True,
        'blur_docs': [],
    },
    {
        'folder': '10_tasya_snbp_belum_sinkron',
        'skenario': 'REVIEW MANUAL (Dukcapil AKTIF tapi Belum Ada di CSV Akademik)',
        'expected_xai': 'Review Manual: status akademik Belum Sinkron Pangkalan -> Verifikator cek manual berkas kelulusan',
        'jalur': 'SNBP',
        'nik': '2171036606050010',
        'nisn': '0051010100',
        'nama': 'Tasya Kamila Putri',
        'tempat_lahir': 'Batam',
        'tgl_lahir_iso': '2005-06-26',
        'tgl_lahir_ktp': '26-06-2005',
        'jk': 'Perempuan',
        'no_hp': '081270010010',
        'email': 'tasya.putri@example.com',
        'kecamatan': 'Bengkong',
        'kelurahan': 'Bengkong Indah',
        'alamat': 'Perumahan Bengkong Harapan Blok E No. 04',
        'rtrw': '006/002',
        'kategori_wilayah': 'MAINLAND',
        'status_dukcapil': 'AKTIF',
        'asal_sekolah': 'SMA Negeri 4 Batam',
        'jurusan_sekolah': 'MIPA',
        'tahun_lulus': 2026,
        'kampus_form': 'Universitas Gadjah Mada',
        'prodi_form': 'Statistika',
        'nim': '26/551234/PA/23101',
        'semester': 1,
        'nilai_form': 92.10,
        'kampus_db': '',
        'prodi_db': '',
        'nilai_rapor_db': '',
        'skor_utbk_db': '',
        'status_kelulusan_db': '',
        'include_akademik': False,
        'blur_docs': [],
    },
]


def draw_ktp(sub, path, blur=False):
    w, h = 1000, 630
    img = Image.new('RGB', (w, h), (222, 241, 249))
    d = ImageDraw.Draw(img)

    # Bingkai e-KTP
    d.rectangle([15, 15, w - 15, h - 15], outline=(24, 92, 132), width=4)
    d.rectangle([25, 25, w - 25, 108], fill=(24, 92, 132))

    d.text((w // 2, 48), 'PROVINSI KEPULAUAN RIAU', fill=(255, 255, 255), font=fnt(FONT_BOLD, 24), anchor='mm')
    d.text((w // 2, 82), 'KOTA BATAM', fill=(230, 247, 255), font=fnt(FONT_BOLD, 22), anchor='mm')

    # Kotak foto di kanan
    px1, py1, px2, py2 = 745, 145, 955, 420
    d.rectangle([px1, py1, px2, py2], fill=(185, 28, 28), outline=(50, 50, 50), width=2)
    # Siluet sederhana
    d.ellipse([812, 185, 888, 265], fill=(242, 210, 185))
    d.pieslice([775, 275, 925, 430], start=180, end=360, fill=(30, 41, 59))
    d.text((850, 445), 'KOTA BATAM', fill=(30, 41, 59), font=fnt(FONT_BOLD, 16), anchor='mm')
    d.text((850, 470), '01-01-2026', fill=(70, 70, 70), font=fnt(FONT_REG, 14), anchor='mm')

    # Field teks jelas & terstruktur untuk Tesseract.js + Tesseract server
    d.text((42, 132), f"NIK : {sub['nik']}", fill=(10, 10, 10), font=fnt(FONT_MONO, 27))

    fields = [
        ('Nama', sub['nama'].upper()),
        ('Tempat/Tgl Lahir', f"{sub['tempat_lahir'].upper()}, {sub['tgl_lahir_ktp']}"),
        ('Jenis Kelamin', sub['jk'].upper()),
        ('Alamat', sub['alamat'].upper()),
        ('RT/RW', sub['rtrw']),
        ('Kel/Desa', sub['kelurahan'].upper()),
        ('Kecamatan', sub['kecamatan'].upper()),
        ('Agama', 'ISLAM'),
        ('Status Perkawinan', 'BELUM KAWIN'),
        ('Pekerjaan', 'PELAJAR/MAHASISWA'),
        ('Kewarganegaraan', 'WNI'),
        ('Berlaku Hingga', 'SEUMUR HIDUP'),
    ]

    y = 182
    for lbl, val in fields:
        d.text((42, y), lbl, fill=(25, 25, 25), font=fnt(FONT_BOLD, 18))
        d.text((248, y), f": {val}", fill=(10, 10, 10), font=fnt(FONT_BOLD if lbl == 'Nama' else FONT_REG, 18))
        y += 33

    if blur:
        img = img.filter(ImageFilter.GaussianBlur(radius=6.5))

    img.save(path, 'PNG')


def draw_pasfoto(sub, path, idx):
    w, h = 480, 640
    bg_color = (180, 28, 36) if idx % 2 == 1 else (25, 72, 152)
    img = Image.new('RGB', (w, h), bg_color)
    d = ImageDraw.Draw(img)

    # Siluet formal berkerah
    d.ellipse([160, 135, 320, 305], fill=(242, 206, 178))
    d.pieslice([80, 325, 400, 660], start=180, end=360, fill=(20, 24, 33))
    d.polygon([(205, 325), (275, 325), (240, 415)], fill=(255, 255, 255))
    d.text((w // 2, 590), sub['nama'].upper(), fill=(255, 255, 255), font=fnt(FONT_BOLD, 18), anchor='mm')
    img.save(path, 'PNG')


def draw_official_doc_pdf(title, subtitle, body_lines, path, blur=False, accent=(22, 101, 52)):
    w, h = 1240, 1754  # A4 at ~150 DPI
    img = Image.new('RGB', (w, h), (255, 255, 255))
    d = ImageDraw.Draw(img)

    # Kop surat resmi
    d.rectangle([60, 60, w - 60, 210], fill=(248, 250, 252), outline=accent, width=3)
    d.text((w // 2, 105), 'PEMERINTAH KOTA BATAM / INSTANSI TERKAIT', fill=accent, font=fnt(FONT_BOLD, 28), anchor='mm')
    d.text((w // 2, 148), title.upper(), fill=(15, 23, 42), font=fnt(FONT_BOLD, 30), anchor='mm')
    d.text((w // 2, 185), subtitle, fill=(71, 85, 105), font=fnt(FONT_REG, 20), anchor='mm')
    d.line([60, 230, w - 60, 230], fill=accent, width=4)

    y = 290
    for line in body_lines:
        is_heading = line.startswith('##')
        clean_line = line.lstrip('#').strip()
        if is_heading:
            y += 14
            d.text((80, y), clean_line, fill=accent, font=fnt(FONT_BOLD, 24))
            y += 42
        elif clean_line == '':
            y += 22
        else:
            d.text((80, y), clean_line, fill=(17, 24, 39), font=fnt(FONT_REG, 22))
            y += 38

    # Stempel / Tanda Tangan di bagian bawah
    d.rectangle([760, 1380, 1140, 1590], outline=accent, width=2)
    d.text((950, 1415), 'Batam, 2026', fill=(30, 41, 59), font=fnt(FONT_REG, 20), anchor='mm')
    d.text((950, 1455), 'TERVERIFIKASI RESMI', fill=accent, font=fnt(FONT_BOLD, 22), anchor='mm')
    d.text((950, 1545), 'Pejabat Berwenang / Meterai', fill=(71, 85, 105), font=fnt(FONT_REG, 18), anchor='mm')

    if blur:
        img = img.filter(ImageFilter.GaussianBlur(radius=7.5))

    img.save(path, 'PDF', resolution=150.0)


def generate_subject_documents(sub, idx):
    sub_dir = os.path.join(OUT_DIR, sub['folder'])
    os.makedirs(sub_dir, exist_ok=True)
    blur_set = set(sub.get('blur_docs', []))

    # 1. KTP & Pasfoto
    draw_ktp(sub, os.path.join(sub_dir, 'ktp.png'), blur=('ktp' in blur_set))
    draw_pasfoto(sub, os.path.join(sub_dir, 'pasfoto.png'), idx)

    # 2. Kartu Keluarga (KK)
    draw_official_doc_pdf(
        'KARTU KELUARGA (KK) KOTA BATAM',
        'Dinas Kependudukan dan Pencatatan Sipil Kota Batam',
        [
            f"Nomor KK : 217101000000{idx:04d}",
            f"Nama Kepala Keluarga : KELUARGA {sub['nama'].split()[-1].upper()}",
            f"Alamat : {sub['alamat']} RT/RW {sub['rtrw']}",
            f"Kelurahan / Kecamatan : {sub['kelurahan']}, Kec. {sub['kecamatan']}, Kota Batam",
            '',
            '## DAFTAR ANGGOTA KELUARGA',
            f"1. {sub['nama'].upper()} | NIK: {sub['nik']} | Status: ANAK | Pendidikan: MAHASISWA",
            f"2. ORANG TUA / WALI {sub['nama'].split()[-1].upper()} | Domisili: Kota Batam",
        ],
        os.path.join(sub_dir, 'kk.pdf'),
        blur=('kk' in blur_set),
    )

    # 3. Dokumen khusus per jalur
    if sub['jalur'] == 'SNBP':
        draw_official_doc_pdf(
            'REKAPITULASI NILAI RAPOR SEMESTER 1 - 5',
            f"Asal Sekolah: {sub['asal_sekolah']} ({sub['jurusan_sekolah']})",
            [
                f"Nama Siswa : {sub['nama']}",
                f"NIK / NISN : {sub['nik']} / {sub['nisn']}",
                f"Asal Sekolah : {sub['asal_sekolah']}",
                '',
                '## RINGKASAN NILAI AKADEMIK',
                f"Nilai Rata-Rata Rapor Semester 1-5 : {sub['nilai_form']:.2f}",
                'Status Legalisir Sekolah : SAH / DILEGALISIR KEPALA SEKOLAH',
            ],
            os.path.join(sub_dir, 'raport.pdf'),
        )
        draw_official_doc_pdf(
            'BUKTI PENGUMUMAN KELULUSAN SNBP',
            'Seleksi Nasional Penerimaan Mahasiswa Baru (SNPMB)',
            [
                f"Nama Peserta : {sub['nama']}",
                f"NIK / NISN : {sub['nik']} / {sub['nisn']}",
                f"Status Kelulusan : DITERIMA / LULUS SELEKSI SNBP 2026",
                f"Perguruan Tinggi : {sub['kampus_form']}",
                f"Program Studi : {sub['prodi_form']}",
            ],
            os.path.join(sub_dir, 'bukti_kelulusan_snbp.pdf'),
        )
        draw_official_doc_pdf(
            'SURAT KETERANGAN AKTIF KULIAH / REGISTRASI ULANG',
            f"{sub['kampus_form']}",
            [
                f"Nama Mahasiswa : {sub['nama']}",
                f"NIM : {sub['nim']}",
                f"Perguruan Tinggi : {sub['kampus_form']}",
                f"Program Studi : {sub['prodi_form']} (Semester {sub['semester']})",
                'Status : MAHASISWA AKTIF TERDAFTAR DI PDDIKTI',
            ],
            os.path.join(sub_dir, 'registrasi_ulang.pdf'),
        )
        draw_official_doc_pdf(
            'SERTIFIKAT PRESTASI AKADEMIK',
            'Olimpiade Sains Tingkat Kota Batam',
            [
                f"Diberikan Kepada : {sub['nama']}",
                f"Asal Sekolah : {sub['asal_sekolah']}",
                'Prestasi : Juara Bidang Akademik Tingkat Kota Batam 2025',
            ],
            os.path.join(sub_dir, 'sertifikat_prestasi.pdf'),
        )
        draw_official_doc_pdf(
            'SURAT PERNYATAAN TIDAK MENERIMA BEASISWA LAIN',
            'Syarat Administrasi Beasiswa Berprestasi Pemko Batam',
            [
                f"Saya yang bertanda tangan di bawah ini: {sub['nama']} (NIK: {sub['nik']})",
                f"Mahasiswa aktif {sub['kampus_form']} - {sub['prodi_form']}",
                'Menyatakan dengan sesungguhnya tidak sedang menerima beasiswa dari sumber lain.',
            ],
            os.path.join(sub_dir, 'surat_pernyataan.pdf'),
        )

    elif sub['jalur'] == 'SNBT':
        draw_official_doc_pdf(
            'SURAT KETERANGAN TIDAK MAMPU (SKTM)',
            f"Kelurahan {sub['kelurahan']}, Kecamatan {sub['kecamatan']}, Kota Batam",
            [
                f"Nomor Surat : 400/SKTM/{sub['kelurahan'].upper()}/2026/{idx:03d}",
                f"Nama Pemohon : {sub['nama']}",
                f"NIK : {sub['nik']}",
                f"Alamat : {sub['alamat']}, Kec. {sub['kecamatan']}, Kota Batam",
                '',
                '## KETERANGAN EKONOMI KELUARGA',
                'Yang bersangkutan benar berasal dari keluarga kurang mampu / terdaftar DTKS.',
                'Surat ini diterbitkan sebagai syarat Beasiswa Tidak Mampu (Jalur SNBT) Pemko Batam.',
            ],
            os.path.join(sub_dir, 'sktm_dtks.pdf'),
            blur=('sktm' in blur_set),
        )
        draw_official_doc_pdf(
            'KARTU TANDA PESERTA UTBK-SNBT 2026',
            'Panitia Seleksi Nasional Berdasarkan Tes (SNPMB)',
            [
                f"Nomor Peserta UTBK : 26-1410-{idx:04d}",
                f"Nama Peserta : {sub['nama']}",
                f"NIK / NISN : {sub['nik']} / {sub['nisn']}",
                f"Asal Sekolah : {sub['asal_sekolah']}",
            ],
            os.path.join(sub_dir, 'kartu_peserta_utbk.pdf'),
        )
        draw_official_doc_pdf(
            'SERTIFIKAT HASIL SKOR UTBK-SNBT 2026',
            'Kementerian Pendidikan Tinggi, Sains, dan Teknologi',
            [
                f"Nama Peserta : {sub['nama']}",
                f"NIK / NISN : {sub['nik']} / {sub['nisn']}",
                '',
                f"Skor UTBK : {sub['nilai_form']:.2f}",
                f"Nilai Rata-Rata Rapor : {sub['nilai_rapor_db'] or 84.00}",
                'Keterangan : LULUS SELEKSI UTBK-SNBT',
            ],
            os.path.join(sub_dir, 'sertifikat_utbk.pdf'),
        )
        draw_official_doc_pdf(
            'BUKTI KELULUSAN SNBT & REGISTRASI ULANG PTN',
            f"{sub['kampus_form']}",
            [
                f"Nama Mahasiswa : {sub['nama']}",
                f"NIM : {sub['nim']}",
                f"Status : DITERIMA & REGISTRASI ULANG SNBT 2026",
                f"Perguruan Tinggi : {sub['kampus_form']} - {sub['prodi_form']}",
            ],
            os.path.join(sub_dir, 'bukti_kelulusan_snbt.pdf'),
        )
        draw_official_doc_pdf(
            'IJAZAH / SURAT KETERANGAN LULUS (SKL)',
            f"{sub['asal_sekolah']}",
            [
                f"Kepala {sub['asal_sekolah']} menerangkan bahwa:",
                f"Nama : {sub['nama']} | NISN : {sub['nisn']}",
                f"Dinyatakan LULUS dari satuan pendidikan pada tahun {sub['tahun_lulus']}.",
            ],
            os.path.join(sub_dir, 'ijazah_skl.pdf'),
        )
        draw_official_doc_pdf(
            'SURAT PERNYATAAN TIDAK MENERIMA BEASISWA LAIN',
            'Syarat Administrasi Beasiswa Tidak Mampu Pemko Batam',
            [
                f"Nama : {sub['nama']} (NIK: {sub['nik']})",
                'Menyatakan tidak sedang menerima bantuan biaya pendidikan/beasiswa instansi lain.',
            ],
            os.path.join(sub_dir, 'surat_pernyataan.pdf'),
        )

    else:  # HINTERLAND
        draw_official_doc_pdf(
            'SURAT KETERANGAN DOMISILI WILAYAH HINTERLAND',
            f"Kelurahan {sub['kelurahan']}, Kecamatan {sub['kecamatan']}, Kota Batam",
            [
                f"Nomor : 470/DOM-HTL/2026/{idx:03d}",
                f"Nama : {sub['nama']}",
                f"NIK : {sub['nik']}",
                f"Alamat : {sub['alamat']}, Kel. {sub['kelurahan']}, Kec. {sub['kecamatan']}",
                'Keterangan : Benar berdomisili tetap di wilayah pulau penyangga (HINTERLAND) Kota Batam.',
            ],
            os.path.join(sub_dir, 'surat_domisili.pdf'),
        )
        draw_official_doc_pdf(
            'IJAZAH / SKL ASAL SEKOLAH HINTERLAND',
            f"{sub['asal_sekolah']}",
            [
                f"Nama Siswa : {sub['nama']} | NISN : {sub['nisn']}",
                f"Asal Sekolah : {sub['asal_sekolah']} (Wilayah Batam)",
                f"Status : LULUS Tahun {sub['tahun_lulus']}",
            ],
            os.path.join(sub_dir, 'ijazah_skl_hinterland.pdf'),
        )
        draw_official_doc_pdf(
            'RAPOR / TRANSKRIP NILAI TERAKHIR',
            f"{sub['asal_sekolah']}",
            [
                f"Nama : {sub['nama']} | NIK : {sub['nik']}",
                f"Nilai Rata-Rata Rapor : {sub['nilai_form']:.2f}",
                'Status : Sah dan sesuai transkrip nilai sekolah.',
            ],
            os.path.join(sub_dir, 'raport.pdf'),
        )
        draw_official_doc_pdf(
            'BUKTI DITERIMA KAMPUS MITRA / KTM',
            f"Kerja Sama Pemko Batam & {sub['kampus_form']}",
            [
                f"Nama Mahasiswa : {sub['nama']}",
                f"NIM : {sub['nim']}",
                f"Perguruan Tinggi Mitra : {sub['kampus_form']}",
                f"Program Studi : {sub['prodi_form']} (Semester {sub['semester']})",
                'Status : DITERIMA PROGRAM KERJA SAMA BEASISWA HINTERLAND',
            ],
            os.path.join(sub_dir, 'bukti_kuliah.pdf'),
        )
        draw_official_doc_pdf(
            'SURAT PERNYATAAN KEASLIAN DOKUMEN & BEBAS BEASISWA LAIN',
            'Syarat Administrasi Beasiswa Hinterland Pemko Batam',
            [
                f"Saya {sub['nama']} (NIK: {sub['nik']}) menyatakan seluruh dokumen asli",
                'dan tidak sedang menerima beasiswa dari instansi lain.',
            ],
            os.path.join(sub_dir, 'surat_pernyataan_hinterland.pdf'),
        )

    # Jika subjek punya dokumen blur, siapkan versi tajam di subfolder revisi_siap_upload/
    if blur_set:
        rev_dir = os.path.join(sub_dir, 'revisi_siap_upload')
        os.makedirs(rev_dir, exist_ok=True)
        if 'ktp' in blur_set:
            draw_ktp(sub, os.path.join(rev_dir, 'ktp_tajam.png'), blur=False)
        if 'kk' in blur_set:
            draw_official_doc_pdf(
                'KARTU KELUARGA (KK) KOTA BATAM',
                'Dinas Kependudukan dan Pencatatan Sipil Kota Batam',
                [
                    f"Nomor KK : 217101000000{idx:04d}",
                    f"Nama Kepala Keluarga : KELUARGA {sub['nama'].split()[-1].upper()}",
                    f"Alamat : {sub['alamat']} RT/RW {sub['rtrw']}",
                    f"Kelurahan / Kecamatan : {sub['kelurahan']}, Kec. {sub['kecamatan']}, Kota Batam",
                    f"1. {sub['nama'].upper()} | NIK: {sub['nik']} | Status: ANAK",
                ],
                os.path.join(rev_dir, 'kk_tajam.pdf'),
                blur=False,
            )
        if 'sktm' in blur_set:
            draw_official_doc_pdf(
                'SURAT KETERANGAN TIDAK MAMPU (SKTM)',
                f"Kelurahan {sub['kelurahan']}, Kecamatan {sub['kecamatan']}, Kota Batam",
                [
                    f"Nomor Surat : 400/SKTM/{sub['kelurahan'].upper()}/2026/{idx:03d}",
                    f"Nama Pemohon : {sub['nama']} (NIK: {sub['nik']})",
                    f"Alamat : {sub['alamat']}, Kec. {sub['kecamatan']}, Kota Batam",
                    'Yang bersangkutan benar berasal dari keluarga kurang mampu / terdaftar DTKS.',
                ],
                os.path.join(rev_dir, 'sktm_tajam.pdf'),
                blur=False,
            )


def write_csv_files():
    dukcapil_csv = os.path.join(OUT_DIR, 'data_dukcapil_10_subjek.csv')
    with open(dukcapil_csv, 'w', newline='', encoding='utf-8') as f:
        w = csv.writer(f)
        w.writerow([
            'nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
            'kecamatan', 'kelurahan', 'alamat_lengkap', 'status_kependudukan', 'kategori_wilayah'
        ])
        for s in SUBJECTS:
            w.writerow([
                s['nik'], s['nama'], s['tempat_lahir'], s['tgl_lahir_iso'], s['jk'],
                s['kecamatan'], s['kelurahan'], s['alamat'], s['status_dukcapil'], s['kategori_wilayah']
            ])

    akademik_csv = os.path.join(OUT_DIR, 'data_akademik_10_subjek.csv')
    with open(akademik_csv, 'w', newline='', encoding='utf-8') as f:
        w = csv.writer(f)
        w.writerow([
            'nik', 'nisn', 'nama_lengkap', 'asal_sekolah', 'jurusan_sekolah', 'tahun_lulus',
            'jalur_seleksi', 'nama_kampus_diterima', 'program_studi_diterima',
            'nilai_rata_rapor', 'skor_utbk', 'status_kelulusan'
        ])
        for s in SUBJECTS:
            if not s['include_akademik']:
                continue
            w.writerow([
                s['nik'], s['nisn'], s['nama'], s['asal_sekolah'], s['jurusan_sekolah'], s['tahun_lulus'],
                s['jalur'], s['kampus_db'], s['prodi_db'],
                s['nilai_rapor_db'], s['skor_utbk_db'], s['status_kelulusan_db']
            ])


def write_readme():
    readme_path = os.path.join(OUT_DIR, 'README_SKENARIO.md')
    lines = [
        '# Test Kit 10 Subjek Dummy - BATAM EDU-GOV AI',
        '',
        '## Urutan Pengujian yang Disarankan',
        '1. Login sebagai **Admin** (`admin@batam.go.id` / `password`) di `/pegawai/login`.',
        '2. Buka menu **Data Eksternal** -> Impor `data_dukcapil_10_subjek.csv` (target Disdukcapil) dan `data_akademik_10_subjek.csv` (target Akademik Kemdikbud).',
        '3. Daftar/Login sebagai **Pemohon** di `/login` (Google atau Email manual), lalu ajukan salah satu subjek di bawah.',
        '4. Saat di formulir, upload `ktp.png` dulu di area **Scan e-KTP OCR** agar biodata otomatis terisi! Lalu lengkapi data kampus/nilai sesuai tabel di bawah dan upload berkas dari folder subjek.',
        '5. Login sebagai **Verifikator** (`verifikator@batam.go.id` / `password`) untuk melihat skor Random Forest + Exact TreeSHAP, hasil audit OCR, & deteksi blur.',
        '6. Login sebagai **Pengambil Keputusan / Pimpinan** (`pimpinan@batam.go.id` / `password`) untuk ACC / Tolak dan memantau pengurangan sisa slot kuota.',
        '',
        '## Daftar 10 Subjek & Skenario',
        '',
        '| No | Folder | Nama & NIK | Jalur | Kampus & Prodi | NIM | Nilai/Skor Input | Skenario Uji AI |',
        '|---|---|---|---|---|---|---|---|',
    ]
    for i, s in enumerate(SUBJECTS, 1):
        lines.append(
            f"| {i:02d} | `{s['folder']}` | {s['nama']} (`{s['nik']}`) | {s['jalur']} | {s['kampus_form']} - {s['prodi_form']} | `{s['nim']}` | `{s['nilai_form']}` | {s['skenario']} |"
        )

    lines.extend([
        '',
        '## Catatan Khusus Subjek Revisi (04 & 05)',
        '- Subjek `04_dimas_snbp_foto_buram` dan `05_putri_snbt_sktm_buram` sengaja memiliki berkas buram di folder utama agar terdeteksi oleh audit blur.',
        '- Setelah Verifikator klik **Kembalikan untuk Revisi**, login kembali sebagai pemohon tersebut, buka tombol **Perbaiki Berkas Sekarang**, lalu upload dokumen tajam dari subfolder `revisi_siap_upload/`.',
    ])

    with open(readme_path, 'w', encoding='utf-8') as f:
        f.write('\n'.join(lines))


if __name__ == '__main__':
    if os.path.exists(OUT_DIR):
        shutil.rmtree(OUT_DIR)
    os.makedirs(OUT_DIR, exist_ok=True)

    for idx, s in enumerate(SUBJECTS, 1):
        generate_subject_documents(s, idx)

    write_csv_files()
    write_readme()
    print(f"Generated 10-subject dummy test kit successfully at: {OUT_DIR}")
