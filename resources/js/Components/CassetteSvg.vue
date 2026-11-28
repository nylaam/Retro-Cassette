<script setup>
const props = defineProps({
    color: { type: String, default: 'teal' },
    title: { type: String, default: '' },
})

const warna = {
    teal: '#28645d',
    purple: '#82719b',
    gold: '#d4a440',
    mustard: '#d4a440',
    coral: '#ce543d',
}
</script>

<template>
    <svg viewBox="0 0 320 200" class="w-full" role="img" :aria-label="`Kaset ${title}`">
        <rect x="1" y="1" width="318" height="198" rx="12" :fill="warna[color] ?? warna.teal" stroke="#292c27" stroke-width="2" />
        <rect x="14" y="13" width="288" height="126" rx="8" fill="#fffcf5" />
        <path d="M20 128 L300 128" stroke="#d5cdbb" stroke-width="1" stroke-dasharray="3 3" />
        <rect x="14" y="13" width="288" height="10" rx="3" :fill="warna[color] ?? warna.teal" />
        <text x="27" y="38" font-family="'Space Mono', monospace" font-weight="700" font-size="10" fill="#292c27">RVC / MIXTAPE</text>
        <text x="271" y="39" font-family="'Space Mono', monospace" font-weight="700" font-size="13" fill="#292c27">A</text>
        <text x="27" y="74" font-family="Caveat, cursive" font-weight="700" font-size="28" fill="#292c27">{{ title.length > 22 ? title.slice(0, 21) + '…' : title }}</text>
        <rect x="56" y="86" width="204" height="41" rx="20" fill="#292c27" />
        <g v-for="x in [83, 233]" :key="x">
            <circle :cx="x" cy="106" r="17" fill="#eae3d2" />
            <circle :cx="x" cy="106" r="7" fill="#292c27" />
        </g>
        <rect x="124" y="96" width="68" height="20" rx="4" fill="#65675c" />
        <rect v-for="x in [130, 140, 150, 160, 170, 180]" :key="x" :x="x" y="99" width="2" height="14" fill="#eae3d2" />
        <rect x="75" y="151" width="166" height="36" rx="8" fill="#292c27" />
        <circle cx="94" cy="168" r="4" fill="#eae3d2" />
        <circle cx="222" cy="168" r="4" fill="#eae3d2" />
        <rect x="16" y="157" width="53" height="27" rx="4" fill="#fffcf5" />
        <text x="20" y="175" font-family="'Space Mono', monospace" font-weight="700" font-size="12" fill="#292c27">C—60</text>
        <circle v-for="p in [[8, 8], [307, 8], [8, 187], [307, 187]]" :key="p.join()" :cx="p[0]" :cy="p[1]" r="3" fill="#292c27" />
    </svg>
</template>
