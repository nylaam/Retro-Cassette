<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import CassetteSvg from '@/Components/CassetteSvg.vue'
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref, watch, nextTick } from 'vue'
const props = defineProps({ cassette: { type: Object, required: true } })
const index = ref(0)
const playing = ref(false)
const playerFrame = ref(null)
const tracks = computed(() => props.cassette.tracks || [])
const current = computed(() => tracks.value[index.value] || null)
const videoUrl = computed(() => current.value?.source_type === 'youtube' && current.value.source_id ? `https://www.youtube-nocookie.com/embed/${encodeURIComponent(current.value.source_id)}?enablejsapi=1&autoplay=0&controls=1&rel=0` : null)
function sendPlayerCommand(command) {
    playerFrame.value?.contentWindow?.postMessage(JSON.stringify({ event: 'command', func: command, args: [] }), '*')
}
function syncPlayback() { if (playing.value) sendPlayerCommand('playVideo') }
function selectTrack(i){ if(!tracks.value.length)return; index.value=(i+tracks.value.length)%tracks.value.length; playing.value=true }
watch(playing, async value => { await nextTick(); sendPlayerCommand(value ? 'playVideo' : 'pauseVideo') })
watch(() => props.cassette.id, () => { index.value=0; playing.value=false })
const duration = value => { const n=Math.max(0,Math.round(value||0)); return `${Math.floor(n/60)}:${String(n%60).padStart(2,'0')}` }
</script>
<template>
    <Head :title="cassette.title" />
    <AuthenticatedLayout>
        <section class="mx-auto max-w-[1120px] px-4 pb-14 pt-9 lg:px-8 lg:pt-12">
            <div class="flex flex-wrap items-center justify-between gap-3"><Link :href="route('shelf.index')" class="text-xs font-bold text-muted hover:text-teal">← BACK TO MY SHELF</Link><Link v-if="cassette.user_id === $page.props.auth.user.id" :href="route('cassettes.edit',cassette.id)" class="btn-secondary !py-2 !text-xs">Edit cassette ✎</Link></div>
            <div class="mt-7 grid gap-7 lg:grid-cols-[1.1fr_.9fr]">
                <section class="rounded-[24px] border border-[#c9c0ad] bg-[#e9e1d1] p-4 shadow-[0_7px_0_#d5cdbb] sm:p-7">
                    <div class="flex items-center justify-between px-1"><span class="font-mono text-[10px] font-bold tracking-[.18em] text-muted">RETRO CASSETTE · STEREO</span><span class="h-2 w-2 rounded-full bg-coral shadow-[0_0_0_4px_#ce543d20]"></span></div>
                    <div class="mt-5 rounded-[18px] border-2 border-[#292c27] bg-[#353a34] p-4 shadow-inner sm:p-6"><div class="mb-4 flex items-center justify-between font-mono text-[9px] tracking-widest text-[#d6e1b2]">PLAYBACK DECK <span>REC / PLAY</span></div><div class="mx-auto max-w-[520px]"><CassetteSvg :color="cassette.color" :title="cassette.title" /></div><div class="mt-4 flex items-center justify-between rounded-lg bg-[#d6e1b2] px-4 py-3 font-mono text-xs text-[#243c32]"><span class="truncate">{{ current?.title || 'NO TAPE LOADED' }}</span><span class="ml-3 shrink-0">{{ playing ? '▶ PLAY' : '■ STOP' }}</span></div></div>
                    <div class="mt-5 flex items-center justify-center gap-3"><button @click="selectTrack(index-1)" :disabled="!tracks.length" aria-label="Previous track" class="grid h-12 w-12 place-items-center rounded-full border border-ink bg-paper text-lg shadow-[0_3px_0_#c9c0ad] hover:-translate-y-0.5 disabled:opacity-40">|◀</button><button @click="playing=!playing" :disabled="!current" :aria-label="playing ? 'Pause' : 'Play'" class="grid h-16 w-16 place-items-center rounded-full border-2 border-ink bg-coral text-2xl text-paper shadow-[0_4px_0_#292c27] hover:-translate-y-0.5 disabled:opacity-40">{{ playing ? 'Ⅱ' : '▶' }}</button><button @click="selectTrack(index+1)" :disabled="!tracks.length" aria-label="Next track" class="grid h-12 w-12 place-items-center rounded-full border border-ink bg-paper text-lg shadow-[0_3px_0_#c9c0ad] hover:-translate-y-0.5 disabled:opacity-40">▶|</button></div>
                    <p class="mt-4 text-center font-mono text-[9px] tracking-widest text-muted">SIDE A → SIDE B · KEEP THE MUSIC CLOSE</p>
                </section>
                <div class="space-y-5"><div><p class="eyebrow">NOW PLAYING / YOUR MIXTAPE</p><h1 class="mt-2 text-3xl font-extrabold tracking-[-.04em] sm:text-4xl">{{ cassette.title }}<span class="text-coral">.</span></h1><p v-if="cassette.note" class="mt-2 font-hand text-2xl font-semibold text-muted">“{{ cassette.note }}”</p><p v-else class="mt-2 text-sm text-muted">A collection made to be played again.</p></div>
                    <div class="panel p-5"><div class="flex items-center justify-between"><h2 class="font-mono text-sm font-bold">TRACKLIST</h2><span class="font-mono text-[10px] text-muted">{{ tracks.length }} TRACKS</span></div><div v-if="!tracks.length" class="py-9 text-center"><p class="font-hand text-2xl font-bold">It's quiet in here.</p><p class="mt-1 text-xs text-muted">This cassette doesn't have any tracks yet.</p></div><ol v-else class="mt-3 divide-y divide-line"> <li v-for="(track,i) in tracks" :key="track.id" class="flex items-center gap-3 py-3"><span class="w-7 font-mono text-[10px] text-muted">{{ String(i+1).padStart(2,'0') }}</span><button @click="selectTrack(i)" class="min-w-0 flex-1 text-left"><span class="block truncate text-sm font-bold" :class="index===i?'text-teal':''">{{ track.title }}</span><span class="mt-0.5 block truncate text-xs text-muted">{{ track.artist }} · Side {{ track.side }}</span></button><span class="font-mono text-[10px] text-muted">{{ duration(track.duration_sec) }}</span><span v-if="index===i" class="text-teal">♫</span></li></ol></div>
                    <div class="panel p-5"><div class="flex items-center justify-between"><h2 class="font-mono text-xs font-bold">YOUTUBE PLAYER</h2><span class="rounded-full bg-lcd px-2 py-1 font-mono text-[9px] text-dark">EMBED</span></div><div v-if="videoUrl" class="mt-3 aspect-video overflow-hidden rounded-xl bg-ink"><iframe ref="playerFrame" :key="videoUrl" :src="videoUrl" @load="syncPlayback" class="h-full w-full" title="YouTube audio player" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div><p v-else class="mt-3 rounded-xl bg-soft p-4 text-xs leading-5 text-muted">Choose a track from the list to load its YouTube player. The player remains visible to comply with YouTube embed requirements.</p><p class="mt-2 text-[10px] leading-4 text-muted">Playback is provided by YouTube. Availability and playback controls may depend on the source video.</p></div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
