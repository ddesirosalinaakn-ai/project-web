<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#5C2E11">
    <title>Kasir - Batik Beber Pace</title>
    <link rel="manifest" href="/manifest.json">
    <link rel="icon" type="image/png" href="/icons/icon-192.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
                    colors: {
                        sogan: { 50: '#FBF7F3', 100: '#F4EBE2', 200: '#E5D1BD', 400: '#B87E4B', 600: '#7C431C', 700: '#5C2E11', 800: '#49240D', 900: '#351A09' },
                        ochre: { 500: '#C47B1A', 600: '#A96814' },
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-stone-100 text-stone-900 min-h-screen font-sans">
<header class="bg-sogan-700 text-white px-4 py-3 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
            <img src="/icons/icon-192.png" alt="Logo" class="w-8 h-8 rounded-lg object-cover">
            <div class="leading-tight">
                <div class="font-bold text-sm">Kasir Batik Beber Pace</div>
                <div class="text-[11px] text-sogan-200">{{ auth()->user()->name }}</div>
            </div>
        </div>
        <div class="flex items-center gap-2 text-xs font-medium">
            <a href="{{ route('kasir.history') }}" class="bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-lg">Riwayat</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-lg">Admin</a>
            @endif
            <a href="{{ route('marketplace.index') }}" class="bg-white/15 hover:bg-white/25 px-3 py-1.5 rounded-lg">Toko</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-rose-700 hover:bg-rose-800 px-3 py-1.5 rounded-lg">Keluar</button>
            </form>
        </div>
    </div>
</header>

<div class="max-w-7xl mx-auto p-4 grid lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2">
        <div class="relative mb-3">
            <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/></svg>
            <input id="searchProduct" placeholder="Cari produk atau motif batik..."
                   class="w-full bg-white border border-stone-200 rounded-full pl-10 pr-4 py-2.5 text-sm outline-none focus:border-sogan-700">
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3" id="productList">
            @forelse($products as $p)
                <button type="button"
                        class="product-btn bg-white rounded-2xl p-2 border border-stone-200 hover:border-sogan-600 active:scale-[0.98] transition text-left flex flex-col"
                        data-id="{{ $p->id }}" data-name="{{ $p->name }}" data-motif="{{ $p->motif }}"
                        data-price="{{ (float) $p->price }}" data-stock="{{ $p->stock }}">
                    <div class="aspect-square w-full bg-stone-100 rounded-xl overflow-hidden mb-2">
                        @if($p->image_url)
                            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="text-xs font-semibold line-clamp-2 h-8 text-stone-900">{{ $p->name }}</div>
                    <div class="text-sogan-700 font-bold text-xs mt-1">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                    <div class="text-[10px] {{ $p->stock < 5 ? 'text-rose-700 font-semibold' : 'text-stone-500' }}">Stok: {{ $p->stock }}</div>
                </button>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-10 text-center text-stone-500 text-sm border border-stone-200">
                    Tidak ada produk aktif dengan stok tersedia.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-stone-200 shadow-sm h-fit lg:sticky lg:top-20 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-sm text-stone-900">Ringkasan Transaksi</h2>
            <span class="text-xs text-stone-500"><span id="itemCount">0</span> item</span>
        </div>

        <input id="customerName" type="text" placeholder="Nama pelanggan (opsional)"
               class="w-full border border-stone-300 rounded-xl px-3 py-2 text-xs outline-none focus:border-sogan-700">

        <div id="cartList" class="space-y-2.5 max-h-72 overflow-y-auto border-y border-stone-100 py-3">
            <p class="text-stone-400 text-xs text-center py-8">Pilih produk untuk menambahkan</p>
        </div>

        <div class="flex justify-between font-extrabold text-lg">
            <span>Total</span>
            <span class="text-sogan-700">Rp <span id="totalDisplay">0</span></span>
        </div>

        <div>
            <label class="text-xs font-semibold text-stone-600 block mb-1.5">Metode Pembayaran</label>
            <div class="grid grid-cols-3 gap-1.5 text-xs">
                <button type="button" data-method="cash" class="method-btn border rounded-lg py-2 font-semibold bg-sogan-700 text-white border-sogan-700">Tunai</button>
                <button type="button" data-method="qris" class="method-btn border border-stone-300 rounded-lg py-2 font-semibold bg-white text-stone-700">QRIS</button>
                <button type="button" data-method="debit" class="method-btn border border-stone-300 rounded-lg py-2 font-semibold bg-white text-stone-700">Debit</button>
            </div>
        </div>

        <div id="cashSection" class="space-y-2">
            <div>
                <label class="text-xs font-semibold text-stone-600">Uang Dibayar</label>
                <input id="paidInput" type="number" min="0" placeholder="0"
                       class="w-full border border-stone-300 rounded-xl px-3 py-2 text-base font-bold outline-none focus:border-sogan-700">
            </div>
            <div class="grid grid-cols-4 gap-1.5 text-xs">
                <button type="button" onclick="setExact()" class="border border-sogan-300 bg-sogan-50 rounded-lg py-1.5 font-semibold text-sogan-800">Pas</button>
                <button type="button" onclick="addPaid(50000)" class="border border-stone-200 rounded-lg py-1.5 hover:bg-stone-50">+50k</button>
                <button type="button" onclick="addPaid(100000)" class="border border-stone-200 rounded-lg py-1.5 hover:bg-stone-50">+100k</button>
                <button type="button" onclick="addPaid(200000)" class="border border-stone-200 rounded-lg py-1.5 hover:bg-stone-50">+200k</button>
            </div>
            <div class="flex justify-between text-xs bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2">
                <span class="text-emerald-800 font-medium">Kembalian</span>
                <span class="font-extrabold text-emerald-800">Rp <span id="changeDisplay">0</span></span>
            </div>
        </div>

        <button id="checkoutBtn" type="button"
                class="w-full bg-sogan-700 hover:bg-sogan-800 text-white py-3 rounded-full font-bold text-sm disabled:opacity-40 disabled:cursor-not-allowed transition"
                disabled>
            Proses Pembayaran
        </button>
        <button id="clearBtn" type="button" class="w-full text-xs text-stone-500 hover:text-rose-700 py-1">
            Bersihkan
        </button>
    </div>
</div>

<div id="toast" class="fixed bottom-6 left-1/2 -translate-x-1/2 bg-stone-900 text-white px-5 py-2.5 rounded-full text-xs font-medium opacity-0 transition-opacity pointer-events-none z-50 shadow-lg"></div>

<script>
    let cart = [];
    let paymentMethod = 'cash';
    const fmt = n => Math.round(n).toLocaleString('id-ID');
    const getTotal = () => cart.reduce((s, c) => s + c.price * c.qty, 0);

    document.querySelectorAll('.product-btn').forEach(btn => {
        btn.addEventListener('click', () => addToCart({
            id: Number(btn.dataset.id), name: btn.dataset.name,
            price: Number(btn.dataset.price), stock: Number(btn.dataset.stock),
        }));
    });

    document.querySelectorAll('.method-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            paymentMethod = btn.dataset.method;
            document.querySelectorAll('.method-btn').forEach(b => {
                b.className = 'method-btn border border-stone-300 rounded-lg py-2 font-semibold bg-white text-stone-700';
            });
            btn.className = 'method-btn border rounded-lg py-2 font-semibold bg-sogan-700 text-white border-sogan-700';
            document.getElementById('cashSection').style.display = paymentMethod === 'cash' ? 'block' : 'none';
            updateTotals();
        });
    });

    function addToCart(product) {
        const existing = cart.find(c => c.id === product.id);
        if (existing) {
            if (existing.qty >= product.stock) return toast('Stok tidak cukup (maks ' + product.stock + ')');
            existing.qty++;
        } else {
            cart.push({ ...product, qty: 1 });
        }
        render();
    }

    function changeQty(id, delta) {
        const item = cart.find(c => c.id === id);
        if (!item) return;
        if (delta > 0 && item.qty >= item.stock) return toast('Stok maksimal tercapai');
        item.qty += delta;
        if (item.qty <= 0) cart = cart.filter(c => c.id !== id);
        render();
    }

    function render() {
        const list = document.getElementById('cartList');
        document.getElementById('itemCount').textContent = cart.reduce((s, c) => s + c.qty, 0);
        if (cart.length === 0) {
            list.innerHTML = '<p class="text-stone-400 text-xs text-center py-8">Pilih produk untuk menambahkan</p>';
        } else {
            list.innerHTML = cart.map(c => `
                <div class="flex items-center gap-2 text-xs">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold line-clamp-1">${c.name}</div>
                        <div class="text-sogan-700">Rp ${fmt(c.price)}</div>
                    </div>
                    <div class="flex items-center gap-1 bg-stone-100 rounded-full px-1 py-0.5">
                        <button type="button" onclick="changeQty(${c.id}, -1)" class="w-5 h-5 rounded-full bg-white font-bold">−</button>
                        <span class="w-5 text-center font-semibold">${c.qty}</span>
                        <button type="button" onclick="changeQty(${c.id}, 1)" class="w-5 h-5 rounded-full bg-white font-bold">+</button>
                    </div>
                    <div class="font-bold w-20 text-right">Rp ${fmt(c.price * c.qty)}</div>
                </div>
            `).join('');
        }
        updateTotals();
    }

    function addPaid(nominal) {
        const inp = document.getElementById('paidInput');
        inp.value = (Number(inp.value) || 0) + nominal;
        updateTotals();
    }

    function setExact() {
        document.getElementById('paidInput').value = getTotal();
        updateTotals();
    }

    function updateTotals() {
        const total = getTotal();
        const paid = paymentMethod === 'cash' ? (Number(document.getElementById('paidInput').value) || 0) : total;
        document.getElementById('totalDisplay').textContent = fmt(total);
        document.getElementById('changeDisplay').textContent = fmt(Math.max(0, paid - total));
        document.getElementById('checkoutBtn').disabled = cart.length === 0 || (paymentMethod === 'cash' && paid < total);
    }

    document.getElementById('paidInput').addEventListener('input', updateTotals);

    document.getElementById('clearBtn').addEventListener('click', () => {
        if (cart.length && confirm('Bersihkan transaksi kasir?')) {
            cart = []; document.getElementById('paidInput').value = ''; document.getElementById('customerName').value = ''; render();
        }
    });

    document.getElementById('searchProduct').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        document.querySelectorAll('.product-btn').forEach(btn => {
            btn.style.display = (btn.dataset.name.toLowerCase().includes(q) || (btn.dataset.motif || '').toLowerCase().includes(q)) ? '' : 'none';
        });
    });

    document.getElementById('checkoutBtn').addEventListener('click', async () => {
        const btn = document.getElementById('checkoutBtn');
        const total = getTotal();
        const paid = paymentMethod === 'cash' ? Number(document.getElementById('paidInput').value) : total;
        btn.disabled = true; btn.textContent = 'Memproses...';

        try {
            const res = await fetch('{{ route('kasir.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({
                    items: cart.map(c => ({ product_id: c.id, qty: c.qty })),
                    paid, payment_method: paymentMethod,
                    customer_name: document.getElementById('customerName').value.trim(),
                }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                toast('Transaksi ' + data.order_code + ' berhasil.');
                setTimeout(() => { window.location.href = data.redirect; }, 500);
            } else {
                toast(data.message || 'Gagal memproses transaksi');
                btn.disabled = false; btn.textContent = 'Proses Pembayaran';
            }
        } catch (err) {
            toast('Terjadi kesalahan koneksi');
            btn.disabled = false; btn.textContent = 'Proses Pembayaran';
        }
    });

    function toast(msg) {
        const t = document.getElementById('toast');
        t.textContent = msg; t.style.opacity = '1';
        setTimeout(() => { t.style.opacity = '0'; }, 2800);
    }
</script>
</body>
</html>
