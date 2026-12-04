<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-600">Jetstream session</p>
                <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">API test console</h2>
            </div>
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800">{{ auth()->user()->email }}</span>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8" id="api-tester">
        <div class="rounded-lg border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900">
            Requests use this page's Jetstream web session and CSRF cookie. Responses are shown below each request.
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Account and reads</h3>
                <div class="mt-4 flex flex-wrap gap-3">
                    <button data-request="get-products" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">GET /products</button>
                    <button data-request="get-product" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">GET product by ID</button>
                    <button data-request="get-user" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">GET /user</button>
                    <button data-request="get-cart" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">GET /cart</button>
                    <button data-request="get-orders" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">POST /orderItems</button>
                    <button data-request="get-customers" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">GET customers</button>
                    <button data-request="logout" class="rounded-md bg-red-700 px-4 py-2 text-sm font-medium text-white">POST /logout</button>
                </div>
                <pre data-output="account" class="mt-4 max-h-72 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
                <div class="mt-4 flex gap-3">
                    <input id="product-id" type="number" min="1" placeholder="Product ID" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                </div>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Customer search</h3>
                <form data-form="customer-search" class="mt-4 flex gap-3">
                    <input name="search" required placeholder="Customer ID or exact name" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-medium text-white">POST /user/search</button>
                </form>
                <pre data-output="customer-search" class="mt-4 max-h-72 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Cart actions</h3>
                <form data-form="cart-add" class="mt-4 grid gap-3 sm:grid-cols-3">
                    <input name="product_id" type="number" min="1" placeholder="Product ID" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="product_variant_id" type="number" min="1" placeholder="Variant ID (optional)" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="quantity" type="number" min="1" value="1" required placeholder="Quantity" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-medium text-white sm:col-span-2">POST /storeCartItem</button>
                </form>
                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                    <input id="cart-item-id" type="number" min="1" placeholder="Cart item ID" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input id="cart-item-quantity" type="number" min="1" value="1" placeholder="New quantity" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <div class="flex gap-2">
                        <button data-request="update-cart" class="flex-1 rounded-md bg-gray-900 px-3 py-2 text-xs font-medium text-white">PATCH item</button>
                        <button data-request="delete-cart" class="flex-1 rounded-md bg-red-700 px-3 py-2 text-xs font-medium text-white">DELETE item</button>
                    </div>
                </div>
                <pre data-output="cart" class="mt-4 max-h-72 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Checkout</h3>
                <form data-form="checkout" class="mt-4 space-y-3">
                    <input name="shipping_address" required placeholder="Shipping address" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <div class="flex gap-3">
                        <input name="payment_method" required value="cash" placeholder="Payment method" class="min-w-0 flex-1 rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-medium text-white">POST /checkout</button>
                    </div>
                </form>
                <pre data-output="checkout" class="mt-4 max-h-72 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900">Create product</h3>
                <form data-form="product-create" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    <input name="sku" required placeholder="SKU" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="name" required placeholder="Name" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="category" required placeholder="Category" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="brand" required placeholder="Brand" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="price" required type="number" min="0" step="0.01" placeholder="Price" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="stock" required type="number" min="0" placeholder="Stock" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="size" placeholder="Size (optional)" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <input name="color" placeholder="Color (optional)" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <textarea name="description" placeholder="Description" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500 lg:col-span-2"></textarea>
                    <input name="images[]" type="file" multiple accept="image/*" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm lg:col-span-2">
                    <button class="rounded-md bg-orange-600 px-4 py-2 text-sm font-medium text-white sm:col-span-2 lg:col-span-4">POST /create_products</button>
                </form>
                <pre data-output="product-create" class="mt-4 max-h-72 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
            </section>

            <section class="rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-900">Custom API request</h3>
                <p class="mt-1 text-sm text-gray-600">Use any route registered in <code>/routes/api.php</code>. Protected routes use this page's authenticated session.</p>
                <form data-form="custom-request" class="mt-4 grid gap-3 md:grid-cols-[10rem_1fr]">
                    <select name="method" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                        <option>GET</option>
                        <option>POST</option>
                        <option>PATCH</option>
                        <option>PUT</option>
                        <option>DELETE</option>
                    </select>
                    <input name="path" required value="/products" placeholder="/products" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <textarea name="body" rows="5" placeholder='{"quantity": 1}' class="md:col-span-2 rounded-md border-gray-300 font-mono text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"></textarea>
                    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white md:col-span-2">Send request</button>
                </form>
                <pre data-output="custom-request" class="mt-4 max-h-96 overflow-auto rounded-md bg-gray-950 p-4 text-xs text-green-300">No request yet.</pre>
            </section>
        </div>
    </div>

    <script>
        (() => {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            const output = (name, value) => {
                document.querySelector(`[data-output="${name}"]`).textContent = JSON.stringify(value, null, 2);
            };
            const request = async (name, url, options = {}) => {
                const response = await fetch(`/api${url}`, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token, ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }), ...(options.headers || {}) },
                    ...options,
                });
                const text = await response.text();
                let body;
                try { body = text ? JSON.parse(text) : null; } catch { body = text; }
                output(name, { status: response.status, ok: response.ok, body });
            };
            const formData = (form) => Object.fromEntries(new FormData(form).entries());
            document.querySelectorAll('[data-form]').forEach((form) => form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const name = form.dataset.form;
                const values = formData(form);
                if (name === 'product-create') {
                    const body = new FormData(form);
                    await request(name, '/create_products', { method: 'POST', body });
                } else if (name === 'cart-add') {
                    if (!values.product_id) delete values.product_id;
                    if (!values.product_variant_id) delete values.product_variant_id;
                    await request(name, '/storeCartItem', { method: 'POST', body: JSON.stringify(values) });
                } else if (name === 'checkout') {
                    await request(name, '/checkout', { method: 'POST', body: JSON.stringify(values) });
                } else if (name === 'custom-request') {
                    let body;
                    if (values.body.trim()) {
                        try {
                            body = JSON.stringify(JSON.parse(values.body));
                        } catch {
                            return output(name, { error: 'Request body must be valid JSON.' });
                        }
                    }
                    await request(name, values.path, { method: values.method, body });
                } else {
                    await request(name, '/user/search', { method: 'POST', body: JSON.stringify(values) });
                }
            }));
            document.querySelectorAll('[data-request]').forEach((button) => button.addEventListener('click', async () => {
                const action = button.dataset.request;
                if (action === 'get-products') await request('account', '/products');
                if (action === 'get-product') {
                    const id = document.querySelector('#product-id').value;
                    if (!id) return output('account', { error: 'Enter a product ID first.' });
                    await request('account', `/products/${id}`);
                }
                if (action === 'get-user') await request('account', '/user');
                if (action === 'get-cart') await request('cart', '/cart');
                if (action === 'get-orders') await request('account', '/orderItems', { method: 'POST', body: JSON.stringify({}) });
                if (action === 'get-customers') await request('account', '/user/customer');
                if (action === 'logout') await request('account', '/logout', { method: 'POST', body: JSON.stringify({}) });
                if (action === 'update-cart' || action === 'delete-cart') {
                    const id = document.querySelector('#cart-item-id').value;
                    if (!id) return output('cart', { error: 'Enter a cart item ID first.' });
                    const method = action === 'update-cart' ? 'PATCH' : 'DELETE';
                    const body = method === 'PATCH' ? JSON.stringify({ quantity: document.querySelector('#cart-item-quantity').value }) : undefined;
                    await request('cart', `/cart/items/${id}`, { method, body });
                }
            }));
        })();
    </script>
</x-app-layout>