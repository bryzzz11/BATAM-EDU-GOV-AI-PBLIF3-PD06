"""
=================================================================================
BATAM EDU-GOV AI - PBLIF3-PD06
Explainable AI (xAI) Scholarship Eligibility & Verification Engine
Model: Scikit-Learn Random Forest Classifier + Exact TreeSHAP Local Explainer
=================================================================================
"""

import json
import os
import pickle
import sys
import numpy as np
from sklearn.ensemble import RandomForestClassifier

MODEL_CACHE_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'model_cache')
MODEL_CACHE_PATH = os.path.join(MODEL_CACHE_DIR, 'xai_rf_model.pkl')
MODEL_VERSION = '2.1'  # v2.1: hardened single-disqualifier cases (nonaktif, domisili, tidak lulus, blur)


FEATURE_NAMES = [
    "Validitas NIK e-KTP (SIAK)",
    "Status Kependudukan Aktif",
    "Kesesuaian Nama Lengkap",
    "Verifikasi Domisili & Wilayah Batam",
    "Verifikasi Kelulusan Kampus (PDDIKTI/SNPMB)",
    "Indeks Prestasi / Skor Akademik",
    "Akurasi Nilai vs Pangkalan Sekolah",
    "Konsistensi Hasil OCR Dokumen",
    "Kualitas Visual Dokumen (Bebas Blur)",
    "Pemenuhan Syarat Khusus Jalur",
]


def get_training_data():
    """
    Dataset latih representatif untuk klasifikasi kelayakan 3 program beasiswa Pemko Batam:
    - Beasiswa Berprestasi (SNBP)
    - Beasiswa Tidak Mampu (SNBT)
    - Beasiswa Hinterland
    """
    np.random.seed(42)
    rows = []
    labels = []

    # 1. Lolos Prima (lengkap, data cocok, dokumen tajam, OCR cocok)
    for _ in range(55):
        rows.append([
            1.0,
            1.0,
            round(float(np.random.uniform(0.90, 1.0)), 3),
            1.0,
            1.0,
            round(float(np.random.uniform(0.78, 0.99)), 3),
            round(float(np.random.uniform(0.0, 0.3)), 2),
            round(float(np.random.uniform(0.82, 1.0)), 3),
            round(float(np.random.uniform(0.75, 1.0)), 3),
            1.0,
        ])
        labels.append(1)

    # 2. Lolos Borderline / Afirmasi (nilai cukup, sedikit typo nama, kualitas dokumen cukup)
    for _ in range(35):
        rows.append([
            1.0,
            1.0,
            round(float(np.random.uniform(0.82, 0.95)), 3),
            1.0,
            1.0,
            round(float(np.random.uniform(0.68, 0.84)), 3),
            round(float(np.random.uniform(0.0, 0.7)), 2),
            round(float(np.random.uniform(0.65, 0.88)), 3),
            round(float(np.random.uniform(0.62, 0.85)), 3),
            round(float(np.random.choice([0.85, 1.0])), 2),
        ])
        labels.append(1)

    # 3. Gagal Dukcapil (NIK tidak terdaftar ATAU status kependudukan NONAKTIF meski dokumen lain bagus)
    for _ in range(45):
        nik = float(np.random.choice([0.0, 1.0], p=[0.4, 0.6]))
        rows.append([
            nik,
            0.0,
            round(float(np.random.uniform(0.25, 1.0)), 3),
            float(np.random.choice([0.0, 0.5, 1.0], p=[0.4, 0.2, 0.4])),
            float(np.random.choice([0.0, 1.0], p=[0.3, 0.7])),
            round(float(np.random.uniform(0.65, 0.95)), 3),
            round(float(np.random.uniform(0.0, 1.5)), 2),
            round(float(np.random.uniform(0.45, 1.0)), 3),
            round(float(np.random.uniform(0.70, 1.0)), 3),
            1.0,
        ])
        labels.append(0)

    # 4. Gagal Domisili (bukan warga hinterland di jalur hinterland atau luar Batam meski dokumen bagus)
    for _ in range(35):
        rows.append([
            1.0,
            1.0,
            round(float(np.random.uniform(0.85, 1.0)), 3),
            0.0,
            1.0,
            round(float(np.random.uniform(0.75, 0.96)), 3),
            round(float(np.random.uniform(0.0, 0.5)), 2),
            round(float(np.random.uniform(0.75, 1.0)), 3),
            round(float(np.random.uniform(0.75, 1.0)), 3),
            float(np.random.choice([0.5, 1.0])),
        ])
        labels.append(0)

    # 5. Gagal Akademik / Nilai Manipulasi / Tidak Diterima
    for _ in range(45):
        is_manip = bool(np.random.choice([True, False]))
        rows.append([
            1.0,
            1.0,
            round(float(np.random.uniform(0.85, 1.0)), 3),
            1.0,
            0.0 if not is_manip else 1.0,
            round(float(np.random.uniform(0.45, 0.88) if not is_manip else np.random.uniform(0.82, 0.98)), 3),
            round(float(np.random.uniform(2.5, 15.0) if is_manip else np.random.uniform(0.0, 0.8)), 2),
            round(float(np.random.uniform(0.55, 1.0)), 3),
            round(float(np.random.uniform(0.75, 1.0)), 3),
            1.0,
        ])
        labels.append(0)

    # 6. Gagal Kualitas Dokumen Blur / OCR Tidak Konsisten / Syarat Jalur Kurang
    for _ in range(40):
        rows.append([
            1.0,
            1.0,
            round(float(np.random.uniform(0.85, 1.0)), 3),
            1.0,
            1.0,
            round(float(np.random.uniform(0.75, 0.94)), 3),
            round(float(np.random.uniform(0.0, 0.5)), 2),
            round(float(np.random.uniform(0.35, 0.95)), 3),
            round(float(np.random.uniform(0.15, 0.52)), 3),
            round(float(np.random.choice([0.4, 1.0])), 2),
        ])
        labels.append(0)

    return np.array(rows, dtype=np.float64), np.array(labels, dtype=np.int64)


