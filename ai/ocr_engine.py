"""
=================================================================================
BATAM EDU-GOV AI - PBLIF3-PD06
Server-Side Document OCR & Image Quality Audit Engine
Powered by Tesseract OCR (ind+eng), Poppler (pdftoppm), Pillow, and NumPy
=================================================================================
"""

import argparse
import json
import os
import re
import shutil
import subprocess
import sys
import tempfile
import numpy as np
from PIL import Image, ImageFilter, ImageOps


def find_binary(candidates):
    for cand in candidates:
        found = shutil.which(cand)
        if found:
            return found
        if os.path.isfile(cand) and os.access(cand, os.X_OK):
            return cand
    return None


TESSERACT_BIN = find_binary(['tesseract', '/usr/bin/tesseract'])
PDFTOPPM_BIN = find_binary(['pdftoppm', '/usr/bin/pdftoppm'])


def render_document_pages(file_path, tmp_dir):
    """Convert image or first 2 pages of PDF into PIL Images."""
    ext = os.path.splitext(file_path)[1].lower()
    images = []

    if ext == '.pdf':
        if not PDFTOPPM_BIN:
            return images, 'pdftoppm tidak tersedia untuk merender PDF.'
        prefix = os.path.join(tmp_dir, 'page')
        cmd = [PDFTOPPM_BIN, '-png', '-r', '160', '-f', '1', '-l', '2', file_path, prefix]
        proc = subprocess.run(cmd, capture_output=True, text=True, timeout=25)
        if proc.returncode != 0:
            return images, 'PDF tidak dapat dirender menjadi gambar.'
        rendered = sorted(
            [os.path.join(tmp_dir, f) for f in os.listdir(tmp_dir) if f.startswith('page') and f.endswith('.png')]
        )
        for p in rendered:
            try:
                with Image.open(p) as im:
                    images.append(im.convert('RGB'))
            except Exception:
                continue
        return images, None

    try:
        with Image.open(file_path) as im:
            im = ImageOps.exif_transpose(im)
            images.append(im.convert('RGB'))
        return images, None
    except Exception:
        return images, 'Berkas gambar tidak valid atau corrupt.'


def assess_image_quality(pil_image):
    """
    Hitung skor kualitas & ketajaman gambar (deteksi blur via Laplacian variance).
    """
    w, h = pil_image.size
    min_dim = min(w, h)

    # Resize ke max lebar 900px agar skala Laplacian variance konsisten
    max_side = 900
    if max(w, h) > max_side:
        scale = max_side / float(max(w, h))
        resized = pil_image.resize((max(1, int(w * scale)), max(1, int(h * scale))), Image.Resampling.BILINEAR)
    else:
        resized = pil_image

    gray = np.asarray(resized.convert('L'), dtype=np.float32)
    if gray.shape[0] < 10 or gray.shape[1] < 10:
        return {
            'quality_score': 20,
            'quality_status': 'buram',
            'blur_variance': 0.0,
            'resolution': f'{w}x{h}',
            'note': 'Resolusi gambar terlalu kecil untuk dibaca.',
        }

    # Discrete 3x3 Laplacian variance
    lap = (
        gray[:-2, 1:-1]
        + gray[2:, 1:-1]
        + gray[1:-1, :-2]
        + gray[1:-1, 2:]
        - 4.0 * gray[1:-1, 1:-1]
    )
    blur_var = float(np.var(lap))
    mean_brightness = float(np.mean(gray))
    contrast_std = float(np.std(gray))

    # Hitung skor 0..100
    if blur_var >= 180:
        sharp_score = 100.0
    elif blur_var >= 80:
        sharp_score = 78.0 + ((blur_var - 80.0) / 100.0) * 22.0
    elif blur_var >= 35:
        sharp_score = 50.0 + ((blur_var - 35.0) / 45.0) * 28.0
    else:
        sharp_score = max(15.0, (blur_var / 35.0) * 50.0)

    notes = []
    if min_dim < 320:
        sharp_score -= 22.0
        notes.append('Resolusi rendah')
    if mean_brightness < 40:
        sharp_score -= 15.0
        notes.append('Gambar terlalu gelap')
    elif mean_brightness > 246:
        sharp_score -= 12.0
        notes.append('Gambar terlalu silau/terang')
    if contrast_std < 12 and blur_var < 120:
        sharp_score -= 15.0
        notes.append('Kontras teks rendah')

    final_score = int(round(max(10.0, min(100.0, sharp_score))))
    if final_score >= 75:
        status = 'baik'
        summary_note = 'Dokumen tajam dan jelas terbaca.'
    elif final_score >= 52:
        status = 'cukup'
        summary_note = 'Kualitas cukup, disarankan cek visual petugas.'
    else:
        status = 'buram'
        summary_note = 'Dokumen terdeteksi buram / kurang jelas (' + (', '.join(notes) if notes else f'blur variance {blur_var:.1f}') + ').'

    return {
        'quality_score': final_score,
        'quality_status': status,
        'blur_variance': round(blur_var, 2),
        'resolution': f'{w}x{h}',
        'brightness': round(mean_brightness, 1),
        'contrast': round(contrast_std, 1),
        'note': summary_note,
    }


