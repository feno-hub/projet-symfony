
<script setup>
import Navbar from '@/components/layouts/Navbar.vue'
import { ref, computed } from 'vue'

const activeFilter = ref('tous')
const searchQuery = ref('')

const filters = [
    { label: 'Tous les gagnants', value: 'tous' },
    { label: 'Jackpots', value: 'jackpot' },
    { label: 'Tournois', value: 'tournoi' },
]

const winners = ref([
    {
        id: 1,
        pseudo: 'RoyalKing_92',
        type: 'jackpot',
        reward: '185 000',
        rewardType: 'Crédits virtuels',
        event: 'Grand Jackpot',
        game: 'Royal Slots',
        date: '14 décembre 2026',
        icon: '👑',
        featured: true,
    },
    {
        id: 2,
        pseudo: 'LuckyStar',
        type: 'tournoi',
        reward: '50 000',
        rewardType: 'Crédits virtuels',
        event: 'Royal Gold Championship',
        game: 'Blackjack Elite',
        date: '13 décembre 2026',
        icon: '🏆',
        featured: false,
    },
    {
        id: 3,
        pseudo: 'GoldenPlayer',
        type: 'jackpot',
        reward: '42 500',
        rewardType: 'Crédits virtuels',
        event: 'Major Jackpot',
        game: 'Mega Jackpot',
        date: '12 décembre 2026',
        icon: '💰',
        featured: false,
    },
    {
        id: 4,
        pseudo: 'CasinoQueen',
        type: 'tournoi',
        reward: '25 000',
        rewardType: 'Crédits virtuels',
        event: 'Weekly Poker Challenge',
        game: 'Poker Royal',
        date: '11 décembre 2026',
        icon: '♠️',
        featured: false,
    },
    {
        id: 5,
        pseudo: 'LuckyFox',
        type: 'jackpot',
        reward: '8 500',
        rewardType: 'Crédits virtuels',
        event: 'Minor Jackpot',
        game: 'Golden Fortune',
        date: '10 décembre 2026',
        icon: '⭐',
        featured: false,
    },
    {
        id: 6,
        pseudo: 'Diamond_77',
        type: 'tournoi',
        reward: '15 000',
        rewardType: 'Crédits virtuels',
        event: 'Lucky Players Tournament',
        game: 'Royal Roulette',
        date: '9 décembre 2026',
        icon: '💎',
        featured: false,
    },
    {
        id: 7,
        pseudo: 'AceMaster',
        type: 'jackpot',
        reward: '1 250',
        rewardType: 'Crédits virtuels',
        event: 'Mini Jackpot',
        game: 'Royal Cards',
        date: '8 décembre 2026',
        icon: '🃏',
        featured: false,
    },
])

const filteredWinners = computed(() => {
    return winners.value.filter((winner) => {
        const matchesType =
            activeFilter.value === 'tous' ||
            winner.type === activeFilter.value

        const query = searchQuery.value.toLowerCase().trim()

        const matchesSearch =
            !query ||
            winner.pseudo.toLowerCase().includes(query) ||
            winner.event.toLowerCase().includes(query) ||
            winner.game.toLowerCase().includes(query)

        return matchesType && matchesSearch
    })
})

const jackpotCount = computed(() =>
    winners.value.filter((winner) => winner.type === 'jackpot').length
)

const tournamentCount = computed(() =>
    winners.value.filter((winner) => winner.type === 'tournoi').length
)
</script>

