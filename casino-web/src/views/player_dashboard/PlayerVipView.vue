
<script setup>
import { ref, computed } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'

// Données provisoires de démonstration.
// Elles seront remplacées par les données du joueur venant de Symfony.
const playerPoints = ref(3200)

const activeTab = ref('avantages')

const vipLevels = [
    {
        name: 'Bronze',
        points: 0,
        cashback: 0,
        icon: '🥉',
        description: 'Découvrez le programme de fidélité.',
        benefits: [
            'Accès au programme VIP',
            'Missions quotidiennes',
        ],
    },
    {
        name: 'Argent',
        points: 1000,
        cashback: 5,
        icon: '🥈',
        description: 'Profitez de vos premiers avantages VIP.',
        benefits: [
            'Cashback virtuel de 5 %',
            'Bonus virtuel d’anniversaire',
        ],
    },
    {
        name: 'Or',
        points: 5000,
        cashback: 8,
        icon: '🥇',
        description: 'Un programme de fidélité encore plus avantageux.',
        benefits: [
            'Cashback virtuel de 8 %',
            'Bonus d’anniversaire',
            'Free spins hebdomadaires',
        ],
    },
    {
        name: 'Platine',
        points: 20000,
        cashback: 12,
        icon: '💎',
        description: 'Accédez aux avantages exclusifs.',
        benefits: [
            'Cashback virtuel de 12 %',
            'Bonus exclusifs',
            'Gestionnaire de compte dédié',
        ],
    },
    {
        name: 'Diamant',
        points: 100000,
        cashback: 15,
        icon: '👑',
        description: 'Le niveau VIP le plus prestigieux.',
        benefits: [
            'Cashback virtuel de 15 %',
            'Tables VIP',
            'Plafonds de jeu virtuels relevés',
            'Invitations aux tournois privés',
        ],
    },
]

// Historique fictif pour la présentation de l'interface.
// À remplacer par l'historique provenant de Symfony.
const pointsHistory = ref([
    {
        id: 1,
        label: 'Activité sur les machines à sous',
        date: '12 décembre 2026',
        points: '+120',
        type: 'Jeu',
    },
    {
        id: 2,
        label: 'Participation à une mission',
        date: '10 décembre 2026',
        points: '+80',
        type: 'Mission',
    },
    {
        id: 3,
        label: 'Activité sur les jeux de table',
        date: '08 décembre 2026',
        points: '+50',
        type: 'Jeu',
    },
    {
        id: 4,
        label: 'Bonus de fidélité',
        date: '05 décembre 2026',
        points: '+100',
        type: 'Fidélité',
    },
])

const currentLevel = computed(() => {
    return [...vipLevels]
        .reverse()
        .find(level => playerPoints.value >= level.points)
        || vipLevels[0]
})

const currentLevelIndex = computed(() => {
    return vipLevels.findIndex(
        level => level.name === currentLevel.value.name
    )
})

const nextLevel = computed(() => {
    return vipLevels[currentLevelIndex.value + 1] || null
})

const progressPercent = computed(() => {
    if (!nextLevel.value) return 100

    const currentPoints = currentLevel.value.points
    const requiredPoints = nextLevel.value.points

    const progress =
        ((playerPoints.value - currentPoints) /
        (requiredPoints - currentPoints)) * 100

    return Math.min(100, Math.max(0, progress))
})

const pointsRemaining = computed(() => {
    if (!nextLevel.value) return 0

    return Math.max(0, nextLevel.value.points - playerPoints.value)
})

const formattedPoints = computed(() => {
    return playerPoints.value.toLocaleString('fr-FR')
})