def load_or_train_model():
    if os.path.exists(MODEL_CACHE_PATH):
        try:
            with open(MODEL_CACHE_PATH, 'rb') as f:
                cached = pickle.load(f)
            if isinstance(cached, dict) and cached.get('version') == MODEL_VERSION:
                return cached['model']
        except Exception:
            pass

    X_train, y_train = get_training_data()
    model = RandomForestClassifier(n_estimators=45, random_state=42, max_depth=5)
    model.fit(X_train, y_train)

    os.makedirs(MODEL_CACHE_DIR, exist_ok=True)
    try:
        with open(MODEL_CACHE_PATH, 'wb') as f:
            pickle.dump({'version': MODEL_VERSION, 'model': model}, f)
    except Exception:
        pass

    return model


# ==============================================================================
# Exact TreeSHAP Implementation (Lundberg et al., Algorithm 2) for Decision Trees
# ==============================================================================
def _extend_path(unique_path, unique_depth, zero_fraction, one_fraction, feature_index):
    path = [dict(p) for p in unique_path]
    path.append({
        'feature_index': feature_index,
        'zero_fraction': zero_fraction,
        'one_fraction': one_fraction,
        'pweight': 1.0 if unique_depth == 0 else 0.0,
    })
    for i in range(unique_depth - 1, -1, -1):
        path[i + 1]['pweight'] += one_fraction * path[i]['pweight'] * (i + 1) / (unique_depth + 1)
        path[i]['pweight'] = zero_fraction * path[i]['pweight'] * (unique_depth - i) / (unique_depth + 1)
    return path


