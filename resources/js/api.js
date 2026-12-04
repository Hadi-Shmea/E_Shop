const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

async function request(url, options = {}) {
    const response = await fetch(url, {
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            ...options.headers,
        },
        ...options,
    });

    const payload = await response.json().catch(() => null);
    if (!response.ok) {
        throw new Error(payload?.message || (response.status === 401 ? 'Please sign in to continue.' : `Request failed (${response.status}).`));
    }
    return payload;
}

function unwrap(payload) {
    return payload?.data?.data || payload?.data || payload || [];
}

export const api = {
    products: async () => unwrap(await request('/api/products')),
    product: async (id) => unwrap(await request(`/api/products/${id}`)),
    customers: async () => unwrap(await request('/api/user/customer')),
    cart: async () => unwrap(await request('/api/cart')),
    addCartItem: (payload) => request('/api/storeCartItem', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    }),
    checkout: (payload) => request('/api/checkout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    }),
    orders: async () => unwrap(await request('/api/orderItems', { method: 'POST' })),
    createProduct: (form) => {
        const body = new FormData();
        Object.entries(form).forEach(([key, value]) => {
            if (value === undefined || value === null) return;

            if (Array.isArray(value)) {
                value.forEach((item) => body.append(`${key}[]`, item));
                return;
            }

            body.append(key, value);
        });
        return request('/api/create_products', { method: 'POST', body });
    },
};

export const dashboardApi = {
    overview: async () => unwrap(await request('/api/dashboard/overview')),
    salesTarget: async () => unwrap(await request('/api/dashboard/sales-target')),
    salesThisYear: async () => unwrap(await request('/api/dashboard/sales-this-year')),
    customerGrowth: async () => unwrap(await request('/api/dashboard/customer-growth')),
    popularProducts: async () => unwrap(await request('/api/dashboard/popular-products')),
};

export function imageUrl(product) {
    const image = product?.images?.find((item) => item.is_primary) || product?.images?.[0];
    if (!image?.image_path) return '/images/product-placeholder.svg';
    return image.image_path.startsWith('http') ? image.image_path : `/storage/${image.image_path}`;
}

export function money(value) {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(Number(value || 0));
}