<template>

    <Navbar />

    <div class="min-h-screen bg-[#080808] text-white">

        <!-- HERO -->
        <section class="relative overflow-hidden border-b border-[#c69a45]/20">
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(198,154,69,0.16),transparent_65%)]"></div>

            <div class="absolute -right-20 top-0 h-80 w-80 rounded-full bg-[#c69a45]/10 blur-[120px]"></div>
            <div class="absolute -left-20 bottom-0 h-60 w-60 rounded-full bg-yellow-600/10 blur-[100px]"></div>

            <div class="relative mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28">

                <div class="mb-6 flex items-center gap-3">
                    <span class="h-px w-10 bg-[#d6ad60]"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.35em] text-[#d6ad60]">
                        Royal Casino
                    </span>
                </div>

                <div class="max-w-3xl">
                    <h1 class="text-4xl font-black uppercase leading-tight md:text-6xl">
                        Hall of
                        <span class="bg-gradient-to-r from-[#f8e4a9] via-[#d6ad60] to-[#9d712e] bg-clip-text text-transparent">
                            Fame
                        </span>
                    </h1>

                    <p class="mt-6 max-w-2xl text-sm leading-7 text-gray-400 md:text-base">
                        Découvrez les performances remarquables de notre communauté :
                        les gagnants des jackpots et les champions de nos tournois.
                    </p>

                    <div class="mt-9 flex flex-wrap gap-4">
                        <a
                            href="#gagnants"
                            class="rounded-lg bg-gradient-to-r from-[#d6ad60] to-[#a77b35] px-7 py-3.5 text-xs font-black uppercase tracking-wider text-black transition hover:brightness-110"
                        >
                            Découvrir les gagnants
                        </a>

                        <a
                            href="/tournois"
                            class="rounded-lg border border-[#d6ad60]/40 px-7 py-3.5 text-xs font-bold uppercase tracking-wider text-[#e4c47d] transition hover:bg-[#d6ad60]/10"
                        >
                            Voir les tournois
                        </a>
                    </div>
                </div>

                <!-- STATISTIQUES -->
                <div class="mt-16 grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-[#d6ad60]/20 bg-black/40 p-6 backdrop-blur">
                        <p class="text-xs uppercase tracking-widest text-gray-500">
                            Gagnants affichés
                        </p>
                        <p class="mt-3 text-3xl font-black text-[#e4c47d]">
                            {{ winners.length }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#d6ad60]/20 bg-black/40 p-6 backdrop-blur">
                        <p class="text-xs uppercase tracking-widest text-gray-500">
                            Jackpots
                        </p>
                        <p class="mt-3 text-3xl font-black text-[#e4c47d]">
                            {{ jackpotCount }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#d6ad60]/20 bg-black/40 p-6 backdrop-blur">
                        <p class="text-xs uppercase tracking-widest text-gray-500">
                            Résultats de tournois
                        </p>
                        <p class="mt-3 text-3xl font-black text-[#e4c47d]">
                            {{ tournamentCount }}
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- GAGNANT À LA UNE -->
        <section class="mx-auto max-w-7xl px-5 py-16 md:px-10">
            <div class="mb-8 flex items-center gap-3">
                <span class="text-2xl">👑</span>
                <h2 class="text-xl font-black uppercase tracking-wide">
                    À la une
                </h2>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-[#d6ad60]/30 bg-gradient-to-br from-[#20190e] via-[#11100d] to-[#080808] p-7 md:p-10">

                <div class="absolute -right-10 -top-10 text-[180px] opacity-[0.06]">
                    👑
                </div>

                <div class="relative flex flex-col items-center gap-8 md:flex-row">

                    <div class="flex h-28 w-28 shrink-0 items-center justify-center rounded-full border-2 border-[#d6ad60]/50 bg-[#d6ad60]/10 text-5xl shadow-[0_0_50px_rgba(214,173,96,0.12)]">
                        👑
                    </div>

                    <div class="flex-1 text-center md:text-left">
                        <span class="rounded-full border border-[#d6ad60]/30 bg-[#d6ad60]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-[#e4c47d]">
                            Grand Jackpot
                        </span>

                        <h3 class="mt-4 text-2xl font-black md:text-3xl">
                            RoyalKing_92
                        </h3>

                        <p class="mt-2 text-sm text-gray-400">
                            Vainqueur du Grand Jackpot sur Royal Slots
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            14 décembre 2026
                        </p>
                    </div>

                    <div class="text-center md:text-right">
                        <p class="text-xs uppercase tracking-widest text-gray-500">
                            Récompense virtuelle
                        </p>
                        <p class="mt-2 text-3xl font-black text-[#e4c47d] md:text-4xl">
                            185 000
                        </p>
                        <p class="mt-1 text-xs text-gray-500">
                            Crédits de test
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- LISTE DES GAGNANTS -->
        <section id="gagnants" class="mx-auto max-w-7xl px-5 pb-20 md:px-10">

            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#d6ad60]">
                    Hall of Fame
                </p>
                <h2 class="mt-3 text-2xl font-black uppercase md:text-3xl">
                    Nos derniers gagnants
                </h2>
                <p class="mt-3 text-sm text-gray-500">
                    Consultez les résultats des jackpots et des compétitions.
                </p>
            </div>

            <!-- FILTRES ET RECHERCHE -->
            <div class="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">

                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="filter in filters"
                        :key="filter.value"
                        @click="activeFilter = filter.value"
                        class="rounded-lg border px-5 py-3 text-xs font-bold transition"
                        :class="activeFilter === filter.value
                            ? 'border-[#d6ad60] bg-[#d6ad60] text-black'
                            : 'border-white/10 bg-[#111] text-gray-400 hover:border-[#d6ad60]/50 hover:text-white'"
                    >
                        {{ filter.label }}
                    </button>
                </div>

                <div class="relative w-full lg:max-w-xs">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">
                        🔎
                    </span>
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Rechercher un gagnant..."
                        class="w-full rounded-lg border border-white/10 bg-[#111] py-3 pl-11 pr-4 text-sm text-white outline-none transition placeholder:text-gray-600 focus:border-[#d6ad60]/60"
                    />
                </div>

            </div>

            <!-- CARTES GAGNANTS -->
            <div v-if="filteredWinners.length" class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                <article
                    v-for="winner in filteredWinners"
                    :key="winner.id"
                    class="group rounded-xl border border-white/10 bg-[#111] p-6 transition duration-300 hover:-translate-y-1 hover:border-[#d6ad60]/40 hover:bg-[#15130f]"
                >
                    <div class="flex items-start justify-between gap-3">

                        <div class="flex items-center gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-[#d6ad60]/20 bg-[#d6ad60]/10 text-2xl">
                                {{ winner.icon }}
                            </div>

                            <div>
                                <h3 class="font-bold text-white">
                                    {{ winner.pseudo }}
                                </h3>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ winner.date }}
                                </p>
                            </div>
                        </div>

                        <span
                            class="rounded-full px-3 py-1 text-[9px] font-bold uppercase tracking-wider"
                            :class="winner.type === 'jackpot'
                                ? 'bg-yellow-500/10 text-[#e4c47d]'
                                : 'bg-purple-500/10 text-purple-300'"
                        >
                            {{ winner.type === 'jackpot' ? 'Jackpot' : 'Tournoi' }}
                        </span>
                    </div>

                    <div class="my-6 border-t border-white/5"></div>

                    <p class="text-xs uppercase tracking-wider text-gray-500">
                        {{ winner.event }}
                    </p>

                    <p class="mt-2 text-sm font-semibold text-gray-300">
                        {{ winner.game }}
                    </p>

                    <div class="mt-6 rounded-lg border border-[#d6ad60]/15 bg-[#d6ad60]/5 p-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-500">
                            Récompense virtuelle
                        </p>

                        <div class="mt-2 flex items-center justify-between gap-2">
                            <span class="text-xl font-black text-[#e4c47d]">
                                {{ winner.reward }}
                            </span>
                            <span class="text-[10px] text-gray-500">
                                {{ winner.rewardType }}
                            </span>
                        </div>
                    </div>

                </article>

            </div>

            <!-- AUCUN RESULTAT -->
            <div
                v-else
                class="rounded-xl border border-white/10 bg-[#111] px-6 py-16 text-center"
            >
                <div class="text-4xl">🔎</div>
                <h3 class="mt-4 text-lg font-bold">
                    Aucun gagnant trouvé
                </h3>
                <p class="mt-2 text-sm text-gray-500">
                    Essayez une autre recherche ou modifiez le filtre.
                </p>

                <button
                    @click="activeFilter = 'tous'; searchQuery = ''"
                    class="mt-6 rounded-lg border border-[#d6ad60]/40 px-5 py-2.5 text-xs font-bold text-[#e4c47d] transition hover:bg-[#d6ad60]/10"
                >
                    Réinitialiser les filtres
                </button>
            </div>

        </section>

        <!-- DISCLAIMER -->
        <section class="border-t border-[#d6ad60]/10 bg-[#0d0c0a]">
            <div class="mx-auto max-w-7xl px-5 py-8 md:px-10">
                <div class="flex flex-col gap-3 md:flex-row md:items-center">
                    <span class="text-xl">ℹ️</span>
                    <p class="text-xs leading-6 text-gray-500">
                        <strong class="text-[#d6ad60]">Mode démonstration :</strong>
                        tous les pseudonymes, résultats et montants affichés sont fictifs.
                        Les récompenses sont des crédits virtuels sans valeur monétaire réelle.
                        Aucun retrait ni paiement en argent réel n'est proposé.
                    </p>
                </div>
            </div>
        </section>

    </div>

    <Footer />

</template>