def _unwind_path(unique_path, unique_depth, path_index):
    path = [dict(p) for p in unique_path]
    one_fraction = path[path_index]['one_fraction']
    zero_fraction = path[path_index]['zero_fraction']
    next_one_portion = path[unique_depth]['pweight']

    for i in range(unique_depth - 1, -1, -1):
        if one_fraction != 0:
            tmp = path[i]['pweight']
            path[i]['pweight'] = next_one_portion * (unique_depth + 1) / ((i + 1) * one_fraction)
            next_one_portion = tmp - path[i]['pweight'] * zero_fraction * (unique_depth - i) / (unique_depth + 1)
        else:
            path[i]['pweight'] = (path[i]['pweight'] * (unique_depth + 1)) / (zero_fraction * (unique_depth - i))

    for i in range(path_index, unique_depth):
        path[i]['feature_index'] = path[i + 1]['feature_index']
        path[i]['zero_fraction'] = path[i + 1]['zero_fraction']
        path[i]['one_fraction'] = path[i + 1]['one_fraction']

    path.pop()
    return path


def _unwound_path_sum(unique_path, unique_depth, path_index):
    one_fraction = unique_path[path_index]['one_fraction']
    zero_fraction = unique_path[path_index]['zero_fraction']
    next_one_portion = unique_path[unique_depth]['pweight']
    total = 0.0

    for i in range(unique_depth - 1, -1, -1):
        if one_fraction != 0:
            tmp = next_one_portion * (unique_depth + 1) / ((i + 1) * one_fraction)
            total += tmp
            next_one_portion = unique_path[i]['pweight'] - tmp * zero_fraction * (unique_depth - i) / (unique_depth + 1)
        else:
            total += (unique_path[i]['pweight'] * (unique_depth + 1)) / (zero_fraction * (unique_depth - i))

    return total


def _tree_shap_recursive(tree, x, node_idx, unique_depth, parent_unique_path,
                         parent_zero_fraction, parent_one_fraction, parent_feature_index, phi):
    unique_path = _extend_path(
        parent_unique_path, unique_depth, parent_zero_fraction, parent_one_fraction, parent_feature_index
    )

    left = tree.children_left[node_idx]
    right = tree.children_right[node_idx]

    # Leaf node
    if left == right:
        counts = tree.value[node_idx][0]
        leaf_prob = float(counts[1] / np.sum(counts)) if len(counts) > 1 and np.sum(counts) > 0 else float(counts[0])
        for i in range(1, unique_depth + 1):
            w = _unwound_path_sum(unique_path, unique_depth, i)
            f_idx = unique_path[i]['feature_index']
            phi[f_idx] += w * (unique_path[i]['one_fraction'] - unique_path[i]['zero_fraction']) * leaf_prob
        return

    split_feature = int(tree.feature[node_idx])
    threshold = float(tree.threshold[node_idx])
    hot_child = left if x[split_feature] <= threshold else right
    cold_child = right if hot_child == left else left

    w_node = float(tree.weighted_n_node_samples[node_idx])
    w_hot = float(tree.weighted_n_node_samples[hot_child])
    w_cold = float(tree.weighted_n_node_samples[cold_child])

    incoming_zero = 1.0
    incoming_one = 1.0
    path_index = 0
    for k in range(1, unique_depth + 1):
        if unique_path[k]['feature_index'] == split_feature:
            path_index = k
            break

    if path_index != 0:
        incoming_zero = unique_path[path_index]['zero_fraction']
        incoming_one = unique_path[path_index]['one_fraction']
        unique_path = _unwind_path(unique_path, unique_depth, path_index)
        unique_depth -= 1

    _tree_shap_recursive(
        tree, x, hot_child, unique_depth + 1, unique_path,
        incoming_zero * (w_hot / w_node), incoming_one, split_feature, phi
    )
    _tree_shap_recursive(
        tree, x, cold_child, unique_depth + 1, unique_path,
        incoming_zero * (w_cold / w_node), 0.0, split_feature, phi
    )


