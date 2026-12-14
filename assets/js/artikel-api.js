// Praktikum 12: mengambil dan mengirim data menggunakan Fetch API.
const API_ARTIKEL_URL = '/lab12_oop/api/artikel.php';

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

async function loadArtikelApi() {
    const container = document.getElementById('daftar-artikel-api');
    if (!container) return;

    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_ARTIKEL_URL, {
            headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const result = await response.json();
        if (!result.success) throw new Error(result.message || 'Gagal mengambil data.');

        container.replaceChildren();
        if (!Array.isArray(result.data) || result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
            return;
        }

        result.data.forEach((artikel) => {
            const card = document.createElement('article');
            card.style.cssText = 'background:#fff;padding:16px;margin-bottom:12px;border-left:4px solid #173f75;';
            const title = document.createElement('h3');
            const detail = document.createElement('p');
            const content = document.createElement('p');
            title.textContent = artikel.judul;
            detail.textContent = `${artikel.kategori} | ${artikel.status}`;
            content.textContent = artikel.isi;
            card.append(title, detail, content);
            container.appendChild(card);
        });
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadArtikelApi();

    const form = document.getElementById('form-artikel-api');
    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const pesan = document.getElementById('pesan-api');
            const payload = {
                judul: document.getElementById('judul-api').value.trim(),
                kategori: document.getElementById('kategori-api').value.trim(),
                status: document.getElementById('status-api').value,
                isi: document.getElementById('isi-api').value.trim()
            };
            pesan.textContent = 'Mengirim data...';

            try {
                const response = await fetch(API_ARTIKEL_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-Token': getCsrfToken()
                    },
                    body: JSON.stringify(payload)
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || `HTTP ${response.status}`);

                pesan.textContent = result.message;
                form.reset();
                await loadArtikelApi();
            } catch (error) {
                pesan.textContent = 'Gagal: ' + error.message;
            }
        });
    }

    document.getElementById('muat-ulang-api')?.addEventListener('click', loadArtikelApi);
});