def preprocess_ktp_body(pil_image):
    """
    Preprocessing khusus e-KTP asli Indonesia:
    1. Crop area teks kiri (73% lebar) untuk menghindari gangguan pasfoto & tanda tangan.
    2. Ambil kanal Biru (Blue) agar pola guilloche & watermark biru/cyan memudar.
    3. Upscale 2x bicubic + normalisasi pencahayaan lokal + soft contrast stretch.
    """
    w, h = pil_image.size
    crop_w = max(1, int(w * 0.74))
    crop = pil_image.convert('RGB').crop((0, 0, crop_w, h))
    b_chan = np.asarray(crop, dtype=np.float32)[:, :, 2]
    b_im = Image.fromarray(np.clip(b_chan, 0, 255).astype(np.uint8))
    up = b_im.resize((crop_w * 2, h * 2), Image.Resampling.BICUBIC)

    u_arr = np.asarray(up, dtype=np.float32)
    bg = np.asarray(up.filter(ImageFilter.BoxBlur(25)), dtype=np.float32) + 1e-5
    norm = np.clip((u_arr / bg) * 235.0, 0, 255)
    soft = np.where(norm > 202, 255.0, np.clip((norm - 55.0) * (255.0 / 147.0), 0, 255)).astype(np.uint8)
    return Image.fromarray(soft)


def preprocess_ktp_nik_strip(pil_image):
    """Crop khusus pita NIK e-KTP (y=10%..25%, x=14%..74%), upscale 3x & normalisasi background."""
    w, h = pil_image.size
    nik_crop = pil_image.convert('RGB').crop((int(w * 0.14), int(h * 0.10), int(w * 0.74), int(h * 0.25)))
    b_chan = np.asarray(nik_crop, dtype=np.float32)[:, :, 2]
    nim = Image.fromarray(np.clip(b_chan, 0, 255).astype(np.uint8)).resize(
        (max(1, nik_crop.width * 3), max(1, nik_crop.height * 3)), Image.Resampling.BICUBIC
    )
    n_arr = np.asarray(nim, dtype=np.float32)
    n_bg = np.asarray(nim.filter(ImageFilter.BoxBlur(30)), dtype=np.float32) + 1e-5
    n_norm = np.clip((n_arr / n_bg) * 235.0, 0, 255)
    n_soft = np.where(n_norm > 182, 255.0, np.clip((n_norm - 50.0) * (255.0 / 132.0), 0, 255)).astype(np.uint8)
    return Image.fromarray(n_soft)


