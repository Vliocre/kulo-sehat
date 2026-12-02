"""Download reusable illustrative photographs; attribution is stored in the manifest."""
import concurrent.futures
import json
from pathlib import Path
import requests

ROOT = Path(__file__).resolve().parents[1]
PHOTOS = [
    '1576091160399-112ba8d25d1d', '1505751172876-fa1923c5c528',
    '1579684385127-1ef15d508118', '1538108149393-fbbd81895907',
    '1490645935967-10de6ba17061', '1518611012118-696072aa579a',
    '1559757148-5c350d0d3c56', '1584982751601-97dcc096659c',
]
TARGET = ROOT / 'database/seeders/assets/health-news'

def download(photo):
    url = f'https://images.unsplash.com/photo-{photo}?auto=format&fit=crop&w=1200&q=80&fm=jpg'
    response = requests.get(url, timeout=45)
    response.raise_for_status()
    assert response.headers.get('Content-Type', '').startswith('image/'), photo
    assert response.content.startswith(b'\xff\xd8'), photo
    filename = photo + '.jpg'
    (TARGET / filename).write_bytes(response.content)
    return {'file': filename, 'url': url, 'license': 'https://unsplash.com/license', 'credit': 'Unsplash — foto ilustrasi'}

if __name__ == '__main__':
    TARGET.mkdir(parents=True, exist_ok=True)
    with concurrent.futures.ThreadPoolExecutor(max_workers=4) as pool:
        photos = list(pool.map(download, PHOTOS))
    (TARGET / 'manifest.json').write_text(json.dumps(photos, ensure_ascii=False, indent=2), encoding='utf-8')
    print(f'Downloaded {len(photos)} illustrative photos.')