def compute_forest_treeshap(model, x_row):
    """Hitung rata-rata Exact TreeSHAP dari seluruh estimator RandomForestClassifier."""
    n_features = len(x_row)
    total_phi = np.zeros(n_features, dtype=np.float64)
    expected_values = []

    for estimator in model.estimators_:
        tree = estimator.tree_
        phi = np.zeros(n_features, dtype=np.float64)
        _tree_shap_recursive(tree, x_row, 0, 0, [], 1.0, 1.0, -1, phi)
        total_phi += phi

        root_counts = tree.value[0][0]
        root_prob = float(root_counts[1] / np.sum(root_counts)) if len(root_counts) > 1 else float(root_counts[0])
        expected_values.append(root_prob)

    n_trees = float(len(model.estimators_))
    avg_phi = total_phi / n_trees
    base_value = float(sum(expected_values) / n_trees)
    return base_value, avg_phi


def calculate_name_similarity(name1, name2):
    if not name1 or not name2:
        return 0.0
    s1 = name1.strip().lower()
    s2 = name2.strip().lower()
    if s1 == s2:
        return 1.0

    set1 = set(s1.split())
    set2 = set(s2.split())
    intersection = len(set1.intersection(set2))
    union = len(set1.union(set2))
    jaccard = intersection / union if union > 0 else 0.0

    if s1 in s2 or s2 in s1:
        return max(jaccard, 0.85)

    return max(jaccard, 0.5) if intersection > 0 else 0.2


def describe_local_feature(idx, val, shap_pct):
    direction = "menaikkan" if shap_pct > 0.2 else ("menurunkan" if shap_pct < -0.2 else "netral terhadap")
    delta_str = f"{shap_pct:+.1f}% poin"

    if idx == 0:
        return f"NIK {'terdaftar' if val >= 0.8 else 'tidak ditemukan'} di SIAK Dukcapil ({direction} skor {delta_str})."
    if idx == 1:
        return f"Status kependudukan {'AKTIF' if val >= 0.8 else 'TIDAK AKTIF/belum terindeks'} ({direction} skor {delta_str})."
    if idx == 2:
        return f"Kemiripan nama pemohon vs Dukcapil sebesar {round(val * 100)}% ({direction} skor {delta_str})."
    if idx == 3:
        return f"Validasi wilayah domisili {'memenuhi syarat jalur' if val >= 0.8 else 'tidak sesuai wilayah jalur'} ({direction} skor {delta_str})."
    if idx == 4:
        return f"Status penerimaan PTN/Kampus Mitra {'terkonfirmasi DITERIMA' if val >= 0.8 else 'belum sinkron atau tidak lolos'} ({direction} skor {delta_str})."
    if idx == 5:
        return f"Capaian nilai akademik ternormalisasi {round(val * 100)}% ({direction} skor {delta_str})."
    if idx == 6:
        return f"Selisih nilai formulir vs pangkalan sekolah {val:.2f} poin ({direction} skor {delta_str})."
    if idx == 7:
        return f"Kecocokan teks OCR dokumen vs data formulir {round(val * 100)}% ({direction} skor {delta_str})."
    if idx == 8:
        return f"Ketajaman & keterbacaan visual dokumen {round(val * 100)}% ({direction} skor {delta_str})."
    return f"Kelengkapan berkas khusus jalur {round(val * 100)}% ({direction} skor {delta_str})."


