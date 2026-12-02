"""Fetch reference text for the December 2026 editorial import (not article copies)."""
import concurrent.futures
import json
from pathlib import Path
import requests
import re
import html

ROOT = Path(__file__).resolve().parents[1]
SLUGS = [
    'presiden-prabowo-resmikan-gedung-harapan-kitatokushukai-perkuat-layanan-jantung-berteknologi-modern',
    'hut-ke-63-rsup-persahabatan-menkes-dorong-rsup-persahabatan-pimpin-upaya-tekan-kematian-akibat-penyakit-pernapasan',
    'kemenkes-pln-pastikan-keandalan-pasokan-listrik-di-rsud-',
    'kemenkes-perkuat-literasi-dan-surveilans-gizi-untuk-atasi-tiga-beban-masalah-gizi-',
    'kemenkes-perkuat-deteksi-dini-diabetes-dorong-penanganan-hingga-pasien-terkendali',
    'integrasi-layanan-primer-diperkuat-kemenkes-evaluasi-praktik-di-23-kabupatenkota',
    'indonesia-resmi-bergabung-dengan-iarc-perkuat-riset-dan-penanganan-kanker-bertaraf-internasional',
    'kemenkes-dorong-kesehatan-mental-jadi-bagian-dari-sistem-keselamatan-kerja',
    'kemenkes-hadirkan-hai-fest-2026-perkuat-kolaborasi-inovasi-dan-perluas-akses-layanan-kesehatan-bagi-masyaraka',
    'wamenkes-benny-serahkan-penghargaan-kesehatan-lingkungan-di-pameran-hkn-ke-62',
]

def fetch(slug):
    url = 'https://www.kemkes.go.id/id/' + slug
    response = requests.get(url, timeout=35)
    response.raise_for_status()
    paragraphs = [html.unescape(re.sub('<[^>]+>', '', p)).strip() for p in re.findall(r'<p\b[^>]*>(.*?)</p>', response.text, re.S | re.I)]
    paragraphs = [p for p in paragraphs if len(p) > 100]
    return {'url': url, 'text': '\n'.join(paragraphs)}

if __name__ == '__main__':
    with concurrent.futures.ThreadPoolExecutor(max_workers=5) as pool:
        results = list(pool.map(fetch, SLUGS))
    target = ROOT / 'storage/app/news-reference-review.json'
    target.write_text(json.dumps(results, ensure_ascii=False, indent=2), encoding='utf-8')
    for i, result in enumerate(results):
        print(str(i + 1) + ': ' + result['text'][:2300] + '\n')