def run_tesseract_on_image(pil_image, tmp_dir, idx, ocr_type='none'):
    """Jalankan binary Tesseract OCR dengan preprocessing adaptif sesuai jenis dokumen."""
    if not TESSERACT_BIN:
        return ''

    if ocr_type == 'ktp':
        body_im = preprocess_ktp_body(pil_image)
        body_path = os.path.join(tmp_dir, f'ocr_ktp_body_{idx}.png')
        body_im.save(body_path)

        body_text = ''
        for lang in ('ind+eng', 'eng'):
            try:
                proc = subprocess.run(
                    [TESSERACT_BIN, body_path, 'stdout', '-l', lang, '--psm', '6'],
                    capture_output=True, text=True, timeout=20,
                )
                if proc.returncode == 0 and proc.stdout:
                    body_text = proc.stdout
                    break
            except Exception:
                continue

        # Pass 2 fokus pita NIK (angka saja)
        nik_im = preprocess_ktp_nik_strip(pil_image)
        nik_path = os.path.join(tmp_dir, f'ocr_ktp_nik_{idx}.png')
        nik_im.save(nik_path)
        try:
            proc_nik = subprocess.run(
                [TESSERACT_BIN, nik_path, 'stdout', '-l', 'eng', '--psm', '7', '-c', 'tessedit_char_whitelist=0123456789'],
                capture_output=True, text=True, timeout=15,
            )
            nik_digits = re.sub(r'[^0-9]', '', proc_nik.stdout or '')
            if len(nik_digits) >= 12:
                body_text = f"NIK_STRIP : {nik_digits}\n" + body_text
        except Exception:
            pass

        return body_text

    # Auto-contrast & grayscale untuk dokumen non-KTP
    pre = ImageOps.autocontrast(pil_image.convert('L'), cutoff=1)
    img_path = os.path.join(tmp_dir, f'ocr_in_{idx}.png')
    pre.save(img_path)

    for lang in ('ind+eng', 'eng'):
        try:
            proc = subprocess.run(
                [TESSERACT_BIN, img_path, 'stdout', '-l', lang, '--psm', '6'],
                capture_output=True,
                text=True,
                timeout=20,
            )
            if proc.returncode == 0:
                return proc.stdout or ''
        except Exception:
            continue

    return ''


