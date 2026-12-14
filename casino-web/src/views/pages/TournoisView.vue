
<script setup>
import { ref, computed } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import Navbar from '@/components/layouts/Navbar.vue'
import Footer from '@/components/layouts/Footer.vue'

const router = useRouter()
const authStore = useAuthStore()

const activeTab = ref('tous')

const isAuthenticated = computed(() => authStore.isAuthenticated)

const tournaments = ref([
    {
        id: 1,
        name: 'Royal Gold Championship',
        game: 'Royal Slots',
        category: 'Machines à sous',
        type: 'public',
        status: 'en_cours',
        date: '14 décembre 2026',
        endDate: '18 décembre 2026',
        participants: 128,
        maxParticipants: 200,
        prize: '50 000',
        entry: 'Gratuit',
        icon: '🎰',
        featured: true
    },
    {
        id: 2,
        name: 'Blackjack Masters',
        game: 'Blackjack Elite',
        category: 'Blackjack',
        type: 'public',
        status: 'a_venir',
        date: '17 décembre 2026',
        endDate: '20 décembre 2026',
        participants: 64,
        maxParticipants: 100,
        prize: '25 000',
        entry: 'Gratuit',
        icon: '🃏',
        featured: false
    },
    {
        id: 3,
        name: 'Royal Roulette Cup',
        game: 'Royal Roulette',
        category: 'Roulette',
        type: 'public',
        status: 'a_venir',
        date: '20 décembre 2026',
        endDate: '22 décembre 2026',
        participants: 45,
        maxParticipants: 100,
        prize: '15 000',
        entry: 'Gratuit',
        icon: '🎡',
        featured: false
    },
    {
        id: 4,
        name: 'Diamond VIP Tournament',
        game: 'Poker Royal',
        category: 'Poker',
        type: 'prive',
        status: 'a_venir',
        date: '25 décembre 2026',
        endDate: '26 décembre 2026',
        participants: 12,
        maxParticipants: 30,
        prize: '100 000',
        entry: 'Invitation VIP',
        icon: '💎',
        featured: false
    },
    {
        id: 5,
        name: 'Lucky Seven Challenge',
        game: 'Lucky Seven',
        category: 'Machines à sous',
        type: 'public',
        status: 'termine',
        date: '05 décembre 2026',
        endDate: '08 décembre 2026',
        participants: 150,
        maxParticipants: 150,
        prize: '10 000',
        entry: 'Gratuit',
        icon: '🍀',
        featured: false
    }
])

const rankings = ref([
    { position: 1, username: 'RoyalKing', points: '12 850', reward: '10 000', level: 'Diamond' },
    { position: 2, username: 'GoldenStar', points: '10 420', reward: '7 000', level: 'Platinum' },
    { position: 3, username: 'LuckyPlayer', points: '9 850', reward: '5 000', level: 'Gold' },
    { position: 4, username: 'CasinoPro', points: '8 200', reward: '3 000', level: 'Gold' },
    { position: 5, username: 'RoyalAce', points: '7 450', reward: '1 500', level: 'Silver' }
])

const filteredTournaments = computed(() => {
    if (activeTab.value === 'tous') return tournaments.value
    if (activeTab.value === 'public') {
        return tournaments.value.filter(item => item.type === 'public')
    }
    return tournaments.value.filter(item => item.status === activeTab.value)
})

const featuredTournament = computed(() =>
    tournaments.value.find(item => item.featured)
)

function statusLabel(status) {
    const labels = {
        en_cours: 'En cours',
        a_venir: 'À venir',
        termine: 'Terminé'
    }

    return labels[status] || status
}

function statusClass(status) {
    const classes = {
        en_cours: 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
        a_venir: 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        termine: 'bg-gray-500/10 text-gray-400 border-gray-500/20'
    }

    return classes[status]
}

function participate(tournament) {
    if (!isAuthenticated.value) {
        router.push({
            name: 'login',
            query: { redirect: `/tournois/${tournament.id}` }
        })
        return
    }

    // Inscription réelle à connecter à l'API Symfony ultérieurement.
    router.push(`/tournois/${tournament.id}`)
}
</script>

