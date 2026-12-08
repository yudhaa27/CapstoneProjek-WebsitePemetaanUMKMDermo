#!/usr/bin/env python3
"""
K-Modes Clustering Script for UMKM Kelurahan Dermo
Menerima data 5 atribut kategorikal UMKM via JSON (stdin atau argumen file),
menjalankan algoritma K-Modes dari pustaka kmodes,
dan menghasilkan label cluster serta metrik cost/centroid dalam format JSON.
"""

import sys
import json
import argparse
import numpy as np

try:
    from kmodes.kmodes import KModes
except ImportError:
    print(json.dumps({
        "success": False,
        "error": "Pustaka kmodes belum terpasang. Jalankan: python -m pip install kmodes"
    }))
    sys.exit(1)

FEATURE_COLUMNS = [
    'product_type',
    'market_reach',
    'service_type',
    'business_legality',
    'ownership_status'
]

def generate_cluster_label(cluster_index, mode_dict):
    """
    Menghasilkan label klaster yang informatif berdasarkan modus centroid
    """
    prod = mode_dict.get('product_type', '').capitalize()
    reach = mode_dict.get('market_reach', '').capitalize()
    if prod and reach:
        return f"Klaster {cluster_index + 1} ({prod} - {reach})"
    return f"Klaster {cluster_index + 1}"

def run_kmodes_clustering(input_data):
    k = int(input_data.get('k', 3))
    raw_records = input_data.get('data', [])

    if not raw_records:
        return {
            "success": False,
            "error": "Data input kosong. Tidak ada data UMKM yang dapat diproses."
        }

    # Filter data: pastikan kelima atribut terisi (tidak null/kosong)
    valid_records = []
    skipped_count = 0
    for item in raw_records:
        is_valid = all(
            item.get(col) is not None and str(item.get(col)).strip() != ''
            for col in FEATURE_COLUMNS
        )
        if is_valid:
            valid_records.append(item)
        else:
            skipped_count += 1

    total_valid = len(valid_records)
    if total_valid == 0:
        return {
            "success": False,
            "error": "Semua data UMKM tidak memiliki atribut clustering yang lengkap.",
            "skipped_count": skipped_count
        }

    # Sesuaikan k jika jumlah data valid lebih sedikit dari k
    if total_valid < k:
        k = max(1, total_valid)

    # Susun matriks fitur kategorikal (X)
    X = []
    record_ids = []
    for item in valid_records:
        record_ids.append(item.get('id'))
        row = [str(item[col]).strip().lower() for col in FEATURE_COLUMNS]
        X.append(row)

    X = np.array(X, dtype=object)

    try:
        # Jalankan K-Modes dengan inisialisasi Huang dan random_state tetap untuk reproduktibilitas
        km = KModes(
            n_clusters=k,
            init='Huang',
            n_init=5,
            verbose=0,
            random_state=42
        )
        cluster_predictions = km.fit_predict(X)
        cost = float(km.cost_)
        centroids = km.cluster_centroids_

        # Bentuk deskripsi centroid per klaster
        centroid_summaries = {}
        cluster_labels = {}
        for c_idx in range(k):
            mode_row = centroids[c_idx]
            mode_dict = {
                FEATURE_COLUMNS[f_idx]: str(mode_row[f_idx])
                for f_idx in range(len(FEATURE_COLUMNS))
            }
            centroid_summaries[c_idx] = mode_dict
            cluster_labels[c_idx] = generate_cluster_label(c_idx, mode_dict)

        # Bentuk output assignments
        assignments = []
        cluster_counts = {c_idx: 0 for c_idx in range(k)}

        for idx, umkm_id in enumerate(record_ids):
            c_idx = int(cluster_predictions[idx])
            cluster_counts[c_idx] += 1
            assignments.append({
                "umkm_id": umkm_id,
                "cluster_index": c_idx,
                "cluster_label": cluster_labels[c_idx],
                "features": {
                    FEATURE_COLUMNS[f_idx]: str(X[idx, f_idx])
                    for f_idx in range(len(FEATURE_COLUMNS))
                }
            })

        return {
            "success": True,
            "algorithm": "k-modes",
            "k": k,
            "data_count": total_valid,
            "skipped_count": skipped_count,
            "cost": cost,
            "centroids": centroid_summaries,
            "cluster_counts": cluster_counts,
            "assignments": assignments
        }

    except Exception as e:
        return {
            "success": False,
            "error": f"Terjadi kesalahan saat komputasi K-Modes: {str(e)}"
        }

def main():
    parser = argparse.ArgumentParser(description="K-Modes Clustering UMKM Kelurahan Dermo")
    parser.add_argument("--file", help="Path ke file JSON input", default=None)
    parser.add_argument("--k", type=int, help="Jumlah klaster (default: 3)", default=None)
    args = parser.parse_args()

    # Membaca data JSON
    try:
        if args.file:
            with open(args.file, 'r', encoding='utf-8') as f:
                input_data = json.load(f)
        else:
            raw_input = sys.stdin.read().strip()
            if not raw_input:
                print(json.dumps({
                    "success": False,
                    "error": "Tidak ada data yang diterima dari stdin."
                }))
                sys.exit(1)
            input_data = json.loads(raw_input)
    except Exception as e:
        print(json.dumps({
            "success": False,
            "error": f"Gagal membaca input JSON: {str(e)}"
        }))
        sys.exit(1)

    if args.k is not None:
        input_data['k'] = args.k

    result = run_kmodes_clustering(input_data)
    print(json.dumps(result, indent=2, ensure_ascii=False))

if __name__ == '__main__':
    main()
