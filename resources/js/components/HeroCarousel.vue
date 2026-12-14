<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    slides: {
        type: Array,
        required: true,
    },
});

const trackRef = ref(null);
const activeIndex = ref(0);
const statusAnnouncement = ref('');

let settledIndex = 0;
let pendingTarget = null;
let rafId = null;
let scrollDebounceId = null;
const supportsScrollEnd = typeof window !== 'undefined' && 'onscrollend' in window;

function getNearestIndex() {
    const track = trackRef.value;
    if (!track || track.clientWidth === 0) return 0;
    return Math.max(0, Math.min(props.slides.length - 1, Math.round(track.scrollLeft / track.clientWidth)));
}

function scrollToIndex(targetIndex) {
    const track = trackRef.value;
    if (!track) return;

    const total = props.slides.length;
    const wrapped = ((targetIndex % total) + total) % total;
    pendingTarget = wrapped;
    activeIndex.value = wrapped;

    const slideEl = track.children[wrapped];
    if (!slideEl) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    track.scrollTo({
        left: slideEl.offsetLeft,
        behavior: prefersReducedMotion ? 'auto' : 'smooth',
    });

    if (prefersReducedMotion) {
        onScrollSettled();
    }
}

function goPrevious() {
    const base = pendingTarget !== null ? pendingTarget : getNearestIndex();
    scrollToIndex(base - 1);
}

function goNext() {
    const base = pendingTarget !== null ? pendingTarget : getNearestIndex();
    scrollToIndex(base + 1);
}

function onScrollSettled() {
    const current = getNearestIndex();
    pendingTarget = null;
    activeIndex.value = current;

    if (current !== settledIndex) {
        settledIndex = current;
        statusAnnouncement.value = `Slide ${current + 1} dari ${props.slides.length}: ${props.slides[current]?.title ?? ''}`;
    }
}

function onTrackScroll() {
    if (pendingTarget === null && rafId === null) {
        rafId = window.requestAnimationFrame(() => {
            rafId = null;
            const nearest = getNearestIndex();
            if (nearest !== activeIndex.value) {
                activeIndex.value = nearest;
            }
        });
    }

    if (!supportsScrollEnd) {
        window.clearTimeout(scrollDebounceId);
        scrollDebounceId = window.setTimeout(onScrollSettled, 140);
    }
}

onMounted(() => {
    const track = trackRef.value;
    if (!track) return;

    track.addEventListener('scroll', onTrackScroll, { passive: true });
    if (supportsScrollEnd) {
        track.addEventListener('scrollend', onScrollSettled);
    }
});

onBeforeUnmount(() => {
    const track = trackRef.value;
    if (track) {
        track.removeEventListener('scroll', onTrackScroll);
        if (supportsScrollEnd) {
            track.removeEventListener('scrollend', onScrollSettled);
        }
    }
    if (rafId !== null) window.cancelAnimationFrame(rafId);
    window.clearTimeout(scrollDebounceId);
});
</script>

<template>
    <section
        class="hero-carousel relative w-full overflow-hidden bg-slate-950 text-white"
        aria-roledescription="carousel"
        aria-label="Sorotan kapabilitas rekayasa perangkat lunak Irchiwi"
    >
        <!-- Previous / Next controls precede track in DOM order per carousel accessibility guidance -->
        <div class="pointer-events-none absolute inset-x-0 top-1/2 z-20 flex -translate-y-1/2 items-center justify-between px-3 sm:px-6 lg:px-10">
            <button
                type="button"
                aria-label="Slide sebelumnya"
                class="carousel-ctrl pointer-events-auto inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-slate-950/65 text-white backdrop-blur-md transition hover:bg-slate-900"
                @click="goPrevious"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </button>

            <button
                type="button"
                aria-label="Slide berikutnya"
                class="carousel-ctrl pointer-events-auto inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/30 bg-slate-950/65 text-white backdrop-blur-md transition hover:bg-slate-900"
                @click="goNext"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        </div>

        <div
            ref="trackRef"
            class="carousel-track flex overflow-x-auto"
            tabindex="0"
            role="group"
            aria-label="Daftar slide utama"
        >
            <article
                v-for="(slide, index) in slides"
                :key="slide.id"
                role="group"
                aria-roledescription="slide"
                :aria-label="`${index + 1} dari ${slides.length}`"
                class="carousel-slide relative min-h-[540px] w-full shrink-0 sm:min-h-[600px] lg:min-h-[640px]"
            >
                <img
                    :src="slide.image"
                    :alt="slide.imageAlt"
                    width="1600"
                    height="900"
                    :fetchpriority="index === 0 ? 'high' : 'low'"
                    :loading="index === 0 ? undefined : 'lazy'"
                    class="absolute inset-0 h-full w-full object-cover object-center"
                />

                <!-- Directional dark scrim for guaranteed WCAG AA text contrast over real photography -->
                <div
                    class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/68 to-slate-950/25"
                    aria-hidden="true"
                />

                <div class="container-fluid relative z-10 flex h-full min-h-[540px] items-center py-20 sm:min-h-[600px] sm:py-24 lg:min-h-[640px]">
                    <div class="max-w-3xl px-8 sm:px-10 lg:px-12">
                        <p class="inline-flex items-center rounded-full border border-teal-400/40 bg-teal-950/75 px-3.5 py-1 text-xs font-semibold tracking-wide text-teal-200 backdrop-blur-sm">
                            {{ slide.eyebrow }}
                        </p>

                        <h1
                            v-if="index === 0"
                            id="main-content"
                            tabindex="-1"
                            class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.08]"
                        >
                            {{ slide.title }}
                        </h1>
                        <h2
                            v-else
                            class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.08]"
                        >
                            {{ slide.title }}
                        </h2>

                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-stone-200 sm:text-lg">
                            {{ slide.subtitle }}
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a
                                :href="slide.primaryHref"
                                class="inline-flex min-h-12 items-center rounded-xl bg-teal-600 px-6 py-3 text-base font-semibold text-white transition-colors hover:bg-teal-500"
                            >
                                {{ slide.primaryLabel }}
                            </a>
                            <a
                                :href="slide.secondaryHref"
                                class="inline-flex min-h-12 items-center rounded-xl border border-white/35 bg-slate-950/45 px-6 py-3 text-base font-semibold text-white backdrop-blur-sm transition-colors hover:bg-white/15"
                            >
                                {{ slide.secondaryLabel }}
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <p class="visually-hidden" role="status" aria-live="polite">
            {{ statusAnnouncement }}
        </p>

        <nav
            class="absolute inset-x-0 bottom-5 z-20 flex items-center justify-center gap-2"
            aria-label="Pilih slide"
        >
            <button
                v-for="(slide, index) in slides"
                :key="slide.id"
                type="button"
                :aria-label="`Buka slide ${index + 1}: ${slide.eyebrow}`"
                :aria-current="activeIndex === index ? 'true' : undefined"
                class="carousel-marker flex min-h-8 min-w-8 items-center justify-center p-2"
                @click="scrollToIndex(index)"
            >
                <span
                    aria-hidden="true"
                    class="block h-2.5 rounded-full transition-all"
                    :class="
                        activeIndex === index
                            ? 'w-8 bg-teal-400 ring-2 ring-white/80'
                            : 'w-2.5 bg-white/55 hover:bg-white/85'
                    "
                />
            </button>
        </nav>
    </section>
</template>
