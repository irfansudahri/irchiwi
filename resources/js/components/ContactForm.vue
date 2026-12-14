<script setup>
import { reactive, ref } from 'vue';

const props = defineProps({
    action: {
        type: String,
        required: true,
    },
    csrfToken: {
        type: String,
        required: true,
    },
    services: {
        type: Array,
        required: true,
    },
});

const formRef = ref(null);
const submitting = ref(false);
const statusMessage = ref('');
const statusType = ref(''); // 'success' | 'error'
const serverErrors = reactive({});

const form = reactive({
    name: '',
    email: '',
    company: '',
    service: props.services[0] ?? '',
    message: '',
    website: '',
});

function syncAriaOnBlur(event) {
    const el = event.target;
    if (!el.matches('input, select, textarea')) return;
    const isInvalid = !el.validity.valid;
    el.setAttribute('aria-invalid', isInvalid ? 'true' : 'false');
}

function clearFieldError(field, event) {
    delete serverErrors[field];
    const el = event.target;
    if (el.validity.valid) {
        el.setAttribute('aria-invalid', 'false');
    }
}

async function handleSubmit() {
    statusMessage.value = '';
    statusType.value = '';
    Object.keys(serverErrors).forEach((k) => delete serverErrors[k]);

    const formEl = formRef.value;
    if (formEl && !formEl.checkValidity()) {
        const firstInvalid = formEl.querySelector(':invalid');
        if (firstInvalid) {
            firstInvalid.setAttribute('aria-invalid', 'true');
            firstInvalid.focus();
        }
        return;
    }

    submitting.value = true;

    try {
        const response = await fetch(props.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': props.csrfToken,
            },
            body: JSON.stringify(form),
        });

        const data = await response.json().catch(() => ({}));

        if (response.status === 422 && data.errors) {
            Object.entries(data.errors).forEach(([field, messages]) => {
                serverErrors[field] = Array.isArray(messages) ? messages[0] : String(messages);
            });
            statusType.value = 'error';
            statusMessage.value = 'Mohon periksa kembali kolom yang ditandai.';
            return;
        }

        if (response.status === 429) {
            statusType.value = 'error';
            statusMessage.value = 'Terlalu banyak pengiriman dalam waktu singkat. Coba lagi satu menit lagi.';
            return;
        }

        if (!response.ok) {
            statusType.value = 'error';
            statusMessage.value = data.message || 'Terjadi kendala saat mengirim pesan. Silakan coba lagi.';
            return;
        }

        statusType.value = 'success';
        statusMessage.value = data.message || 'Terima kasih! Pesan Anda telah kami terima.';
        form.name = '';
        form.email = '';
        form.company = '';
        form.service = props.services[0] ?? '';
        form.message = '';
        formEl?.reset();
    } catch {
        statusType.value = 'error';
        statusMessage.value = 'Koneksi terganggu. Pastikan jaringan stabil lalu coba kembali.';
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <form
        ref="formRef"
        :action="action"
        method="POST"
        aria-labelledby="contact-form-heading"
        class="space-y-5"
        @submit.prevent="handleSubmit"
    >
        <input type="hidden" name="_token" :value="csrfToken" />

        <!-- Honeypot field hidden from users and assistive tech -->
        <div class="visually-hidden" aria-hidden="true">
            <label for="contact-website">Website</label>
            <input
                id="contact-website"
                v-model="form.website"
                type="text"
                name="website"
                tabindex="-1"
                autocomplete="off"
            />
        </div>

        <div
            v-if="statusMessage"
            role="status"
            aria-live="polite"
            class="rounded-xl border px-4 py-3 text-sm font-medium"
            :class="
                statusType === 'success'
                    ? 'border-teal-200 bg-teal-50 text-teal-900'
                    : 'border-red-200 bg-red-50 text-red-900'
            "
        >
            {{ statusMessage }}
        </div>

        <div>
            <label for="contact-name" class="mb-1.5 block text-sm font-semibold text-slate-900">
                Nama Lengkap <span aria-hidden="true" class="text-red-700">*</span>
            </label>
            <input
                id="contact-name"
                v-model="form.name"
                type="text"
                name="name"
                autocomplete="name"
                enterkeyhint="next"
                required
                minlength="2"
                maxlength="120"
                class="field-input"
                aria-invalid="false"
                @blur="syncAriaOnBlur"
                @input="clearFieldError('name', $event)"
            />
            <p class="field-error">Error: Masukkan nama lengkap minimal 2 karakter.</p>
            <p v-if="serverErrors.name" class="mt-1.5 text-sm text-red-700">{{ serverErrors.name }}</p>
        </div>

        <div>
            <label for="contact-email" class="mb-1 block text-sm font-semibold text-slate-900">
                Email Kerja <span aria-hidden="true" class="text-red-700">*</span>
            </label>
            <span id="contact-email-hint" class="mb-1.5 block text-xs text-slate-500">
                Format: nama@perusahaan.id
            </span>
            <input
                id="contact-email"
                v-model="form.email"
                type="email"
                name="email"
                autocomplete="email"
                spellcheck="false"
                enterkeyhint="next"
                required
                maxlength="160"
                aria-describedby="contact-email-hint"
                class="field-input"
                aria-invalid="false"
                @blur="syncAriaOnBlur"
                @input="clearFieldError('email', $event)"
            />
            <p class="field-error">Error: Masukkan alamat email yang valid (contoh: nama@perusahaan.id).</p>
            <p v-if="serverErrors.email" class="mt-1.5 text-sm text-red-700">{{ serverErrors.email }}</p>
        </div>

        <div>
            <label for="contact-company" class="mb-1.5 block text-sm font-semibold text-slate-900">
                Perusahaan / Organisasi <span class="font-normal text-slate-500">(opsional)</span>
            </label>
            <input
                id="contact-company"
                v-model="form.company"
                type="text"
                name="company"
                autocomplete="organization"
                enterkeyhint="next"
                maxlength="120"
                class="field-input"
                aria-invalid="false"
            />
        </div>

        <div>
            <label for="contact-service" class="mb-1.5 block text-sm font-semibold text-slate-900">
                Layanan yang Dibutuhkan <span aria-hidden="true" class="text-red-700">*</span>
            </label>
            <select
                id="contact-service"
                v-model="form.service"
                name="service"
                required
                class="field-input"
                aria-invalid="false"
                @change="clearFieldError('service', $event)"
            >
                <option v-for="item in services" :key="item" :value="item">
                    {{ item }}
                </option>
            </select>
            <p v-if="serverErrors.service" class="mt-1.5 text-sm text-red-700">{{ serverErrors.service }}</p>
        </div>

        <div>
            <label for="contact-message" class="mb-1 block text-sm font-semibold text-slate-900">
                Ringkasan Kebutuhan Proyek <span aria-hidden="true" class="text-red-700">*</span>
            </label>
            <span id="contact-message-hint" class="mb-1.5 block text-xs text-slate-500">
                Minimal 10 karakter. Sertakan target waktu atau tantangan utama jika ada.
            </span>
            <textarea
                id="contact-message"
                v-model="form.message"
                name="message"
                rows="4"
                required
                minlength="10"
                maxlength="2000"
                aria-describedby="contact-message-hint"
                class="field-input"
                aria-invalid="false"
                @blur="syncAriaOnBlur"
                @input="clearFieldError('message', $event)"
            ></textarea>
            <p class="field-error">Error: Jelaskan kebutuhan proyek minimal 10 karakter.</p>
            <p v-if="serverErrors.message" class="mt-1.5 text-sm text-red-700">{{ serverErrors.message }}</p>
        </div>

        <button
            type="submit"
            :disabled="submitting"
            class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-teal-800 px-6 py-3 text-base font-semibold text-white transition-colors hover:bg-teal-900 disabled:cursor-wait disabled:opacity-70"
        >
            {{ submitting ? 'Mengirim pesan…' : 'Kirim Permintaan Konsultasi' }}
        </button>
    </form>
</template>