def extract_entities(raw_text, ocr_type, applicant):
    """Ekstrak NIK, nama, nilai, dan kata kunci sesuai jenis dokumen."""
    upper_text = (raw_text or '').upper()
    clean_digits_text = (
        upper_text.replace('O', '0').replace('I', '1').replace('L', '1')
    )

    nik_target = re.sub(r'[^0-9]', '', str(applicant.get('nik') or ''))
    nama_target = str(applicant.get('nama_lengkap') or '').strip()
    kecamatan_target = str(applicant.get('kecamatan') or '').strip()

    # Cari semua kandidat angka 12-16 digit
    nik_candidates = re.findall(r'\b\d{12,16}\b', clean_digits_text)
    nik_found = None
    nik_match = None

    if nik_target and nik_target in clean_digits_text:
        nik_found = nik_target
        nik_match = True
    elif nik_candidates:
        nik_found = nik_candidates[0]
        if nik_target:
            nik_match = nik_found == nik_target

    # Cek token nama pemohon di teks OCR
    name_tokens = [t for t in re.split(r'\s+', nama_target.upper()) if len(t) >= 3]
    matched_tokens = [t for t in name_tokens if t in upper_text]
    name_token_ratio = (len(matched_tokens) / len(name_tokens)) if name_tokens else 0.0

    # Ekstrak angka nilai (rapor / IPK / UTBK)
    detected_score = None
    if ocr_type in ('raport', 'utbk'):
        labeled = re.search(
            r'(?:RATA[\s\-]*RATA|RERATA|IPK|SKOR\s*UTBK|NILAI\s*AKHIR|SKOR\s*TOTAL)\s*[:=\.\-]?\s*([0-9]{1,3}(?:[\.,][0-9]{1,2})?)',
            upper_text,
        )
        if labeled:
            try:
                val = float(labeled.group(1).replace(',', '.'))
                if 0 < val <= 1000:
                    detected_score = round(val, 2)
            except Exception:
                pass
        if detected_score is None and ocr_type == 'raport':
            m_rapor = re.search(r'\b([789][0-9][\.,][0-9]{1,2}|[234][\.,][0-9]{2})\b', upper_text)
            if m_rapor:
                try:
                    detected_score = round(float(m_rapor.group(1).replace(',', '.')), 2)
                except Exception:
                    pass
        elif detected_score is None and ocr_type == 'utbk':
            m_utbk = re.search(r'\b([4-8][0-9]{2}(?:[\.,][0-9]{1,2})?)\b', upper_text)
            if m_utbk:
                try:
                    detected_score = round(float(m_utbk.group(1).replace(',', '.')), 2)
                except Exception:
                    pass

    # Keyword spesifik per jenis dokumen
    keyword_map = {
        'ktp': ['NIK', 'PROVINSI', 'BATAM', 'NAMA', 'ALAMAT'],
        'kk': ['KARTU KELUARGA', 'KEPALA KELUARGA', 'NIK', 'BATAM'],
        'raport': ['RAPOR', 'NILAI', 'SEMESTER', 'SEKOLAH'],
        'utbk': ['UTBK', 'SNBT', 'SNPMB', 'SKOR', 'NILAI'],
        'utbk_kartu': ['UTBK', 'SNBT', 'PESERTA', 'NOMOR'],
        'sktm': ['TIDAK MAMPU', 'SKTM', 'DTKS', 'PENGHASILAN', 'GAJI', 'KELURAHAN', 'MISKIN'],
        'domisili': ['DOMISILI', 'KELURAHAN', 'KECAMATAN', 'BELAKANG PADANG', 'GALANG', 'BULANG'],
        'kelulusan': ['LULUS', 'DITERIMA', 'SNBP', 'SNBT', 'SELEKSI', 'PTN'],
        'kampus': ['KULIAH', 'MAHASISWA', 'POLIBATAM', 'POLITEKNIK', 'ITS', 'UMRAH', 'UNIVERSITAS', 'AKTIF'],
        'ijazah': ['IJAZAH', 'LULUS', 'SEKOLAH', 'KEPALA'],
        'pernyataan': ['PERNYATAAN', 'BEASISWA', 'MENERIMA', 'MENYATAKAN'],
        'prestasi': ['SERTIFIKAT', 'PIAGAM', 'JUARA', 'PRESTASI'],
    }
    expected_keywords = keyword_map.get(ocr_type, [])
    found_keywords = [kw for kw in expected_keywords if kw in upper_text]
    keyword_ratio = (len(found_keywords) / len(expected_keywords)) if expected_keywords else 0.0

    kecamatan_match = bool(kecamatan_target and kecamatan_target.upper() in upper_text)

    return {
        'nik_found': nik_found,
        'nik_match': nik_match,
        'name_token_ratio': round(name_token_ratio, 3),
        'matched_name_tokens': matched_tokens,
        'detected_score': detected_score,
        'found_keywords': found_keywords,
        'keyword_ratio': round(keyword_ratio, 3),
        'kecamatan_match': kecamatan_match,
        'char_count': len((raw_text or '').strip()),
    }