def run_xai_analysis(payload):
    pengajuan = payload.get('pengajuan', {})
    dukcapil = payload.get('dukcapil')
    akademik = payload.get('akademik')
    ocr_audit = payload.get('ocr_audit') or {}

    # 1. Ekstraksi 10 Fitur
    nik_valid = 1.0 if dukcapil else 0.0
    dukcapil_aktif = 1.0 if (dukcapil and dukcapil.get('status_kependudukan') == 'AKTIF') else 0.0

    nama_pemohon = pengajuan.get('nama_lengkap', '')
    nama_dukcapil = dukcapil.get('nama_lengkap', '') if dukcapil else ''
    nama_sim = calculate_name_similarity(nama_pemohon, nama_dukcapil)

    jalur = (pengajuan.get('jalur') or '').upper()
    is_hinterland = jalur == 'HINTERLAND'
    kategori_wilayah = (dukcapil.get('kategori_wilayah', '') if dukcapil else '').upper()

    if is_hinterland:
        domisili_valid = 1.0 if kategori_wilayah == 'HINTERLAND' else 0.0
    else:
        domisili_valid = 1.0 if dukcapil else 0.5

    status_kampus = 1.0 if (akademik and akademik.get('status_kelulusan') == 'DITERIMA') else (
        0.0 if (akademik and akademik.get('status_kelulusan') == 'TIDAK_LOLOS') else 0.5
    )

    nilai_pemohon = float(pengajuan.get('ipk_nilai') or 0.0)
    if nilai_pemohon > 100.0:
        # Skala UTBK (~300 - 1000)
        nilai_norm = min(1.0, max(0.0, nilai_pemohon / 850.0))
    elif nilai_pemohon > 4.0:
        nilai_norm = min(1.0, max(0.0, nilai_pemohon / 100.0))
    else:
        nilai_norm = min(1.0, max(0.0, nilai_pemohon / 4.0))

    if akademik and akademik.get('nilai_rata_rapor') is not None:
        nilai_sistem = float(akademik.get('nilai_rata_rapor'))
        selisih_nilai = abs(nilai_pemohon - nilai_sistem) if nilai_pemohon <= 100.0 else 0.0
    else:
        selisih_nilai = 0.0

    ocr_consistency = float(ocr_audit.get('ocr_consistency') if ocr_audit.get('ocr_consistency') is not None else 0.70)
    avg_q = float(ocr_audit.get('avg_quality_score') if ocr_audit.get('avg_quality_score') is not None else 75.0)
    blurry_docs = ocr_audit.get('blurry_documents') or []
    dokumen_quality = min(1.0, max(0.0, avg_q / 100.0))
    if blurry_docs:
        dokumen_quality = min(dokumen_quality, 0.45)
    syarat_khusus = float(pengajuan.get('syarat_khusus_score') if pengajuan.get('syarat_khusus_score') is not None else 1.0)

    x_row = np.array([
        nik_valid,
        dukcapil_aktif,
        nama_sim,
        domisili_valid,
        status_kampus,
        nilai_norm,
        selisih_nilai,
        ocr_consistency,
        dokumen_quality,
        syarat_khusus,
    ], dtype=np.float64)

    # 2. Prediksi Random Forest
    model = load_or_train_model()
    prediction_proba = model.predict_proba(x_row.reshape(1, -1))[0]
    proba_lolos = float(prediction_proba[1]) if len(prediction_proba) > 1 else float(prediction_proba[0])
    skor_total = int(round(proba_lolos * 100))

    # 3. Exact TreeSHAP Local Attribution
    base_value, shap_vals = compute_forest_treeshap(model, x_row)
    base_pct = round(base_value * 100.0, 2)
    shap_pcts = [float(s * 100.0) for s in shap_vals]
    total_abs_shap = sum(abs(s) for s in shap_pcts) or 1.0

    contributions = []
    for i, name in enumerate(FEATURE_NAMES):
        val = float(x_row[i])
        s_pct = round(shap_pcts[i], 2)
        abs_share = round((abs(s_pct) / total_abs_shap) * 100.0, 1)

        if s_pct >= 0.5:
            arah = 'positif'
        elif s_pct <= -0.5:
            arah = 'negatif'
        else:
            arah = 'netral'

        status = 'valid'
        if i in [0, 1, 3, 4] and val < 0.8:
            status = 'warning' if val > 0 else 'danger'
        elif i == 6 and val > 1.0:
            status = 'warning' if val <= 2.5 else 'danger'
        elif i in [7, 8, 9] and val < 0.55:
            status = 'danger'
        elif i in [7, 8, 9] and val < 0.72:
            status = 'warning'
        elif s_pct <= -4.0:
            status = 'warning'

        contributions.append({
            'fitur': name,
            'shap_value': s_pct,
            'bobot_kontribusi': abs_share,
            'arah': arah,
            'status': status,
            'nilai_input': round(val, 3),
            'penjelasan_lokal': describe_local_feature(i, val, s_pct),
        })

    contributions.sort(key=lambda x: abs(x['shap_value']), reverse=True)

    # Ringkasan alasan berbasis SHAP teratas
    top_pos = [c['fitur'] for c in contributions if c['shap_value'] > 0.5][:2]
    top_neg = [c['fitur'] for c in contributions if c['shap_value'] < -0.5][:2]

    # 4. Rekomendasi & Narasi xAI
    if skor_total >= 80:
        rekomendasi = 'DIREKOMENDASIKAN_LOLOS'
        badge_color = 'green'
        pendorong = ', '.join(top_pos) if top_pos else 'seluruh parameter kependudukan & akademik'
        kesimpulan = (
            f"Random Forest + SHAP memprediksi kelayakan tinggi ({skor_total}%, baseline {base_pct:.1f}%). "
            f"Faktor pendorong utama: {pendorong}. Data identitas, domisili, kualitas dokumen, dan pangkalan eksternal selaras."
        )
    elif skor_total >= 55:
        rekomendasi = 'PERLU_PERBAIKAN_ATAU_REVIEW'
        badge_color = 'amber'
        penahan = ', '.join(top_neg) if top_neg else 'kelengkapan/kualitas dokumen atau pencocokan nilai'
        kesimpulan = (
            f"Random Forest + SHAP memprediksi kelayakan bersyarat ({skor_total}%, baseline {base_pct:.1f}%). "
            f"Faktor penahan skor utama: {penahan}. Verifikator disarankan memeriksa dokumen atau mengembalikan berkas untuk perbaikan."
        )
    else:
        rekomendasi = 'TIDAK_MEMENUHI_SYARAT'
        badge_color = 'red'
        penahan = ', '.join(top_neg) if top_neg else 'validitas kependudukan / kelulusan akademik'
        kesimpulan = (
            f"Random Forest + SHAP mendeteksi ketidaksesuaian kritis ({skor_total}%, baseline {base_pct:.1f}%). "
            f"Faktor penurun skor terbesar: {penahan}."
        )

    return {
        "status": "success",
        "ai_engine": "Python 3 + Random Forest + Exact TreeSHAP xAI",
        "skor_total": skor_total,
        "probabilitas_kelayakan": round(proba_lolos, 4),
        "shap_base_value": base_pct,
        "rekomendasi": rekomendasi,
        "badge_color": badge_color,
        "kesimpulan_xai": kesimpulan,
        "feature_contributions": contributions,
        "model_metadata": {
            "algorithm": "RandomForestClassifier",
            "n_estimators": 45,
            "n_features": len(FEATURE_NAMES),
            "model_cached": os.path.exists(MODEL_CACHE_PATH),
            "cache_version": MODEL_VERSION,
            "explainability_method": "Exact TreeSHAP (Local Shapley Feature Attribution)",
            "shap_base_value_pct": base_pct,
            "shap_sum_check_pct": round(base_pct + sum(shap_pcts), 2),
        }
    }


if __name__ == '__main__':
    try:
        payload = {}
        if len(sys.argv) > 1:
            arg = sys.argv[1]
            if arg == '--file' and len(sys.argv) > 2:
                with open(sys.argv[2], 'r', encoding='utf-8') as f:
                    payload = json.load(f)
            elif os.path.isfile(arg):
                with open(arg, 'r', encoding='utf-8') as f:
                    payload = json.load(f)
            elif arg.startswith('b64:'):
                import base64
                raw = base64.b64decode(arg[4:]).decode('utf-8')
                payload = json.loads(raw)
            else:
                payload = json.loads(arg)
        else:
            payload = json.load(sys.stdin)

        output = run_xai_analysis(payload)
        print(json.dumps(output))
    except Exception as e:
        print(json.dumps({"status": "error", "message": str(e)}))
        sys.exit(1)
