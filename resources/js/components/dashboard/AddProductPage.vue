<script setup>
import { onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { api } from '../../api.js';

const categories = ref([]);
const colors = ref([]);
const brands = ref([]);
const isFetchingOptions = ref(false);
const photoLabels = ['Photo 1', 'Photo 2', 'Photo 3', 'Photo 4'];
const allowedExtensions = new Set(['svg', 'png', 'jpg', 'jpeg']);
const allowedMimeTypes = new Set(['image/svg+xml', 'image/png', 'image/jpeg']);
const maximumImageSize = 4 * 1024 * 1024;
const fileInputs = [];
const form = reactive({
    sku: '',
    name: '',
    description: '',
    size: '',
    color: '',
    selectedColor: '',
    selectedCategory: '',
    selectedBrand: '',
    brand: '',
    category: '',
    price: '',
    stock: '',
    status: '',
});
const photos = ref(photoLabels.map(() => null));
const loading = ref(false);
const error = ref('');
const success = ref('');
const optionsError = ref('');

function getOptions(payload) {
    if (Array.isArray(payload)) return payload;
    if (Array.isArray(payload?.data)) return payload.data;
    if (Array.isArray(payload?.data?.data)) return payload.data.data;
    if (Array.isArray(payload?.categories)) return payload.categories;
    if (Array.isArray(payload?.colors)) return payload.colors;
    return [];
}

async function fetchOptions(endpoint) {
    const response = await fetch(endpoint, {
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    });

    const payload = await response.json();
    if (!response.ok) {
        throw new Error(payload?.message || `Unable to load options (${response.status}).`);
    }

    return getOptions(payload);
}

onMounted(async () => {
    isFetchingOptions.value = true;

    try {
        const [categoryResult, colorResult , brandResult] = await Promise.allSettled([
            fetchOptions('/api/categories'),
            fetchOptions('/api/colors'),
            fetchOptions('/api/brands')
        ]);
        const failures = [];

        if (brandResult.status === 'fulfilled') {
            brands.value = brandResult.value;
        } else {
            failures.push('brands');
            console.error('Unable to load product brands:', brandResult.reason);
        }
        if (categoryResult.status === 'fulfilled') {
            categories.value = categoryResult.value;
        } else {
            failures.push('categories');
            console.error('Unable to load product categories:', categoryResult.reason);
        }

        if (colorResult.status === 'fulfilled') {
            colors.value = colorResult.value;
        } else {
            failures.push('colors');
            console.error('Unable to load product colors:', colorResult.reason);
        }

        if (failures.length) {
            optionsError.value = `Could not load ${failures.join(' and ')}. You can still add new values.`;
        }
    } finally {
        isFetchingOptions.value = false;
    }
});

function setFileInput(element, index) {
    if (element) fileInputs[index] = element;
}

function openFilePicker(index) {
    fileInputs[index]?.click();
}

function revokePreview(photo) {
    if (photo?.preview) URL.revokeObjectURL(photo.preview);
}

function updatePhoto(event, index) {
    const [file] = event.target.files || [];
    event.target.value = '';
    if (!file) return;

    const extension = file.name.split('.').pop()?.toLowerCase() || '';
    if (!allowedExtensions.has(extension) || (file.type && !allowedMimeTypes.has(file.type))) {
        error.value = 'Choose an SVG, PNG, or JPG image.';
        success.value = '';
        return;
    }

    if (file.size > maximumImageSize) {
        error.value = 'Each image must be 4MB or smaller.';
        success.value = '';
        return;
    }

    revokePreview(photos.value[index]);
    photos.value[index] = { file, preview: URL.createObjectURL(file) };
    error.value = '';
    success.value = '';
}

function removePhoto(index) {
    revokePreview(photos.value[index]);
    photos.value[index] = null;
    error.value = '';
    success.value = '';
}

function clearPhotos() {
    photos.value.forEach(revokePreview);
    photos.value = photoLabels.map(() => null);
}

function apiErrorMessage(response) {
    if (response?.status === false) {
        return response.message || 'The product could not be saved.';
    }

    const validationMessage = Object.values(response || {})
        .flatMap((value) => Array.isArray(value) ? value : [])
        .find((value) => typeof value === 'string');

    return validationMessage || '';
}

async function submitProduct() {
    error.value = '';
    success.value = '';

    const images = photos.value.filter(Boolean).map(({ file }) => file);
    if (images.length === 0) {
        error.value = 'Add at least one product photo before saving.';
        return;
    }

    loading.value = true;

    try {
        const response = await api.createProduct({
            sku: form.sku,
            name: form.name,
            description: form.description,
            size: form.size,
            color: form.color,
            category: form.category,
            brand: form.brand,
            price: form.price,
            stock: form.stock,
            status: form.status,
            images,
        });
        const responseError = apiErrorMessage(response);
        if (responseError) throw new Error(responseError);

        success.value = response?.message || 'Product created successfully.';
        Object.assign(form, {
            sku: '',
            name: '',
            description: '',
            size: '',
            color: '',
            selectedColor: '',
            selectedCategory: '',
            category: '',
            price: '',
            stock: '',
            status: '',
        });
        clearPhotos();
    } catch (requestError) {
        error.value = requestError?.message || 'Unable to save the product. Please try again.';
    } finally {
        loading.value = false;
    }
}

onBeforeUnmount(clearPhotos);
</script>

<template>
    <main class="dashboard-main add-product-main">
        <header class="add-product-page-header">
            <h1>Product</h1>
            <nav class="breadcrumb add-product-breadcrumb" aria-label="Breadcrumb">
                <a href="/dashboard">Dashboard</a>
                <b aria-hidden="true">›</b>
                <a href="/admin/products">Product</a>
                <b aria-hidden="true">›</b>
                <span>Sneakers</span>
                <b aria-hidden="true">›</b>
                <strong>Add Product</strong>
            </nav>
        </header>

        <p v-if="optionsError" class="add-product-feedback add-product-error" role="status">{{ optionsError }}</p>

        <form class="add-product-layout" @submit.prevent="submitProduct">
            <section class="panel add-product-card" aria-labelledby="product-information-title">
                <header class="add-product-card-heading">
                    <h2 id="product-information-title">Product Information</h2>
                    <p>Add the product details, pricing, and stock information.</p>
                </header>

                <div class="add-product-fields">
                    <label class="add-product-field">
                        <span>SKU</span>
                        <input v-model.trim="form.sku" name="sku" type="text" placeholder="Input no SKU" >
                    </label>

                    <label class="add-product-field">
                        <span>Description</span>
                        <input v-model.trim="form.description" name="description" type="text"
                            placeholder="Input description" >
                    </label>

                    <label class="add-product-field">
                        <span>Product Name</span>
                        <input v-model.trim="form.name" name="name" type="text" placeholder="Input product name"
                            required>
                    </label>

                    <div class="add-product-field-row">
                        <label class="add-product-field">
                            <span>Size</span>
                            <input v-model.trim="form.size" name="size" type="text" placeholder="Input size">
                        </label>

                        <label class="add-product-field">
                            <span>Price</span>
                            <input v-model="form.price" name="price" type="number" min="0" step="0.01"
                                placeholder="Input Price" required>
                        </label>

                    </div>
                    <label class="add-product-field">
                        <span>Stock</span>
                        <input v-model="form.stock" name="quantity" type="number" min="0" step="1"
                            placeholder="Input stock" >
                    </label>

                    <label class="add-product-field">
                        <span>Status Product</span>
                        <select v-model="form.status" name="status" required>
                            <option value="" disabled>Select status product</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </label>
                    <div class="add-product-field-row">
                        <div class="add-product-field">
                            <span>Product Category</span>

                            <!-- القائمة المنسدلة الأصلية بنفس الشكل تماماً -->
                            <select v-model="form.selectedCategory" name="category_id"
                                @change="form.category = form.selectedCategory === 'new' ? '' : form.selectedCategory">
                                <option value="" disabled>{{ isFetchingOptions ? 'Loading categories...' : 'Select product category' }}</option>
                                <option v-for="category in categories" :key="category.id || category" :value="category.name || category">{{ category.name || category }}
                                </option>
                                <option value="new">+ Add new category...</option>
                            </select>

                            <!-- حقل الكتابة يظهر فقط إذا اختار الأدمن الخيار الأخير -->
                            <input v-if="form.selectedCategory === 'new'" v-model.trim="form.category" type="text"
                                placeholder="Type new category name..." style="margin-top: 8px;" >
                        </div>
                        <div class="add-product-field">
                            <span>color</span>
                            <select v-model="form.selectedColor" name="color"
                                @change="form.color = form.selectedColor === 'new' ? '' : form.selectedColor" required>
                                <option value="" disabled>{{ isFetchingOptions ? 'Loading colors...' : 'Select color' }}</option>
                                <option v-for="color in colors" :key="color.id || color" :value="color.name || color">{{ color.name || color }}</option>
                                <option value="new">+ Add new color...</option>
                            </select>
                            <input v-if="form.selectedColor === 'new'" v-model.trim="form.color" type="text"
                                placeholder="Type new color name..." style="margin-top: 8px;" required>
                        </div>
                         <div class="add-product-field">
                            <span>Product Brand</span>

                            <!-- القائمة المنسدلة الأصلية بنفس الشكل تماماً -->
                            <select v-model="form.selectedBrand" name="brand_id"
                                @change="form.brand = form.selectedBrand === 'new' ? '' : form.selectedBrand">
                                <option value="" disabled>{{ isFetchingOptions ? 'Loading brands...' : 'Select product brand' }}</option>
                                <option v-for="brand in brands" :key="brand.id || brand" :value="brand.name || brand">{{ brand.name || brand }}
                                </option>
                                <option value="new">+ Add new Brand...</option>
                            </select>

                            <!-- حقل الكتابة يظهر فقط إذا اختار الأدمن الخيار الأخير -->
                            <input v-if="form.selectedBrand === 'new'" v-model.trim="form.brand" type="text"
                                placeholder="Type new brand name..." style="margin-top: 8px;" >
                        </div>
                    </div>

                    
                </div>
            </section>

            <div class="add-product-side">
                <section class="panel add-product-card add-product-image-card" aria-labelledby="image-product-title">
                    <header class="add-product-card-heading">
                        <h2 id="image-product-title">Image Product</h2>
                        <p><strong>Note:</strong> Format photos SVG, PNG, or JPG (Max size 4mb)</p>
                    </header>

                    <div class="add-product-upload-grid">
                        <div v-for="(label, index) in photoLabels" :key="label" class="add-product-upload">
                            <input :ref="(element) => setFileInput(element, index)" :aria-label="`Upload ${label}`"
                                accept=".svg,.png,.jpg,.jpeg,image/svg+xml,image/png,image/jpeg" name="images[]"
                                type="file" @change="updatePhoto($event, index)">
                            <template v-if="photos[index]">
                                <img :src="photos[index].preview" :alt="`${label} preview`">
                                <div class="add-product-photo-actions">
                                    <span>{{ label }}</span>
                                    <button type="button" @click="openFilePicker(index)">Replace</button>
                                    <button type="button" @click="removePhoto(index)">Remove</button>
                                </div>
                            </template>
                            <button v-else class="add-product-upload-empty" type="button"
                                @click="openFilePicker(index)">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4" />
                                </svg>
                                <span>{{ label }}</span>
                            </button>
                        </div>
                    </div>
                </section>

                <p v-if="error" class="add-product-feedback add-product-error" role="alert">{{ error }}</p>
                <p v-if="success" class="add-product-feedback add-product-success" role="status">{{ success }}</p>

                <button class="add-product-save-button" type="submit" :disabled="loading">
                    {{ loading ? 'Saving…' : 'Save Product' }}
                </button>
            </div>
        </form>
    </main>
</template>
