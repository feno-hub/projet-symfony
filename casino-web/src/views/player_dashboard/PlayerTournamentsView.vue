
<script setup>
import { ref, computed } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'

const activeTab = ref('mes-tournois')
const selectedFilter = ref('tous')
const search = ref('')
const message = ref('')

// Données fictives : elles seront remplacées par l'API Symfony.
const tournaments = ref([
    {
        id: 1,
        name: 'Royal Gold Championship',
        type: 'plus_gros_gain',
        typeLabel: 'Plus gros gain cumulé',
        game: 'Machines à sous',
        eligibleGames: ['Machines à sous', 'Cartes à gratter'],
        minBet: 100,
        entryFee: 0,
        free: true,
        start: '2026-12-14T10:00:00',
        end: '2026-12-18T22:00:00',
        status: 'en_cours',
        participants: 128,
        maxParticipants: 200,
        winners: 10,
        prizes: [
            { position: '1er', reward: '10 000 crédits virtuels' },
            { position: '2e', reward: '5 000 crédits virtuels' },
            { position: '3e', reward: '2 500 crédits virtuels' },
        ],
        distribution: '1er : 40 % · 2e : 25 % · 3e : 15 % · Autres : 20 %',
        registered: true,
        myRank: 8,
        myScore: '12 500 crédits',
        featured: true,
    },
    {
        id: 2,
        name: 'Royal Multiplier Race',
        type: 'multiplicateur',
        typeLabel: 'Plus gros multiplicateur',
        game: 'Jeux instantanés',
        eligibleGames: ['Jeux instantanés'],
        minBet: 50,
        entryFee: 0,
        free: true,
        start: '2026-12-15T10:00:00',
        end: '2026-12-20T22:00:00',
        status: 'a_venir',
        participants: 64,
        maxParticipants: 150,
        winners: 5,
        prizes: [
            { position: '1er', reward: '5 000 crédits virtuels' },
            { position: '2e', reward: '2 500 crédits virtuels' },
            { position: '3e', reward: '1 500 crédits virtuels' },
        ],
        distribution: '1er : 40 % · 2e : 25 % · 3e : 15 % · Autres : 20 %',
        registered: false,
        myRank: null,
        myScore: null,
        featured: false,
    },
    {
        id: 3,
        name: 'Royal Points Challenge',
        type: 'course_points',
        typeLabel: 'Course aux points',
        game: 'Jeux de table',
        eligibleGames: ['Roulette', 'Blackjack', 'Baccarat'],
        minBet: 100,
        entryFee: 500,
        free: false,
        start: '2026-12-17T10:00:00',
        end: '2026-12-22T22:00:00',
        status: 'a_venir',
        participants: 42,
        maxParticipants: 100,
        winners: 3,
        prizes: [
            { position: '1er', reward: '8 000 crédits virtuels' },
            { position: '2e', reward: '4 000 crédits virtuels' },
            { position: '3e', reward: '2 000 crédits virtuels' },
        ],
        distribution: '1er : 50 % · 2e : 30 % · 3e : 20 %',
        registered: false,
        myRank: null,
        myScore: null,
        featured: false,
    },
    {
        id: 4,
        name: 'Royal Play Marathon',
        type: 'nombre_parties',
        typeLabel: 'Plus grand nombre de parties',
        game: 'Tous les jeux éligibles',
        eligibleGames: ['Machines à sous', 'Keno', 'Bingo', 'Jeux instantanés'],
        minBet: 25,
        entryFee: 0,
        free: true,
        start: '2026-12-01T10:00:00',
        end: '2026-12-10T22:00:00',
        status: 'termine',
        participants: 95,
        maxParticipants: 150,
        winners: 5,
        prizes: [
            { position: '1er', reward: '4 000 crédits virtuels' },
            { position: '2e', reward: '2 000 crédits virtuels' },
            { position: '3e', reward: '1 000 crédits virtuels' },
        ],
        distribution: 'Répartition selon le classement final.',
        registered: true,
        myRank: 12,
        myScore: '85 parties',
        featured: false,
    },
])

const leaderboard = ref([
    { rank: 1, player: 'RoyalKing', score: '25 800', reward: '10 000 crédits' },
    { rank: 2, player: 'GoldenStar', score: '21 400', reward: '5 000 crédits' },
    { rank: 3, player: 'LuckyRoyal', score: '18 900', reward: '2 500 crédits' },
    { rank: 4, player: 'Player_204', score: '16 200', reward: 'Récompense virtuelle' },
    { rank: 5, player: 'DiamondX', score: '14 800', reward: 'Récompense virtuelle' },
    { rank: 8, player: 'Vous', score: '12 500', reward: 'À déterminer', isMe: true },
])

