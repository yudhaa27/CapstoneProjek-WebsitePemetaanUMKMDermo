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

def run_kmodes_clustering(input_data):
    k = input_data.get('k', 3)
    if type(k) is not int or not 2 <= k <= 10:
        return {'success': False, 'error': 'Jumlah klaster (k) harus bilangan bulat antara 2 dan 10.'}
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

    # Susun matriks fitur kategorikal (X)
    X = []
    record_ids = []
    for item in valid_records:
        record_ids.append(item.get('id'))
        row = [str(item[col]).strip().lower() for col in FEATURE_COLUMNS]
        X.append(row)

    if total_valid < k:
        return {'success': False, 'error': 'Jumlah data UMKM valid lebih kecil dari k.'}
    if len({tuple(row) for row in X}) < k:
        return {'success': False, 'error': 'Jumlah pola atribut unik lebih kecil dari k.'}

    X = np.array(X, dtype=object)

    try:
        # Cao bersifat deterministik (library memakai n_init=1); random_state=42 dipertahankan untuk konsistensi internal
        km = KModes(
            n_clusters=k,
            init='Cao',
            verbose=0,
            random_state=42
        )
        cluster_predictions = km.fit_predict(X)
        cost = float(km.cost_)
        centroids = km.cluster_centroids_

        # Bentuk deskripsi centroid dan profil per klaster
        centroid_summaries = {}
        cluster_profiles = []
        for c_idx, mode_row in enumerate(centroids):
            mode_dict = {
                FEATURE_COLUMNS[f_idx]: str(mode_row[f_idx])
                for f_idx in range(len(FEATURE_COLUMNS))
            }
            centroid_summaries[c_idx] = mode_dict

            member_indices = [
                idx for idx, pred in enumerate(cluster_predictions) if int(pred) == c_idx
            ]
            size = len(member_indices)
            attributes = {}
            for f_idx, col in enumerate(FEATURE_COLUMNS):
                mode_val = mode_dict[col]
                if size > 0:
                    count = sum(1 for idx in member_indices if str(X[idx, f_idx]) == mode_val)
                    share = round(count / size, 4)
                else:
                    count = 0
                    share = 0.0
                attributes[col] = {
                    "mode": mode_val,
                    "count": count,
                    "share": share
                }

            cluster_profiles.append({
                "index": c_idx,
                "size": size,
                "attributes": attributes
            })

        # Bentuk output assignments (tanpa cluster_label; label dibentuk di Laravel)
        assignments = []
        cluster_counts = {c_idx: 0 for c_idx in range(len(centroids))}

        for idx, umkm_id in enumerate(record_ids):
            c_idx = int(cluster_predictions[idx])
            cluster_counts[c_idx] += 1
            assignments.append({
                "umkm_id": umkm_id,
                "cluster_index": c_idx,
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
            "cluster_profiles": cluster_profiles,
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
