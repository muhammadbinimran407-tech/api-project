console.log('api client');

const loadingElement = document.querySelector('#loading');
const bookListElement = document.querySelector('#bookList');
const fetchBooksButton = document.querySelector('#fetchBooks');
const apiUrl = '/api/books';

function setLoading(visible) {
    if (!loadingElement) return;
    loadingElement.classList.toggle('hidden', !visible);
}

async function loadBooks() {
    if (!bookListElement) return;

    setLoading(true);
    bookListElement.innerHTML = '';

    try {
        const response = await fetch(apiUrl);
        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        const books = await response.json();
        if (!Array.isArray(books)) {
            throw new Error('Unexpected response format from API.');
        }

        renderBooks(books);
    } catch (error) {
        console.error(error);
        bookListElement.innerHTML = `
            <div class="col-span-full text-center text-red-300">
                Failed to load books. ${error.message}
            </div>
        `;
    } finally {
        setLoading(false);
    }
}

function renderBooks(books) {
    if (!bookListElement) return;

    if (books.length === 0) {
        bookListElement.innerHTML = '<div class="col-span-full text-center text-gray-300">No books found.</div>';
        return;
    }

    bookListElement.innerHTML = '';

    books.forEach((book) => {
        const card = document.createElement('article');
        card.className = 'glass rounded-3xl p-6 shadow-2xl shadow-black/20 border border-white/10';
        card.innerHTML = `
            <div class="space-y-4">
                <div>
                    <h2 class="text-2xl font-semibold tracking-tight">${escapeHtml(book.title)}</h2>
                    <p class="mt-2 text-sm text-gray-300">${escapeHtml(book.author)} • ${escapeHtml(book.publisher)}</p>
                </div>

                <p class="text-sm text-gray-300 leading-relaxed">${escapeHtml(book.description || 'No description available.')}</p>

                <div class="grid gap-2 text-xs text-gray-300 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white/5 p-3">
                        <span class="font-semibold">Year:</span> ${escapeHtml(String(book.year ?? '—'))}
                    </div>
                    <div class="rounded-2xl bg-white/5 p-3">
                        <span class="font-semibold">Category:</span> ${escapeHtml(book.category || '—')}
                    </div>
                    <div class="rounded-2xl bg-white/5 p-3">
                        <span class="font-semibold">Language:</span> ${escapeHtml(book.language || '—')}
                    </div>
                    <div class="rounded-2xl bg-white/5 p-3">
                        <span class="font-semibold">ID:</span> ${escapeHtml(String(book.id ?? '—'))}
                    </div>
                </div>
            </div>
        `;

        bookListElement.appendChild(card);
    });
}

function escapeHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

if (fetchBooksButton) {
    fetchBooksButton.addEventListener('click', loadBooks);
}