const filteredTournaments = computed(() => {
    let result = tournaments.value

    if (activeTab.value === 'mes-tournois') {
        result = result.filter(t => t.registered)
    }

    if (activeTab.value === 'disponibles') {
        result = result.filter(t => !t.registered && t.status !== 'termine')
    }

    if (activeTab.value === 'historique') {
        result = result.filter(t => t.status === 'termine')
    }

    if (selectedFilter.value !== 'tous') {
        result = result.filter(t => t.status === selectedFilter.value)
    }

    if (search.value.trim()) {
        const query = search.value.toLowerCase()

        result = result.filter(t =>
            t.name.toLowerCase().includes(query) ||
            t.game.toLowerCase().includes(query) ||
            t.typeLabel.toLowerCase().includes(query)
        )
    }

    return result
})

const registeredCount = computed(() =>
    tournaments.value.filter(t => t.registered && t.status !== 'termine').length
)

const availableCount = computed(() =>
    tournaments.value.filter(t => !t.registered && t.status !== 'termine').length
)

const currentTournament = computed(() =>
    tournaments.value.find(t => t.featured)
)

function formatDate(date) {
    return new Date(date).toLocaleString('fr-FR', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}

function formatNumber(value) {
    return Number(value).toLocaleString('fr-FR')
}

function statusLabel(status) {
    const labels = {
        en_cours: 'En cours',
        a_venir: 'À venir',
        termine: 'Terminé',
    }

    return labels[status] || status
}

function statusClass(status) {
    const classes = {
        en_cours: 'bg-green-500/10 text-green-400 border-green-500/20',
        a_venir: 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        termine: 'bg-gray-500/10 text-gray-400 border-gray-500/20',
    }

    return classes[status] || ''
}

function participate(tournament) {
    if (tournament.registered) {
        message.value = 'Vous êtes déjà inscrit à ce tournoi.'
        return
    }

    message.value =
        `Votre demande d'inscription à "${tournament.name}" est prête. ` +
        'L’inscription sera activée après connexion au service Symfony.'
}

function viewTournament(tournament) {
    message.value =
        `Les détails du tournoi "${tournament.name}" seront disponibles dans sa page dédiée.`
}
</script>

<template>
    <div class="min-h-screen bg-[#080808] text-white">
        <SidebarLeft />

        <main class="min-h-screen px-4 py-8 sm:px-6 lg:ml-[250px] lg:px-10">
            <div class="mx-auto max-w-7xl space-y-8">

                <!-- En-tête -->
                <section>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.3em] text-[#c9a45c]">
                        Espace joueur
                    </p>

                    <h1 class="text-3xl font-bold sm:text-4xl">
                        Mes <span class="text-[#d6ad60]">tournois</span>
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm text-gray-400">
                        Retrouvez vos inscriptions, suivez les classements et
                        découvrez les compétitions Royal Casino.
                    </p>
                </section>

                <!-- Mode test -->
                <div class="flex items-center gap-3 rounded-xl border border-yellow-600/30 bg-yellow-500/10 p-4">
                    <span class="text-xl">ⓘ</span>

                    <div>
                        <p class="text-sm font-bold text-yellow-400">
                            MODE TEST – Aucun argent réel
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Les frais d'inscription éventuels et les récompenses
                            sont exclusivement virtuels.
                        </p>
                    </div>
                </div>

                <!-- Statistiques -->
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">
                            Mes tournois actifs
                        </p>

                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ registeredCount }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Inscriptions en cours ou à venir
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">
                            Tournois disponibles
                        </p>

                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ availableCount }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Compétitions ouvertes à découvrir
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5 sm:col-span-2 xl:col-span-1">
                        <p class="text-sm text-gray-400">
                            Tournois terminés
                        </p>

                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ tournaments.filter(t => t.status === 'termine' && t.registered).length }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Votre historique de participation
                        </p>
                    </div>
                </section>

                <!-- Tournoi à la une -->
                <section
                    v-if="currentTournament"
                    class="relative overflow-hidden rounded-2xl border border-[#c9a45c]/30 bg-gradient-to-br from-[#211a0e] via-[#15120d] to-[#0e0e0e] p-6 sm:p-8"
                >
                    <div class="pointer-events-none absolute -right-10 -top-16 text-[180px] opacity-[0.06]">
                        🏆
                    </div>

                    <div class="relative grid items-center gap-7 lg:grid-cols-[1.3fr_0.7fr]">

                        <div>
                            <span class="rounded-full border border-[#c9a45c]/30 bg-[#c9a45c]/10 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-[#d6ad60]">
                                Tournoi à la une
                            </span>

                            <h2 class="mt-5 text-2xl font-bold sm:text-3xl">
                                {{ currentTournament.name }}
                            </h2>

                            <p class="mt-3 text-sm text-gray-400">
                                {{ currentTournament.typeLabel }} ·
                                {{ currentTournament.game }}
                            </p>

                            <div class="mt-5 flex flex-wrap gap-3 text-xs text-gray-400">
                                <span class="rounded-lg bg-black/30 px-3 py-2">
                                    Début : {{ formatDate(currentTournament.start) }}
                                </span>

                                <span class="rounded-lg bg-black/30 px-3 py-2">
                                    Fin : {{ formatDate(currentTournament.end) }}
                                </span>
                            </div>

                            <div class="mt-6 flex flex-wrap gap-3">
                                <button
                                    @click="viewTournament(currentTournament)"
                                    class="rounded-lg bg-[#c9a45c] px-5 py-3 text-sm font-bold text-black transition hover:bg-[#e0bd78]"
                                >
                                    Voir le tournoi
                                </button>

                                <span
                                    class="rounded-lg border border-green-500/20 bg-green-500/10 px-4 py-3 text-xs font-semibold text-green-400"
                                >
                                    {{ statusLabel(currentTournament.status) }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-black/30 p-5">
                            <p class="text-sm text-gray-400">
                                Participants
                            </p>

                            <p class="mt-2 text-3xl font-bold text-[#d6ad60]">
                                {{ currentTournament.participants }}
                                <span class="text-sm font-normal text-gray-500">
                                    / {{ currentTournament.maxParticipants }}
                                </span>
                            </p>

                            <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                                <div
                                    class="h-full rounded-full bg-[#c9a45c]"
                                    :style="{
                                        width: `${Math.min(100, currentTournament.participants / currentTournament.maxParticipants * 100)}%`
                                    }"
                                ></div>
                            </div>

                            <div class="mt-5 border-t border-white/10 pt-4">
                                <p class="text-xs text-gray-500">
                                    Nombre de gagnants
                                </p>

                                <p class="mt-1 text-xl font-bold">
                                    {{ currentTournament.winners }}
                                </p>
                            </div>

                            <div class="mt-4">
                                <p class="text-xs text-gray-500">
                                    Inscription
                                </p>

                                <p class="mt-1 text-sm font-semibold text-[#d6ad60]">
                                    {{ currentTournament.free
                                        ? 'Gratuite'
                                        : formatNumber(currentTournament.entryFee) + ' crédits virtuels'
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Message utilisateur -->
                <div
                    v-if="message"
                    class="rounded-xl border border-[#c9a45c]/30 bg-[#c9a45c]/10 p-4 text-sm text-[#e2bd73]"
                >
                    {{ message }}
                    <button
                        @click="message = ''"
                        class="ml-3 font-bold text-white"
                    >
                        Fermer
                    </button>
                </div>

                <!-- Liste des tournois -->
                <section class="space-y-5">

                    <div>
                        <h2 class="text-xl font-bold">
                            Espace compétitions
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Gérez vos inscriptions et découvrez les autres tournois.
                        </p>
                    </div>

                    <!-- Onglets -->
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="tab in [
                                { id: 'mes-tournois', label: 'Mes tournois' },
                                { id: 'disponibles', label: 'Disponibles' },
                                { id: 'historique', label: 'Historique' }
                            ]"
                            :key="tab.id"
                            @click="activeTab = tab.id"
                            class="rounded-lg px-4 py-2 text-xs font-semibold transition"
                            :class="activeTab === tab.id
                                ? 'bg-[#c9a45c] text-black'
                                : 'border border-white/10 bg-[#111] text-gray-400 hover:text-white'"
                        >
                            {{ tab.label }}
                        </button>
                    </div>

                    <!-- Recherche et filtres -->
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Rechercher un tournoi..."
                            class="min-w-0 flex-1 rounded-lg border border-white/10 bg-[#111] px-4 py-3 text-sm outline-none focus:border-[#c9a45c]"
                        />

                        <select
                            v-model="selectedFilter"
                            class="rounded-lg border border-white/10 bg-[#111] px-4 py-3 text-sm text-gray-300 outline-none focus:border-[#c9a45c]"
                        >
                            <option value="tous">Tous les statuts</option>
                            <option value="en_cours">En cours</option>
                            <option value="a_venir">À venir</option>
                            <option value="termine">Terminés</option>
                        </select>
                    </div>

                    <!-- Cartes -->
                    <div
                        v-if="filteredTournaments.length"
                        class="grid gap-5 xl:grid-cols-2"
                    >
                        <article
                            v-for="tournament in filteredTournaments"
                            :key="tournament.id"
                            class="rounded-2xl border border-white/10 bg-[#111] p-5 transition hover:border-[#c9a45c]/30"
                        >
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-bold">
                                        {{ tournament.name }}
                                    </h3>

                                    <p class="mt-1 text-xs text-[#d6ad60]">
                                        {{ tournament.typeLabel }}
                                    </p>
                                </div>

                                <span
                                    class="rounded-full border px-3 py-1 text-[10px] font-semibold"
                                    :class="statusClass(tournament.status)"
                                >
                                    {{ statusLabel(tournament.status) }}
                                </span>
                            </div>

                            <div class="mt-5 grid grid-cols-2 gap-3">
                                <div class="rounded-lg bg-black/30 p-3">
                                    <p class="text-xs text-gray-500">
                                        Jeu principal
                                    </p>

                                    <p class="mt-1 text-sm font-semibold">
                                        {{ tournament.game }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-black/30 p-3">
                                    <p class="text-xs text-gray-500">
                                        Mise minimale
                                    </p>

                                    <p class="mt-1 text-sm font-semibold text-[#d6ad60]">
                                        {{ formatNumber(tournament.minBet) }}
                                        crédits virtuels
                                    </p>
                                </div>

                                <div class="rounded-lg bg-black/30 p-3">
                                    <p class="text-xs text-gray-500">
                                        Participants
                                    </p>

                                    <p class="mt-1 text-sm font-semibold">
                                        {{ tournament.participants }} /
                                        {{ tournament.maxParticipants }}
                                    </p>
                                </div>

                                <div class="rounded-lg bg-black/30 p-3">
                                    <p class="text-xs text-gray-500">
                                        Gagnants
                                    </p>

                                    <p class="mt-1 text-sm font-semibold">
                                        {{ tournament.winners }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 space-y-2">
                                <p class="text-xs text-gray-500">
                                    Jeux éligibles
                                </p>

                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="game in tournament.eligibleGames"
                                        :key="game"
                                        class="rounded-md border border-white/10 bg-white/[0.03] px-2 py-1 text-[10px] text-gray-400"
                                    >
                                        {{ game }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5 grid gap-3 border-t border-white/10 pt-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-xs text-gray-500">
                                        Début
                                    </p>

                                    <p class="mt-1 text-xs text-gray-300">
                                        {{ formatDate(tournament.start) }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-xs text-gray-500">
                                        Fin
                                    </p>

                                    <p class="mt-1 text-xs text-gray-300">
                                        {{ formatDate(tournament.end) }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-gray-500">
                                        Frais d'inscription
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-[#d6ad60]">
                                        {{ tournament.free
                                            ? 'Gratuit'
                                            : formatNumber(tournament.entryFee) + ' crédits virtuels'
                                        }}
                                    </p>
                                </div>

                                <button
                                    v-if="!tournament.registered && tournament.status === 'a_venir'"
                                    @click="participate(tournament)"
                                    class="rounded-lg bg-[#c9a45c] px-4 py-2.5 text-xs font-bold text-black transition hover:bg-[#e0bd78]"
                                >
                                    S'inscrire
                                </button>

                                <button
                                    v-else
                                    @click="viewTournament(tournament)"
                                    class="rounded-lg border border-[#c9a45c]/40 px-4 py-2.5 text-xs font-semibold text-[#d6ad60] transition hover:bg-[#c9a45c] hover:text-black"
                                >
                                    Voir les détails
                                </button>
                            </div>

                            <div
                                v-if="tournament.registered"
                                class="mt-4 rounded-lg border border-green-500/20 bg-green-500/5 p-3"
                            >
                                <p class="text-xs font-semibold text-green-400">
                                    Vous participez à ce tournoi
                                </p>

                                <p v-if="tournament.myRank" class="mt-1 text-xs text-gray-400">
                                    Votre classement de démonstration :
                                    {{ tournament.myRank }}e · {{ tournament.myScore }}
                                </p>
                            </div>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-xl border border-white/10 bg-[#111] p-10 text-center"
                    >
                        <p class="text-3xl">🏆</p>

                        <p class="mt-3 font-semibold">
                            Aucun tournoi trouvé
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Essayez de modifier vos filtres ou votre recherche.
                        </p>
                    </div>
                </section>

                <!-- Classement -->
                <section class="space-y-5">
                    <div>
                        <h2 class="text-xl font-bold">
                            Classement du Royal Gold Championship
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Exemple de classement · Données fictives.
                            Le classement réel sera actualisé par Symfony.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-white/10 bg-[#111]">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[550px] text-left text-sm">
                                <thead class="border-b border-white/10 bg-black/30 text-xs uppercase text-gray-500">
                                    <tr>
                                        <th class="px-5 py-4">Rang</th>
                                        <th class="px-5 py-4">Joueur</th>
                                        <th class="px-5 py-4">Score</th>
                                        <th class="px-5 py-4">Récompense prévue</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-white/5">
                                    <tr
                                        v-for="player in leaderboard"
                                        :key="player.rank"
                                        :class="player.isMe ? 'bg-[#c9a45c]/5' : ''"
                                    >
                                        <td class="px-5 py-4 font-bold text-[#d6ad60]">
                                            #{{ player.rank }}
                                        </td>

                                        <td class="px-5 py-4 font-medium">
                                            {{ player.player }}
                                            <span
                                                v-if="player.isMe"
                                                class="ml-2 text-[10px] text-[#d6ad60]"
                                            >
                                                VOUS
                                            </span>
                                        </td>

                                        <td class="px-5 py-4 text-gray-300">
                                            {{ player.score }}
                                        </td>

                                        <td class="px-5 py-4 text-xs text-gray-400">
                                            {{ player.reward }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Répartition des prix -->
                <section class="rounded-2xl border border-white/10 bg-[#111] p-5 sm:p-6">
                    <h2 class="text-xl font-bold">
                        Récompenses et répartition des prix
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Exemple de répartition du Royal Gold Championship.
                    </p>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-xl bg-black/30 p-4">
                            <p class="text-xs text-gray-500">
                                1ère place
                            </p>

                            <p class="mt-2 text-xl font-bold text-[#d6ad60]">
                                10 000
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Crédits virtuels
                            </p>
                        </div>

                        <div class="rounded-xl bg-black/30 p-4">
                            <p class="text-xs text-gray-500">
                                2e place
                            </p>

                            <p class="mt-2 text-xl font-bold text-[#d6ad60]">
                                5 000
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Crédits virtuels
                            </p>
                        </div>

                        <div class="rounded-xl bg-black/30 p-4">
                            <p class="text-xs text-gray-500">
                                3e place
                            </p>

                            <p class="mt-2 text-xl font-bold text-[#d6ad60]">
                                2 500
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Crédits virtuels
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 rounded-lg border border-white/10 p-4">
                        <p class="text-xs text-gray-500">
                            Répartition indicative
                        </p>

                        <p class="mt-2 text-sm text-gray-300">
                            1er : 40 % · 2e : 25 % · 3e : 15 % · Autres gagnants : 20 %
                        </p>
                    </div>

                    <p class="mt-4 text-xs leading-5 text-gray-500">
                        Les récompenses seront attribuées automatiquement par le
                        serveur à la fin du tournoi, après validation du classement.
                        Elles seront exclusivement constituées de crédits de test,
                        free spins ou bonus virtuels.
                    </p>
                </section>

                <!-- Règles -->
                <section class="rounded-xl border border-white/10 bg-[#111] p-5">
                    <h3 class="font-bold">
                        Règles des tournois
                    </h3>

                    <ul class="mt-3 space-y-2 text-xs leading-5 text-gray-500">
                        <li>
                            • Les tournois peuvent être gratuits ou avoir des frais
                            d'inscription en crédits virtuels.
                        </li>
                        <li>
                            • Chaque tournoi définit ses jeux éligibles et sa mise minimale.
                        </li>
                        <li>
                            • Le classement dépend du type de compétition.
                        </li>
                        <li>
                            • Les résultats et récompenses seront enregistrés côté serveur.
                        </li>
                        <li>
                            • Aucune récompense ne peut être convertie en argent réel ou retirée.
                        </li>
                    </ul>
                </section>

            </div>
        </main>
    </div>
</template>
