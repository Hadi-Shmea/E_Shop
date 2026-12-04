<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';

const customers = ref([]);
const loading = ref(true);
const error = ref(null);

const search = ref('');
const currentPage = ref(1);
const pagination = ref({
    current_page: 1,
    last_page: 1,
    from: 0,
    to: 0,
    total: 0,
});

function getCustomerRows(payload) {
    if (Array.isArray(payload)) return payload;
    if (Array.isArray(payload?.data)) return payload.data;
    return [];
}

function normalizeCustomer(customer) {
    const purchases = Number(customer?.purchases ?? 0);

    return {
        id: String(customer?.id ?? ''),
        name: customer?.name ?? '',
        email: customer?.email ?? '',
        phone: customer?.phone ?? '',
        purchases: `$${purchases.toFixed(2)}`,
        orders: Number(customer?.orders ?? customer?.orderQnt ?? 0),
        address: customer?.address ?? '',
    };
}

async function fetchCustomers(page = currentPage.value) {
    loading.value = true;
    error.value = null;

    try {
        const query = Object.fromEntries(new URLSearchParams(window.location.search));
        query.page = page;

        const response = await axios.get('/api/user/customer', { params: query });
        const payload = response.data;

        customers.value = getCustomerRows(payload).map(normalizeCustomer);
        pagination.value = {
            current_page: Number(payload?.current_page ?? page),
            last_page: Number(payload?.last_page ?? 1),
            from: Number(payload?.from ?? 0),
            to: Number(payload?.to ?? 0),
            total: Number(payload?.total ?? customers.value.length),
        };
        currentPage.value = pagination.value.current_page;

        const updatedQuery = new URLSearchParams(window.location.search);
        updatedQuery.set('page', String(currentPage.value));
        window.history.replaceState({}, '', `${window.location.pathname}?${updatedQuery.toString()}`);
    } catch (requestError) {
        error.value = requestError?.response?.data?.message
            ?? requestError?.message
            ?? 'Unable to load customers.';
        customers.value = [];
    } finally {
        loading.value = false;
    }
}

function changePage(page) {
    const targetPage = Number(page);

    if (
        targetPage < 1
        || targetPage > pagination.value.last_page
        || targetPage === currentPage.value
        || loading.value
    ) {
        return;
    }

    fetchCustomers(targetPage);
}

const filteredCustomers = computed(() => {
    const query = search.value.trim().toLowerCase();
    if (!query) return customers.value;

    return customers.value.filter((customer) =>
        [customer.id, customer.name, customer.email, customer.phone, customer.address]
            .some((value) => String(value).toLowerCase().includes(query)),
    );
});

function customerAction(action, customer) {
    console.info(`${action} customer`, customer.id);
}

onMounted(fetchCustomers);
</script>

<template>
    <main class="dashboard-main customers-main">
        <header class="customer-page-header">
            <div class="customer-heading-content">
                <h1 class="customer-page-title">Customer</h1>
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <span>Dashboard</span>
                    <b aria-hidden="true">▶</b>
                    <strong>Customer</strong>
                </nav>
            </div>
        </header>

        <section class="customer-panel panel" aria-label="Customer list">
            <div class="customer-toolbar">
                <label class="customer-search">
                    <input v-model="search" type="search" placeholder="Search for id, name Customer">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5" /><path d="m16 16 4 4" /></svg>
                </label>

                <div class="customer-toolbar-actions flex shrink-0 flex-wrap items-center gap-2">
                    <button class="customer-control-button" type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.2 7.1v5.3l-3.6 1.8v-7.1L4 5Z" /></svg>
                        <span>Filter</span>
                    </button>
                    <button class="customer-control-button" type="button">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11m0 0 4-4m-4 4-4-4M5 18v2h14v-2" /></svg>
                        <span>Export</span>
                    </button>
                    <button class="add-customer-button" type="button">
                        <span>Add Customer</span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    </button>
                </div>
            </div>

            <div class="customer-table-wrap">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>
                                <label class="table-checkbox">
                                    <input type="checkbox">
                                    <span></span>
                                </label>
                                <span>Name Customer</span>
                                <i class="sort-arrows" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="m5 6 3-3 3 3M5 10l3 3 3-3" /></svg></i>
                            </th>
                            <th>Contact <i class="sort-arrows" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="m5 6 3-3 3 3M5 10l3 3 3-3" /></svg></i></th>
                            <th>Purchases <i class="sort-arrows" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="m5 6 3-3 3 3M5 10l3 3 3-3" /></svg></i></th>
                            <th>Order QTY <i class="sort-arrows" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="m5 6 3-3 3 3M5 10l3 3 3-3" /></svg></i></th>
                            <th>Address <i class="sort-arrows" aria-hidden="true"><svg viewBox="0 0 16 16"><path d="m5 6 3-3 3 3M5 10l3 3 3-3" /></svg></i></th>
                            <th class="actions-heading">
                                Action
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.2 7.1v5.3l-3.6 1.8v-7.1L4 5Z" /></svg>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="customer in filteredCustomers" :key="customer.id">
                            <td>
                                <div class="customer-name-cell">
                                    <span>ID {{ customer.id }}</span>
                                    <strong>{{ customer.name }}</strong>
                                </div>
                            </td>
                            <td>
                                <div class="customer-contact-cell">
                                    <span>{{ customer.email }}</span>
                                    <small>{{ customer.phone }}</small>
                                </div>
                            </td>
                            <td>{{ customer.purchases }}</td>
                            <td>{{ customer.orders }} Order</td>
                            <td class="customer-address">{{ customer.address }}</td>
                            <td>
                                <div class="customer-actions">
                                    <button type="button" aria-label="View customer" @click="customerAction('view', customer)">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 12s3.2-5 8.5-5 8.5 5 8.5 5-3.2 5-8.5 5-8.5-5-8.5-5Z" /><circle cx="12" cy="12" r="2" /></svg>
                                    </button>
                                    <button type="button" aria-label="Edit customer" @click="customerAction('edit', customer)">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 16.8-.8 3.9 3.9-.8L18.6 8.4a2.1 2.1 0 0 0-3-3L4 16.8Z" /><path d="m14.4 6.6 3 3" /></svg>
                                    </button>
                                    <button type="button" aria-label="Delete customer" @click="customerAction('delete', customer)">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14m-9-3h4l1 3H9l1-3Zm-3 3 .8 13h8.4L17 7M10 11v8m4-8v8" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="filteredCustomers.length === 0">
                            <td class="customer-empty" colspan="6">No customers match your search.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <footer class="customer-pagination">
                <span>{{ pagination.from }}-{{ pagination.to }} of {{ pagination.total }} elements</span>
                <div class="pagination-controls">
                    <label>
                        <span>The page on</span>
                        <select v-model.number="currentPage" aria-label="Current page" @change="changePage(currentPage)">
                            <option v-for="page in pagination.last_page" :key="page" :value="page">{{ page }}</option>
                        </select>
                    </label>
                    <button type="button" aria-label="Previous page" :disabled="currentPage <= 1 || loading" @click="changePage(currentPage - 1)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6" /></svg></button>
                    <button type="button" aria-label="Next page" :disabled="currentPage >= pagination.last_page || loading" @click="changePage(currentPage + 1)"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m10 6 6 6-6 6" /></svg></button>
                </div>
            </footer>
        </section>
    </main>
</template>
