<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import CassetteSvg from '@/Components/CassetteSvg.vue'
import Modal from '@/Components/Modal.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
const props = defineProps({ cassettes: { type: Array, default: () => [] } })
const labels = { private: 'PRIVATE', friends: 'FRIENDS', public: 'PUBLIC' }
const filter = ref('all')
const tabs = computed(() => [{ key: 'all', name: 'All tapes', count: props.cassettes.length }, ...Object.entries(labels).map(([key, name]) => ({ key, name, count: props.cassettes.filter(c => c.visibility === key).length }))])
const visible = computed(() => filter.value === 'all' ? props.cassettes : props.cassettes.filter(c => c.visibility === filter.value))
const selected = ref(null), showDelete = ref(false), deleting = ref(false)
const duration = seconds => { const s = Math.round(seconds || 0); return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}` }
function removeCassette() { router.delete(route('cassettes.destroy', selected.value.id), { preserveScroll: true, onStart: () => deleting.value = true, onSuccess: () => showDelete.value = false, onFinish: () => deleting.value = false }) }
</script>
<template>
    <Head title="My cassette shelf" />
    <AuthenticatedLayout>
        <section class="mx-auto max-w-[1240px] px-4 pb-8 pt-10 lg:px-8 lg:pt-14">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div><p class="eyebrow">YOUR LITTLE CORNER OF MUSIC · VOL. 01</p><h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em] sm:text-5xl">The cassette shelf<span class="text-coral">.</span></h1><p class="mt-3 max-w-lg text-sm leading-6 text-muted">Every tape holds a mood, a memory, or someone you thought of. Pick one and press play.</p></div>
                <Link :href="route('cassettes.create')" class="btn-primary self-start md:self-auto"><span class="text-lg">＋</span> Make a cassette</Link>
            </div>
            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-b border-line pb-3">
                <div class="flex flex-wrap gap-2"><button v-for="tab in tabs" :key="tab.key" @click="filter = tab.key" class="rounded-full px-4 py-2 text-xs font-bold" :class="filter === tab.key ? 'bg-ink text-paper' : 'text-muted hover:bg-soft'">{{ tab.name }} <span class="ml-1 opacity-60">{{ tab.count }}</span></button></div>
                <span class="font-mono text-[10px] tracking-wider text-muted">LATEST FIRST ↘</span>
            </div>
            <div v-if="!cassettes.length" class="panel mt-8 flex flex-col items-center px-6 py-14 text-center">
                <div class="mb-5 w-52"><CassetteSvg color="coral" title="Your first mixtape" /></div><p class="font-hand text-4xl font-bold">A blank tape, a thousand possibilities.</p><p class="mt-2 text-sm text-muted">Start collecting the songs that sound like you.</p><Link :href="route('cassettes.create')" class="btn-primary mt-6">Create your first tape ↗</Link>
            </div>
            <div v-else class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <article v-for="(tape, index) in visible" :key="tape.id" class="group panel overflow-hidden p-5 transition duration-300 hover:-translate-y-1 hover:shadow-[0_9px_0_#d8cfbd]">
                    <div class="flex items-center justify-between"><span class="eyebrow">SIDE A / NO. {{ String(index + 1).padStart(2,'0') }}</span><span class="rounded-full bg-soft px-3 py-1 font-mono text-[9px] font-bold tracking-wider text-muted">{{ labels[tape.visibility] || 'PRIVATE' }}</span></div>
                    <Link :href="route('cassettes.show', tape.id)" class="mt-5 block" :aria-label="`Play ${tape.title}`"><CassetteSvg :color="tape.color" :title="tape.title" /></Link>
                    <div class="mt-4 flex items-start justify-between gap-3"><div class="min-w-0"><h2 class="truncate text-lg font-extrabold">{{ tape.title }}</h2><p class="mt-1 text-xs text-muted">{{ tape.tracks_count }} tracks <span class="mx-1">·</span> {{ duration(tape.tracks_sum_duration_sec) }}</p></div><Link :href="route('cassettes.show', tape.id)" class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-teal text-lg text-paper transition group-hover:rotate-[-12deg]">▶</Link></div>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-3"><Link :href="route('cassettes.edit', tape.id)" class="text-xs font-bold text-teal hover:underline">Edit tape</Link><button class="text-xs font-semibold text-error hover:underline" @click="selected = tape; showDelete = true">Remove</button></div>
                </article>
                <Link :href="route('cassettes.create')" class="flex min-h-[300px] flex-col items-center justify-center rounded-[18px] border-2 border-dashed border-[#c9c0ad] bg-[#f1eadb]/70 p-8 text-center transition hover:border-teal hover:bg-[#eae3d2]"><span class="grid h-14 w-14 place-items-center rounded-full border border-line bg-paper text-3xl text-teal">＋</span><span class="mt-5 font-hand text-3xl font-bold">One more for the shelf?</span><span class="mt-2 text-xs text-muted">Make a new soundtrack for a new chapter.</span></Link>
            </div>
        </section>
        <Modal :show="showDelete" max-width="md" @close="showDelete = false"><div class="bg-paper p-7"><p class="eyebrow">ARE YOU SURE?</p><h2 class="mt-2 font-mono text-xl font-bold">Retire this tape?</h2><p class="mt-3 text-sm leading-6 text-muted">“{{ selected?.title }}” and its tracks will be permanently deleted. This can't be undone.</p><div class="mt-7 flex justify-end gap-3"><button class="btn-secondary" @click="showDelete = false">Keep it</button><button class="rounded-full bg-error px-5 py-3 text-sm font-bold text-paper disabled:opacity-50" :disabled="deleting" @click="removeCassette">{{ deleting ? 'Removing…' : 'Yes, remove' }}</button></div></div></Modal>
    </AuthenticatedLayout>
</template>
