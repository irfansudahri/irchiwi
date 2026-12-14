<script setup>
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    projects: {
        type: Array,
        required: true,
    },
});

const selectedCategory = ref('Semua');
const activeProject = ref(null);
const dialogRef = ref(null);

const categories = computed(() => {
    const unique = new Set(props.projects.map((p) => p.category));
    return ['Semua', ...Array.from(unique)];
});

const filteredProjects = computed(() => {
    if (selectedCategory.value === 'Semua') {
        return props.projects;
    }
    return props.projects.filter((p) => p.category === selectedCategory.value);
});

function openProject(project) {
    activeProject.value = project;
    if (dialogRef.value && !dialogRef.value.open) {
        dialogRef.value.showModal();
    }
}

function handleDialogClose() {
    if (dialogRef.value) {
        dialogRef.value.returnValue = '';
    }
}

// Progressive light-dismiss fallback for browsers without native closedby="any"
onMounted(() => {
    const dialog = dialogRef.value;
    if (!dialog || 'closedBy' in HTMLDialogElement.prototype) {
        return;
    }

    const isOutside = (e) => {
        const rect = dialog.getBoundingClientRect();
        return (
            e.clientX < rect.left ||
            e.clientX > rect.right ||
            e.clientY < rect.top ||
            e.clientY > rect.bottom
        );
    };

    let pressedOutside = false;
    dialog.addEventListener('pointerdown', (e) => {
        pressedOutside = isOutside(e);
    });
    dialog.addEventListener('pointerup', (e) => {
        if (pressedOutside && isOutside(e)) {
            dialog.close();
        }
    });
});
</script>

<template>
    <div>
        <div class="mb-8 flex flex-wrap gap-2" role="group" aria-label="Filter kategori portofolio">
            <button
                v-for="category in categories"
                :key="category"
                type="button"
                :aria-pressed="selectedCategory === category ? 'true' : 'false'"
                class="min-h-11 rounded-full border px-4 py-2 text-sm font-medium transition-colors"
                :class="
                    selectedCategory === category
                        ? 'border-teal-800 bg-teal-800 text-white'
                        : 'border-stone-300 bg-white text-slate-700 hover:border-slate-400 hover:text-slate-950'
                "
                @click="selectedCategory = category"
            >
                {{ category }}
            </button>
        </div>

        <p v-if="filteredProjects.length === 0" class="rounded-xl border border-stone-200 bg-white p-8 text-center text-slate-600">
            Belum ada proyek untuk kategori ini.
        </p>

        <ul v-else class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" role="list">
            <li
                v-for="project in filteredProjects"
                :key="project.id"
                class="reveal-on-scroll flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-6 transition-colors hover:border-teal-700/50"
            >
                <div>
                    <div class="mb-4 flex items-center justify-between gap-2 text-xs font-semibold uppercase tracking-wide text-teal-800">
                        <span>{{ project.category }}</span>
                        <span class="text-slate-500">{{ project.year }}</span>
                    </div>

                    <h3 class="text-xl font-bold tracking-tight text-slate-950">
                        {{ project.title }}
                    </h3>
                    <p class="mt-1 text-sm font-medium text-slate-500">
                        {{ project.client_name }}
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        {{ project.summary }}
                    </p>
                </div>

                <div class="mt-6 border-t border-stone-100 pt-4">
                    <ul class="mb-4 flex flex-wrap gap-1.5" aria-label="Teknologi yang digunakan" role="list">
                        <li
                            v-for="tech in project.tech_stack"
                            :key="tech"
                            class="rounded-md bg-stone-100 px-2.5 py-1 text-xs font-medium text-slate-700"
                        >
                            {{ tech }}
                        </li>
                    </ul>

                    <button
                        type="button"
                        class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-teal-800 hover:text-teal-950"
                        @click="openProject(project)"
                    >
                        Lihat studi kasus
                        <span class="visually-hidden"> {{ project.title }}</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </div>
            </li>
        </ul>

        <!-- Native modal dialog: browser manages focus trap, inert backdrop, Esc, and focus return -->
        <dialog
            ref="dialogRef"
            closedby="any"
            aria-labelledby="project-dialog-title"
            @close="handleDialogClose"
        >
            <div v-if="activeProject" class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-teal-800">
                            {{ activeProject.category }} · {{ activeProject.year }}
                        </p>
                        <h1 id="project-dialog-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-950">
                            {{ activeProject.title }}
                        </h1>
                        <p class="mt-1 text-sm font-medium text-slate-500">
                            Klien: {{ activeProject.client_name }}
                        </p>
                    </div>

                    <form method="dialog">
                        <button
                            value="close"
                            autofocus
                            aria-label="Tutup detail proyek"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-stone-200 text-slate-600 hover:bg-stone-100 hover:text-slate-950"
                        >
                            <span aria-hidden="true">✕</span>
                        </button>
                    </form>
                </div>

                <p class="mt-5 text-base leading-relaxed text-slate-700">
                    {{ activeProject.description }}
                </p>

                <div class="mt-6">
                    <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Stack Teknologi
                    </h2>
                    <ul class="mt-2 flex flex-wrap gap-2" role="list">
                        <li
                            v-for="tech in activeProject.tech_stack"
                            :key="tech"
                            class="rounded-md border border-stone-200 bg-stone-50 px-3 py-1 text-xs font-semibold text-slate-800"
                        >
                            {{ tech }}
                        </li>
                    </ul>
                </div>

                <div class="mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-stone-100 pt-5">
                    <a
                        v-if="activeProject.live_url"
                        :href="activeProject.live_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 items-center rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-stone-50"
                    >
                        Kunjungi Tautan
                    </a>
                    <a
                        href="#kontak"
                        class="inline-flex min-h-11 items-center rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-900"
                        @click="dialogRef?.close()"
                    >
                        Diskusikan Proyek Serupa
                    </a>
                </div>
            </div>
        </dialog>
    </div>
</template>
