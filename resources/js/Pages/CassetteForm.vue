<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import CassetteSvg from '@/Components/CassetteSvg.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'
const props = defineProps({ cassette: { type: Object, default: null } })
const editing = computed(() => !!props.cassette)
const form = useForm({
    title: props.cassette?.title ?? '', color: props.cassette?.color ?? 'coral', note: props.cassette?.note ?? '',
    visibility: props.cassette?.visibility ?? 'private',
    tracks: (props.cassette?.tracks ?? []).map(t => ({ title:t.title, artist:t.artist, duration_sec:t.duration_sec ?? 0, source_type:t.source_type ?? 'youtube', source_id:t.source_id, side:t.side ?? 'A' })),
})
const colors = [{key:'coral',name:'Burnt coral',hex:'#ce543d'},{key:'teal',name:'Deep teal',hex:'#28645d'},{key:'purple',name:'Dusty violet',hex:'#82719b'},{key:'mustard',name:'Golden hour',hex:'#d4a440'}]
function addTrack(){ if(form.tracks.length < 30) form.tracks.push({title:'',artist:'',duration_sec:0,source_type:'youtube',source_id:'',side:'A'}) }
function removeTrack(index){form.tracks.splice(index,1)}
function save(){ editing.value ? form.put(route('cassettes.update',props.cassette.id)) : form.post(route('cassettes.store')) }
</script>
<template>
    <Head :title="editing ? 'Edit cassette' : 'Make a cassette'" />
    <AuthenticatedLayout>
        <section class="mx-auto max-w-[1080px] px-4 pb-14 pt-9 lg:px-8 lg:pt-12">
            <Link :href="route('shelf.index')" class="text-xs font-bold text-muted hover:text-teal">← BACK TO SHELF</Link>
            <div class="mt-5 grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-start">
                <div class="lg:sticky lg:top-28"><p class="eyebrow">{{ editing ? 'REWORK YOUR MIXTAPE' : 'A NEW MIXTAPE BEGINS' }}</p><h1 class="mt-3 text-4xl font-extrabold tracking-[-.05em]">{{ editing ? 'Make it yours.' : 'Build your tape.' }}</h1><p class="mt-3 max-w-sm text-sm leading-6 text-muted">Give this collection a name, a color, and a little note. The best mixtapes always have a story.</p>
                    <div class="panel mt-8 p-5"><div class="flex items-center justify-between"><span class="eyebrow">LIVE PREVIEW</span><span class="font-mono text-[10px] text-muted">C—60 / SIDE A</span></div><div class="mt-4"><CassetteSvg :color="form.color" :title="form.title || 'Your mixtape title'" /></div><p class="mt-3 min-h-6 font-hand text-2xl font-bold text-ink">{{ form.note || 'A little note goes here…' }}</p></div>
                </div>
                <form @submit.prevent="save" class="space-y-6">
                    <section class="panel p-6 sm:p-7"><div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-teal font-mono text-xs font-bold text-paper">01</span><div><p class="eyebrow">THE LABEL</p><h2 class="font-mono text-lg font-bold">Tape details</h2></div></div>
                        <label class="mt-6 block text-sm font-bold">Cassette title <span class="text-coral">*</span><input v-model="form.title" maxlength="40" required placeholder="e.g. songs for the long way home" class="field mt-2"><span class="mt-1 block text-right text-[10px] text-muted">{{ form.title.length }}/40</span><span v-if="form.errors.title" class="text-xs text-error">{{ form.errors.title }}</span></label>
                        <div class="mt-5"><p class="text-sm font-bold">Choose a shell color</p><div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4"><button v-for="color in colors" :key="color.key" type="button" @click="form.color=color.key" class="rounded-xl border p-3 text-left" :class="form.color===color.key?'border-ink bg-soft ring-1 ring-ink':'border-line hover:bg-soft/60'"><span class="mb-2 block h-8 rounded-lg" :style="{backgroundColor:color.hex}"></span><span class="text-[11px] font-bold">{{ color.name }}</span></button></div><span v-if="form.errors.color" class="text-xs text-error">{{ form.errors.color }}</span></div>
                        <label class="mt-5 block text-sm font-bold">Handwritten note <span class="font-normal text-muted">· optional</span><textarea v-model="form.note" maxlength="200" rows="2" placeholder="For the days that feel like summer…" class="field mt-2 resize-none"></textarea><span v-if="form.errors.note" class="text-xs text-error">{{ form.errors.note }}</span></label>
                        <label class="mt-5 block text-sm font-bold">Who can see this tape?<select v-model="form.visibility" class="field mt-2"><option value="private">Private — just me</option><option value="friends">Friends</option><option value="public">Public — anyone logged in</option></select></label>
                    </section>
                    <section class="panel p-6 sm:p-7"><div class="flex items-center justify-between gap-3"><div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-full bg-coral font-mono text-xs font-bold text-paper">02</span><div><p class="eyebrow">THE TRACKLIST</p><h2 class="font-mono text-lg font-bold">Add your songs</h2></div></div><span class="font-mono text-xs text-muted">{{ form.tracks.length }}/30</span></div>
                        <p class="mt-3 text-xs leading-5 text-muted">Add YouTube video details below. Paste the video ID (the part after <span class="font-mono">youtu.be/</span> or <span class="font-mono">v=</span>). Audio is streamed by YouTube; no MP3 files are uploaded.</p>
                        <div v-if="!form.tracks.length" class="mt-5 rounded-xl border border-dashed border-line bg-cream/60 px-4 py-8 text-center"><p class="font-hand text-2xl font-bold">Your tracklist is waiting.</p><p class="mt-1 text-xs text-muted">Add the songs that belong on this tape.</p></div>
                        <div v-for="(track,i) in form.tracks" :key="i" class="mt-4 rounded-xl border border-line bg-[#faf6ec] p-4"><div class="mb-3 flex items-center justify-between"><span class="font-mono text-[10px] font-bold tracking-wider text-teal">TRACK {{ String(i+1).padStart(2,'0') }}</span><button type="button" class="text-xs font-bold text-error" @click="removeTrack(i)">Remove ×</button></div><div class="grid gap-3 sm:grid-cols-2"><label class="text-xs font-bold">Song title<input v-model="track.title" required class="field mt-1" placeholder="Song title"></label><label class="text-xs font-bold">Artist<input v-model="track.artist" required class="field mt-1" placeholder="Artist name"></label><label class="text-xs font-bold">YouTube video ID<input v-model="track.source_id" required class="field mt-1 font-mono" placeholder="dQw4w9WgXcQ"></label><label class="text-xs font-bold">Duration (seconds)<input v-model.number="track.duration_sec" type="number" min="0" class="field mt-1" placeholder="240"></label><label class="text-xs font-bold sm:col-span-2">Cassette side<select v-model="track.side" class="field mt-1"><option value="A">Side A</option><option value="B">Side B</option></select></label></div></div>
                        <button type="button" @click="addTrack" :disabled="form.tracks.length>=30" class="btn-secondary mt-4 w-full disabled:opacity-40">＋ Add a track</button>
                        <p v-if="form.errors.tracks" class="mt-2 text-xs text-error">{{ form.errors.tracks }}</p>
                    </section>
                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end"><Link :href="route('shelf.index')" class="btn-secondary">Cancel</Link><button :disabled="form.processing" class="btn-primary disabled:opacity-50">{{ form.processing ? 'Saving…' : (editing ? 'Save changes' : 'Save to my shelf') }} <span>↗</span></button></div>
                </form>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