def analyze_manifest(manifest):
    documents = manifest.get('documents', [])
    applicant = manifest.get('applicant', {})

    doc_results = []
    quality_scores = []
    blurry_docs = []

    ktp_nik_match = None
    best_name_ratio = 0.0
    keyword_ratios = []
    detected_academic_scores = []

    for doc in documents:
        field = doc.get('field', '')
        label = doc.get('label', field)
        ocr_type = doc.get('ocr_type', 'none')
        path = doc.get('path', '')

        if not path or not os.path.isfile(path):
            doc_results.append({
                'field': field,
                'label': label,
                'ocr_type': ocr_type,
                'readable': False,
                'quality_score': 0,
                'quality_status': 'tidak_ada',
                'note': 'File tidak ditemukan di penyimpanan.',
                'extracted': {},
                'raw_excerpt': '',
            })
            continue

        with tempfile.TemporaryDirectory() as tmp_dir:
            pages, err = render_document_pages(path, tmp_dir)
            if err or not pages:
                doc_results.append({
                    'field': field,
                    'label': label,
                    'ocr_type': ocr_type,
                    'readable': False,
                    'quality_score': 45,
                    'quality_status': 'tidak_terbaca',
                    'note': err or 'Dokumen tidak dapat dirender.',
                    'extracted': {},
                    'raw_excerpt': '',
                })
                continue

            page_qualities = [assess_image_quality(im) for im in pages]
            avg_q = int(round(sum(q['quality_score'] for q in page_qualities) / len(page_qualities)))
            primary_q = page_qualities[0]
            primary_q['quality_score'] = avg_q
            if avg_q >= 75:
                primary_q['quality_status'] = 'baik'
            elif avg_q >= 52:
                primary_q['quality_status'] = 'cukup'
            else:
                primary_q['quality_status'] = 'buram'

            quality_scores.append(avg_q)
            if primary_q['quality_status'] == 'buram':
                blurry_docs.append(label)

            raw_text = ''
            extracted = {}
            if ocr_type != 'none':
                texts = [run_tesseract_on_image(im, tmp_dir, idx, ocr_type=ocr_type) for idx, im in enumerate(pages)]
                raw_text = '\n'.join([t.strip() for t in texts if t and t.strip()])
                extracted = extract_entities(raw_text, ocr_type, applicant)

                if ocr_type == 'ktp' and extracted.get('nik_match') is not None:
                    ktp_nik_match = extracted['nik_match']
                if extracted.get('name_token_ratio', 0.0) > best_name_ratio:
                    best_name_ratio = extracted['name_token_ratio']
                if ocr_type in ('kk', 'sktm', 'domisili', 'kelulusan', 'kampus', 'raport', 'utbk', 'ktp', 'pernyataan'):
                    if extracted.get('char_count', 0) >= 15:
                        keyword_ratios.append(extracted.get('keyword_ratio', 0.0))
                if extracted.get('detected_score') is not None:
                    detected_academic_scores.append({
                        'field': field,
                        'label': label,
                        'score': extracted['detected_score'],
                    })

            doc_results.append({
                'field': field,
                'label': label,
                'ocr_type': ocr_type,
                'readable': True,
                'quality_score': avg_q,
                'quality_status': primary_q['quality_status'],
                'blur_variance': primary_q.get('blur_variance'),
                'resolution': primary_q.get('resolution'),
                'note': primary_q.get('note'),
                'extracted': extracted,
                'raw_excerpt': raw_text[:600],
            })

    avg_quality = int(round(sum(quality_scores) / len(quality_scores))) if quality_scores else 75

    # Hitung konsistensi OCR keseluruhan (0.0 - 1.0)
    consistency_signals = []
    if ktp_nik_match is True:
        consistency_signals.append(1.0)
    elif ktp_nik_match is False:
        consistency_signals.append(0.1)

    if best_name_ratio > 0:
        consistency_signals.append(best_name_ratio)

    if keyword_ratios:
        consistency_signals.append(sum(keyword_ratios) / len(keyword_ratios))

    # Cek kesesuaian nilai rapor/UTBK bila terdeteksi OCR
    ipk_input = applicant.get('ipk_nilai')
    score_match_ratio = None
    if detected_academic_scores and ipk_input is not None:
        try:
            target_val = float(ipk_input)
            diffs = [abs(target_val - d['score']) for d in detected_academic_scores]
            min_diff = min(diffs)
            score_match_ratio = 1.0 if min_diff <= 1.0 else (0.6 if min_diff <= 5.0 else 0.15)
            consistency_signals.append(score_match_ratio)
        except Exception:
            pass

    ocr_consistency = round(sum(consistency_signals) / len(consistency_signals), 3) if consistency_signals else 0.65

    return {
        'status': 'success',
        'engine': 'Tesseract OCR (ind+eng) + Laplacian Quality Audit',
        'avg_quality_score': avg_quality,
        'blurry_documents': blurry_docs,
        'ocr_consistency': ocr_consistency,
        'ktp_nik_match': ktp_nik_match,
        'best_name_token_ratio': round(best_name_ratio, 3),
        'detected_academic_scores': detected_academic_scores,
        'score_match_ratio': score_match_ratio,
        'documents': doc_results,
    }


if __name__ == '__main__':
    try:
        parser = argparse.ArgumentParser(description='Server-side Document OCR & Quality Audit')
        parser.add_argument('--file', required=True, help='Path to JSON manifest')
        args = parser.parse_args()

        with open(args.file, 'r', encoding='utf-8') as f:
            manifest = json.load(f)

        result = analyze_manifest(manifest)
        print(json.dumps(result))
    except Exception as e:
        print(json.dumps({'status': 'error', 'message': str(e)}))
        sys.exit(1)