function formatNumber(value) {
    return value.toLocaleString('fr-FR')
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
                        Programme <span class="text-[#d6ad60]">VIP</span>
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm text-gray-400">
                        Découvrez votre niveau de fidélité, vos points et les
                        avantages associés à votre progression.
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
                            Les points VIP et les récompenses sont exclusivement
                            virtuels et sans valeur monétaire.
                        </p>
                    </div>
                </div>

                <!-- Carte niveau actuel -->
                <section class="relative overflow-hidden rounded-2xl border border-[#c9a45c]/30 bg-gradient-to-br from-[#211a0e] via-[#15120d] to-[#0e0e0e] p-6 sm:p-8">

                    <div class="pointer-events-none absolute -right-12 -top-16 h-64 w-64 rounded-full border border-[#c9a45c]/10"></div>
                    <div class="pointer-events-none absolute -right-5 -top-9 h-48 w-48 rounded-full border border-[#c9a45c]/10"></div>

                    <div class="relative grid gap-8 lg:grid-cols-[1fr_1.2fr]">

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#c9a45c]">
                                Votre niveau actuel
                            </p>

                            <div class="mt-5 flex items-center gap-5">
                                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-[#c9a45c]/30 bg-black/40 text-5xl">
                                    {{ currentLevel.icon }}
                                </div>

                                <div>
                                    <h2 class="text-3xl font-bold text-[#e2bd73]">
                                        {{ currentLevel.name }}
                                    </h2>

                                    <p class="mt-1 text-sm text-gray-400">
                                        Membre Royal Casino
                                    </p>
                                </div>
                            </div>

                            <p class="mt-5 max-w-md text-sm leading-6 text-gray-400">
                                {{ currentLevel.description }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-black/30 p-5">
                            <p class="text-sm text-gray-400">
                                Votre solde de points VIP
                            </p>

                            <p class="mt-2 text-4xl font-bold text-[#d6ad60]">
                                {{ formattedPoints }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Points de fidélité virtuels
                            </p>

                            <div class="mt-6">
                                <div class="mb-2 flex justify-between text-xs">
                                    <span class="text-gray-400">
                                        Progression vers le prochain niveau
                                    </span>

                                    <span class="font-bold text-[#d6ad60]">
                                        {{ Math.round(progressPercent) }} %
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-white/10">
                                    <div
                                        class="h-full rounded-full bg-[#c9a45c] transition-all duration-500"
                                        :style="{ width: `${progressPercent}%` }"
                                    ></div>
                                </div>

                                <div class="mt-3 flex justify-between text-xs text-gray-500">
                                    <span>{{ currentLevel.name }}</span>

                                    <span v-if="nextLevel">
                                        {{ nextLevel.name }}
                                    </span>

                                    <span v-else>
                                        Niveau maximum atteint
                                    </span>
                                </div>
                            </div>

                            <div
                                v-if="nextLevel"
                                class="mt-5 rounded-lg border border-[#c9a45c]/20 bg-[#c9a45c]/5 p-3"
                            >
                                <p class="text-xs text-gray-400">
                                    Points restants pour atteindre {{ nextLevel.name }}
                                </p>

                                <p class="mt-1 text-xl font-bold text-[#d6ad60]">
                                    {{ formatNumber(pointsRemaining) }}
                                    <span class="text-xs font-normal text-gray-500">
                                        points
                                    </span>
                                </p>
                            </div>

                            <div v-else class="mt-5 rounded-lg bg-[#c9a45c]/10 p-3">
                                <p class="text-sm font-semibold text-[#d6ad60]">
                                    Félicitations ! Vous avez atteint le niveau
                                    Diamant.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Statistiques VIP -->
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">
                            Niveau actuel
                        </p>

                        <p class="mt-3 text-2xl font-bold text-[#d6ad60]">
                            {{ currentLevel.name }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Votre statut de fidélité
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">
                            Cashback virtuel
                        </p>

                        <p class="mt-3 text-2xl font-bold text-[#d6ad60]">
                            {{ currentLevel.cashback }} %
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Selon votre niveau VIP
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5 sm:col-span-2 xl:col-span-1">
                        <p class="text-sm text-gray-400">
                            Points VIP
                        </p>

                        <p class="mt-3 text-2xl font-bold text-[#d6ad60]">
                            {{ formattedPoints }}
                        </p>

                        <p class="mt-2 text-xs text-gray-500">
                            Total des points de démonstration
                        </p>
                    </div>

                </section>

                <!-- Navigation interne -->
                <section class="space-y-5">

                    <div class="flex flex-wrap gap-2 border-b border-white/10 pb-4">
                        <button
                            @click="activeTab = 'avantages'"
                            class="rounded-lg px-4 py-2 text-sm transition"
                            :class="activeTab === 'avantages'
                                ? 'bg-[#c9a45c] font-bold text-black'
                                : 'bg-[#111] text-gray-400 hover:text-white'"
                        >
                            Avantages VIP
                        </button>

                        <button
                            @click="activeTab = 'niveaux'"
                            class="rounded-lg px-4 py-2 text-sm transition"
                            :class="activeTab === 'niveaux'
                                ? 'bg-[#c9a45c] font-bold text-black'
                                : 'bg-[#111] text-gray-400 hover:text-white'"
                        >
                            Tous les niveaux
                        </button>

                        <button
                            @click="activeTab = 'historique'"
                            class="rounded-lg px-4 py-2 text-sm transition"
                            :class="activeTab === 'historique'
                                ? 'bg-[#c9a45c] font-bold text-black'
                                : 'bg-[#111] text-gray-400 hover:text-white'"
                        >
                            Historique des points
                        </button>
                    </div>

                    <!-- Avantages -->
                    <div v-if="activeTab === 'avantages'" class="space-y-5">

                        <div>
                            <h2 class="text-xl font-bold">
                                Vos avantages VIP
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Les avantages associés à votre niveau actuel.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div
                                v-for="(benefit, index) in currentLevel.benefits"
                                :key="index"
                                class="flex items-start gap-4 rounded-xl border border-white/10 bg-[#111] p-5"
                            >
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#c9a45c]/10 text-xl">
                                    <span>✦</span>
                                </div>

                                <div>
                                    <p class="text-sm font-semibold">
                                        {{ benefit }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Avantage de votre niveau
                                        {{ currentLevel.name }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            v-if="currentLevel.name === 'Or'"
                            class="rounded-xl border border-yellow-600/20 bg-yellow-500/5 p-4"
                        >
                            <p class="text-xs leading-5 text-gray-400">
                                Le cahier des charges prévoit des retraits
                                prioritaires pour le niveau Or. Cette fonctionnalité
                                n'est pas applicable à notre plateforme de
                                démonstration : aucun retrait réel n'est proposé.
                            </p>
                        </div>

                    </div>

                    <!-- Tous les niveaux -->
                    <div v-if="activeTab === 'niveaux'" class="space-y-5">

                        <div>
                            <h2 class="text-xl font-bold">
                                Les niveaux Royal VIP
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Progressez pour découvrir les avantages de chaque niveau.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <article
                                v-for="(level, index) in vipLevels"
                                :key="level.name"
                                class="rounded-2xl border p-5 transition"
                                :class="currentLevel.name === level.name
                                    ? 'border-[#c9a45c]/50 bg-[#c9a45c]/5'
                                    : 'border-white/10 bg-[#111]'"
                            >
                                <div class="flex flex-wrap items-center justify-between gap-4">

                                    <div class="flex items-center gap-4">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-black/40 text-3xl">
                                            {{ level.icon }}
                                        </div>

                                        <div>
                                            <h3 class="text-lg font-bold">
                                                {{ level.name }}
                                            </h3>

                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ formatNumber(level.points) }}
                                                points requis
                                            </p>
                                        </div>
                                    </div>

                                    <span
                                        v-if="currentLevel.name === level.name"
                                        class="rounded-full border border-[#c9a45c]/30 bg-[#c9a45c]/10 px-3 py-1 text-xs font-semibold text-[#d6ad60]"
                                    >
                                        Votre niveau
                                    </span>

                                    <span
                                        v-else-if="playerPoints >= level.points"
                                        class="rounded-full bg-green-500/10 px-3 py-1 text-xs text-green-400"
                                    >
                                        Atteint
                                    </span>

                                    <span v-else class="text-xs text-gray-500">
                                        À débloquer
                                    </span>
                                </div>

                                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4">
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            v-for="(benefit, benefitIndex) in level.benefits"
                                            :key="benefitIndex"
                                            class="rounded-md bg-white/5 px-3 py-2 text-xs text-gray-400"
                                        >
                                            {{ benefit }}
                                        </span>
                                    </div>

                                    <span class="text-sm font-bold text-[#d6ad60]">
                                        Cashback {{ level.cashback }} %
                                    </span>
                                </div>
                            </article>
                        </div>
                    </div>

                    <!-- Historique -->
                    <div v-if="activeTab === 'historique'" class="space-y-5">

                        <div>
                            <h2 class="text-xl font-bold">
                                Historique des points VIP
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Consultez les mouvements de points présentés en démonstration.
                            </p>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-white/10 bg-[#111]">

                            <div class="overflow-x-auto">
                                <table class="w-full min-w-[600px] text-left text-sm">
                                    <thead class="border-b border-white/10 bg-black/30 text-xs uppercase text-gray-500">
                                        <tr>
                                            <th class="px-5 py-4">Activité</th>
                                            <th class="px-5 py-4">Type</th>
                                            <th class="px-5 py-4">Date</th>
                                            <th class="px-5 py-4 text-right">Points</th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-white/5">
                                        <tr
                                            v-for="item in pointsHistory"
                                            :key="item.id"
                                            class="transition hover:bg-white/[0.02]"
                                        >
                                            <td class="px-5 py-4 font-medium">
                                                {{ item.label }}
                                            </td>

                                            <td class="px-5 py-4 text-gray-400">
                                                {{ item.type }}
                                            </td>

                                            <td class="px-5 py-4 text-gray-500">
                                                {{ item.date }}
                                            </td>

                                            <td class="px-5 py-4 text-right font-bold text-green-400">
                                                {{ item.points }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="border-t border-white/10 p-4 text-xs text-gray-500">
                                Historique fictif de démonstration.
                                La version connectée affichera les opérations enregistrées par Symfony.
                            </div>
                        </div>
                    </div>

                </section>

                <!-- Règles -->
                <section class="rounded-xl border border-white/10 bg-[#111] p-5">
                    <h3 class="font-bold">
                        Informations sur le programme VIP
                    </h3>

                    <ul class="mt-3 space-y-2 text-xs leading-5 text-gray-500">
                        <li>
                            • Les seuils de points sont ceux définis dans le cahier des charges.
                        </li>
                        <li>
                            • Le cashback est une récompense virtuelle calculée selon le niveau VIP.
                        </li>
                        <li>
                            • Les points et avantages affichés sont actuellement des données de démonstration.
                        </li>
                        <li>
                            • Aucun avantage ne donne droit à un retrait ou à une conversion en argent réel.
                        </li>
                        <li>
                            • Les points seront calculés et enregistrés côté Symfony lors de l'intégration backend.
                        </li>
                    </ul>
                </section>

            </div>
        </main>
    </div>
</template>