<template>

    <Navbar />

    <main class="min-h-screen overflow-hidden bg-[#090909] text-[#f5f0e7]">

        <!-- HERO -->
        <section class="relative overflow-hidden border-b border-[#c9a45d]/20 bg-[radial-gradient(ellipse_at_80%_50%,rgba(180,130,45,0.18),transparent_45%),linear-gradient(120deg,#090909,#171109)] px-6 py-24 md:px-12 lg:px-[8%]">
            <div class="relative z-10 mx-auto max-w-[1180px]">
                <span class="text-xs font-extrabold tracking-[4px] text-[#c9a45d]">
                    ROYAL CASINO COMPETITIONS
                </span>

                <h1 class="mt-6 max-w-3xl text-4xl font-black leading-tight sm:text-5xl lg:text-7xl">
                    PROUVE TON
                    <span class="block text-[#d7b46e]">TALENT ROYAL</span>
                </h1>

                <p class="mt-6 max-w-xl text-sm leading-8 text-[#aaa39a] md:text-base">
                    Participe aux tournois, grimpe dans les classements
                    et remporte des récompenses en crédits virtuels.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <a href="#tournois" class="rounded bg-gradient-to-r from-[#f0d99d] to-[#bd9146] px-7 py-4 text-xs font-black text-[#171109] transition hover:-translate-y-1">
                        Explorer les tournois →
                    </a>

                    <RouterLink to="/vip" class="rounded border border-[#c9a45d]/40 px-7 py-4 text-xs font-bold text-[#e5d4b0] transition hover:bg-[#c9a45d]/10">
                        Découvrir les tournois VIP
                    </RouterLink>
                </div>

                <div class="mt-12 grid max-w-2xl grid-cols-2 gap-4 sm:grid-cols-3">
                    <div class="border-l-2 border-[#c9a45d] pl-4">
                        <strong class="text-2xl font-black text-[#e3c17c]">05</strong>
                        <p class="mt-1 text-xs text-[#928b82]">Tournois présentés</p>
                    </div>
                    <div class="border-l-2 border-[#c9a45d] pl-4">
                        <strong class="text-2xl font-black text-[#e3c17c]">200</strong>
                        <p class="mt-1 text-xs text-[#928b82]">Places maximum</p>
                    </div>
                    <div class="col-span-2 border-l-2 border-[#c9a45d] pl-4 sm:col-span-1">
                        <strong class="text-2xl font-black text-[#e3c17c]">100%</strong>
                        <p class="mt-1 text-xs text-[#928b82]">Crédits virtuels</p>
                    </div>
                </div>
            </div>

            <div class="pointer-events-none absolute -right-10 top-10 hidden text-[320px] text-[#d7b46e]/10 lg:block">
                🏆
            </div>
        </section>

        <!-- FEATURED TOURNAMENT -->
        <section v-if="featuredTournament" class="mx-auto w-[90%] max-w-[1180px] py-16">
            <div class="mb-7">
                <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                    À LA UNE
                </span>
                <h2 class="mt-3 text-3xl font-black">Tournoi vedette</h2>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-[#c9a45d]/30 bg-gradient-to-br from-[#241b0d] to-[#100e0a] p-7 md:p-10">
                <div class="absolute -right-8 -top-10 text-[180px] opacity-10">
                    {{ featuredTournament.icon }}
                </div>

                <div class="relative z-10 grid gap-10 md:grid-cols-[1fr_auto] md:items-center">
                    <div>
                        <span class="rounded border border-emerald-500/20 bg-emerald-500/10 px-3 py-2 text-[10px] font-bold text-emerald-400">
                            ● {{ statusLabel(featuredTournament.status) }}
                        </span>

                        <h3 class="mt-6 text-3xl font-black md:text-4xl">
                            {{ featuredTournament.name }}
                        </h3>

                        <p class="mt-3 text-sm text-[#a49d93]">
                            {{ featuredTournament.game }} · {{ featuredTournament.category }}
                        </p>

                        <div class="mt-7 grid grid-cols-2 gap-6 sm:grid-cols-3">
                            <div>
                                <p class="text-xs text-[#938b80]">Début</p>
                                <strong class="mt-2 block text-sm">{{ featuredTournament.date }}</strong>
                            </div>
                            <div>
                                <p class="text-xs text-[#938b80]">Participants</p>
                                <strong class="mt-2 block text-sm">
                                    {{ featuredTournament.participants }}/{{ featuredTournament.maxParticipants }}
                                </strong>
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <p class="text-xs text-[#938b80]">Récompense</p>
                                <strong class="mt-2 block text-xl text-[#e3c17c]">
                                    {{ featuredTournament.prize }} crédits
                                </strong>
                            </div>
                        </div>
                    </div>

                    <button
                        @click="participate(featuredTournament)"
                        class="rounded bg-gradient-to-r from-[#f0d99d] to-[#bd9146] px-7 py-4 text-xs font-black text-[#171109] transition hover:-translate-y-1"
                    >
                        Participer →
                    </button>
                </div>
            </div>
        </section>

        <!-- TOURNAMENT LIST -->
        <section id="tournois" class="mx-auto w-[90%] max-w-[1180px] py-12">
            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div>
                    <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                        CALENDRIER DES COMPÉTITIONS
                    </span>
                    <h2 class="mt-3 text-3xl font-black">Tous les tournois</h2>
                </div>

                <p class="max-w-sm text-xs leading-7 text-[#928b82]">
                    Consulte les compétitions disponibles et choisis ton prochain défi.
                </p>
            </div>

            <!-- FILTERS -->
            <div class="mt-9 flex flex-wrap gap-2">
                <button
                    v-for="tab in [
                        { label: 'Tous', value: 'tous' },
                        { label: 'Publics', value: 'public' },
                        { label: 'En cours', value: 'en_cours' },
                        { label: 'À venir', value: 'a_venir' },
                        { label: 'Terminés', value: 'termine' }
                    ]"
                    :key="tab.value"
                    @click="activeTab = tab.value"
                    class="rounded border px-5 py-3 text-xs font-bold transition"
                    :class="activeTab === tab.value
                        ? 'border-[#c9a45d] bg-[#c9a45d]/15 text-[#e3c17c]'
                        : 'border-white/10 text-[#999] hover:border-[#c9a45d]/40'"
                >
                    {{ tab.label }}
                </button>
            </div>

            <!-- CARDS -->
            <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="tournament in filteredTournaments"
                    :key="tournament.id"
                    class="overflow-hidden rounded-lg border border-white/10 bg-[#11110f] transition duration-300 hover:-translate-y-1 hover:border-[#c9a45d]/50"
                >
                    <div class="relative flex h-36 items-center justify-center bg-gradient-to-br from-[#30220e] to-[#12100c]">
                        <span class="text-6xl">{{ tournament.icon }}</span>

                        <span
                            class="absolute right-4 top-4 rounded border px-3 py-2 text-[10px] font-bold"
                            :class="statusClass(tournament.status)"
                        >
                            {{ statusLabel(tournament.status) }}
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-[10px] font-extrabold tracking-wider text-[#c9a45d]">
                                {{ tournament.category }}
                            </span>
                            <span class="text-[10px] text-[#8d8579]">
                                {{ tournament.type === 'prive' ? '🔒 Privé' : '🌐 Public' }}
                            </span>
                        </div>

                        <h3 class="mt-3 text-lg font-extrabold">
                            {{ tournament.name }}
                        </h3>

                        <p class="mt-2 text-xs text-[#928b82]">
                            {{ tournament.game }}
                        </p>

                        <div class="mt-6 space-y-3 border-y border-white/10 py-5 text-xs">
                            <div class="flex justify-between">
                                <span class="text-[#928b82]">Début</span>
                                <strong>{{ tournament.date }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#928b82]">Participants</span>
                                <strong>{{ tournament.participants }}/{{ tournament.maxParticipants }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#928b82]">Participation</span>
                                <strong>{{ tournament.entry }}</strong>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] text-[#928b82]">Récompense totale</p>
                                <strong class="mt-1 block text-lg text-[#e3c17c]">
                                    {{ tournament.prize }}
                                </strong>
                                <span class="text-[9px] text-[#928b82]">Crédits virtuels</span>
                            </div>

                            <button
                                v-if="tournament.status !== 'termine'"
                                @click="participate(tournament)"
                                :disabled="tournament.type === 'prive' || tournament.participants >= tournament.maxParticipants"
                                class="rounded bg-[#c9a45d] px-4 py-3 text-[10px] font-black text-[#171109] transition hover:bg-[#e3c17c] disabled:cursor-not-allowed disabled:opacity-40"
                            >
                                {{ tournament.type === 'prive' ? 'Sur invitation' : 'Participer' }}
                            </button>

                            <span v-else class="text-xs font-bold text-gray-500">
                                Terminé
                            </span>
                        </div>
                    </div>
                </article>
            </div>

            <div v-if="filteredTournaments.length === 0" class="mt-8 rounded-lg border border-white/10 p-12 text-center">
                <span class="text-4xl">🏆</span>
                <p class="mt-4 text-sm text-[#999]">Aucun tournoi dans cette catégorie.</p>
            </div>
        </section>

        <!-- LEADERBOARD -->
        <section class="border-y border-[#c9a45d]/10 bg-[#0e0e0d] py-20">
            <div class="mx-auto w-[90%] max-w-[1180px]">
                <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                            LES MEILLEURS JOUEURS
                        </span>
                        <h2 class="mt-3 text-3xl font-black">Classement général</h2>
                    </div>

                    <span class="text-[10px] text-[#81796e]">
                        Exemple de classement · Données fictives
                    </span>
                </div>

                <div class="overflow-x-auto rounded-lg border border-white/10">
                    <table class="w-full min-w-[650px] text-left">
                        <thead class="bg-[#1b170f] text-[10px] uppercase tracking-wider text-[#c9a45d]">
                            <tr>
                                <th class="px-6 py-5">Position</th>
                                <th class="px-6 py-5">Joueur</th>
                                <th class="px-6 py-5">Niveau VIP</th>
                                <th class="px-6 py-5">Points</th>
                                <th class="px-6 py-5">Récompense</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-white/5 text-xs">
                            <tr v-for="player in rankings" :key="player.position" class="transition hover:bg-white/[0.03]">
                                <td class="px-6 py-5">
                                    <span
                                        class="grid h-8 w-8 place-items-center rounded-full font-black"
                                        :class="player.position === 1
                                            ? 'bg-[#c9a45d] text-[#171109]'
                                            : 'bg-white/5 text-[#c9a45d]'"
                                    >
                                        {{ player.position }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 font-bold">{{ player.username }}</td>
                                <td class="px-6 py-5 text-[#c9a45d]">{{ player.level }}</td>
                                <td class="px-6 py-5">{{ player.points }}</td>
                                <td class="px-6 py-5 font-bold text-[#e3c17c]">
                                    {{ player.reward }} crédits
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- RULES -->
        <section class="mx-auto w-[90%] max-w-[1180px] py-20">
            <div class="mb-10 text-center">
                <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                    RÈGLES DE PARTICIPATION
                </span>
                <h2 class="mt-3 text-3xl font-black">Comment participer ?</h2>
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div class="rounded-lg border border-white/10 bg-[#11110f] p-7">
                    <span class="text-3xl">01</span>
                    <h3 class="mt-5 font-extrabold">Connecte-toi</h3>
                    <p class="mt-3 text-xs leading-7 text-[#928b82]">
                        Connecte-toi à ton compte joueur pour accéder aux inscriptions.
                    </p>
                </div>

                <div class="rounded-lg border border-white/10 bg-[#11110f] p-7">
                    <span class="text-3xl">02</span>
                    <h3 class="mt-5 font-extrabold">Choisis ton tournoi</h3>
                    <p class="mt-3 text-xs leading-7 text-[#928b82]">
                        Consulte les dates, les règles et les places disponibles.
                    </p>
                </div>

                <div class="rounded-lg border border-white/10 bg-[#11110f] p-7">
                    <span class="text-3xl">03</span>
                    <h3 class="mt-5 font-extrabold">Relève le défi</h3>
                    <p class="mt-3 text-xs leading-7 text-[#928b82]">
                        Participe et tente de progresser dans le classement.
                    </p>
                </div>
            </div>

            <div class="mt-10 rounded-lg border border-[#c9a45d]/20 bg-[#c9a45d]/5 p-6 text-center">
                <p class="text-xs leading-7 text-[#b7aa94]">
                    ROYAL CASINO fonctionne en mode test. Les classements et récompenses
                    présentés ici sont fictifs. Les crédits virtuels n'ont aucune valeur
                    monétaire et ne peuvent être ni achetés ni retirés.
                </p>
            </div>
        </section>

    </main>

    <Footer />

</template>
