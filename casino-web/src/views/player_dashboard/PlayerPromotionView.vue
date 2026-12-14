
<script setup>
import { ref, computed } from 'vue'
import SidebarLeft from '@/components/player_dashboard/SidebarLeft.vue'

const activeTab = ref('actives')
const promoCode = ref('')
const message = ref('')
const copied = ref(false)

const promotions = ref([
    {
        id: 1,
        title: 'Bonus de bienvenue',
        description: 'Un bonus virtuel pour commencer votre aventure.',
        amount: '10 000',
        type: 'Bienvenue',
        status: 'active',
        wagering: 50000,
        completed: 32500,
        expires: '31 décembre 2026',
        icon: '🎁',
    },
    {
        id: 2,
        title: 'Bonus Royal Gold',
        description: 'Une récompense virtuelle réservée aux joueurs.',
        amount: '5 000',
        type: 'Bonus spécial',
        status: 'active',
        wagering: 25000,
        completed: 10000,
        expires: '20 décembre 2026',
        icon: '👑',
    },
])

const availablePromotions = [
    {
        id: 3,
        title: 'Bonus du week-end',
        description: 'Profitez d’une récompense virtuelle spéciale.',
        amount: '2 500',
        condition: 'Disponible pour les joueurs actifs',
        icon: '🌟',
    },
    {
        id: 4,
        title: 'Bonus fidélité',
        description: 'Une récompense pour votre fidélité à Royal Casino.',
        amount: '1 500',
        condition: 'Selon votre activité de jeu',
        icon: '💎',
    },
]

const missions = ref([
    {
        id: 1,
        title: 'Découvrir 3 jeux',
        description: 'Jouez à trois jeux différents.',
        progress: 2,
        target: 3,
        reward: '500 crédits virtuels',
        completed: false,
    },
    {
        id: 2,
        title: 'Se connecter 3 jours',
        description: 'Connectez-vous pendant trois jours.',
        progress: 3,
        target: 3,
        reward: '300 crédits virtuels',
        completed: true,
    },
    {
        id: 3,
        title: 'Participer à un tournoi',
        description: 'Participez à un tournoi public.',
        progress: 0,
        target: 1,
        reward: '750 crédits virtuels',
        completed: false,
    },
])

const filteredPromotions = computed(() => {
    if (activeTab.value === 'actives') {
        return promotions.value.filter(p => p.status === 'active')
    }

    if (activeTab.value === 'terminees') {
        return promotions.value.filter(p => p.status === 'completed')
    }

    return promotions.value
})

function progressPercent(promotion) {
    if (!promotion.wagering) return 0

    return Math.min(
        100,
        Math.round((promotion.completed / promotion.wagering) * 100)
    )
}

async function copyCode(code) {
    try {
        await navigator.clipboard.writeText(code)
        copied.value = true
        message.value = 'Code copié avec succès.'
    } catch {
        copied.value = false
        message.value = 'Impossible de copier le code automatiquement.'
    }
}

function submitPromoCode() {
    const code = promoCode.value.trim().toUpperCase()

    if (!code) {
        message.value = 'Veuillez saisir un code promotionnel.'
        return
    }

    message.value =
        'Code reçu. Son activation sera disponible après connexion au serveur.'
    promoCode.value = ''
}

function claimPromotion(promotion) {
    message.value =
        `La promotion "${promotion.title}" sera activable lorsque le service sera connecté au serveur.`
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
                        Mes <span class="text-[#d6ad60]">promotions</span>
                    </h1>

                    <p class="mt-3 max-w-2xl text-sm text-gray-400">
                        Retrouvez vos bonus, vos récompenses et vos missions
                        disponibles sur Royal Casino.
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
                            Toutes les récompenses affichées sont des crédits virtuels
                            sans valeur monétaire.
                        </p>
                    </div>
                </div>

                <!-- Résumé -->
                <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">Bonus actifs</p>
                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ promotions.filter(p => p.status === 'active').length }}
                        </p>
                        <p class="mt-2 text-xs text-gray-500">
                            Promotions en cours
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5">
                        <p class="text-sm text-gray-400">Récompenses disponibles</p>
                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ availablePromotions.length }}
                        </p>
                        <p class="mt-2 text-xs text-gray-500">
                            Promotions à découvrir
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-[#111] p-5 sm:col-span-2 xl:col-span-1">
                        <p class="text-sm text-gray-400">Missions terminées</p>
                        <p class="mt-3 text-3xl font-bold text-[#d6ad60]">
                            {{ missions.filter(m => m.completed).length }}/{{ missions.length }}
                        </p>
                        <p class="mt-2 text-xs text-gray-500">
                            Missions quotidiennes et spéciales
                        </p>
                    </div>
                </section>

                <!-- Mes bonus -->
                <section class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold">Mes bonus</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Suivez la progression de vos bonus actifs.
                            </p>
                        </div>

                        <div class="flex rounded-lg border border-white/10 bg-[#111] p-1">
                            <button
                                v-for="tab in [
                                    { id: 'actives', label: 'Actifs' },
                                    { id: 'tous', label: 'Tous' },
                                    { id: 'terminees', label: 'Terminés' }
                                ]"
                                :key="tab.id"
                                @click="activeTab = tab.id"
                                class="rounded-md px-3 py-2 text-xs transition"
                                :class="activeTab === tab.id
                                    ? 'bg-[#c9a45c] font-bold text-black'
                                    : 'text-gray-400 hover:text-white'"
                            >
                                {{ tab.label }}
                            </button>
                        </div>
                    </div>

                    <div
                        v-if="filteredPromotions.length"
                        class="grid gap-5 xl:grid-cols-2"
                    >
                        <article
                            v-for="promotion in filteredPromotions"
                            :key="promotion.id"
                            class="rounded-2xl border border-white/10 bg-[#111] p-5 sm:p-6"
                        >
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#c9a45c]/10 text-2xl">
                                        {{ promotion.icon }}
                                    </div>

                                    <div>
                                        <h3 class="font-bold">
                                            {{ promotion.title }}
                                        </h3>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ promotion.type }}
                                        </p>
                                    </div>
                                </div>

                                <span class="rounded-full border border-green-500/20 bg-green-500/10 px-3 py-1 text-[10px] font-semibold uppercase text-green-400">
                                    {{ promotion.status === 'active' ? 'Actif' : 'Terminé' }}
                                </span>
                            </div>

                            <p class="mt-5 text-sm text-gray-400">
                                {{ promotion.description }}
                            </p>

                            <div class="my-5 rounded-xl bg-black/40 p-4">
                                <p class="text-xs text-gray-500">
                                    Valeur du bonus virtuel
                                </p>
                                <p class="mt-1 text-2xl font-bold text-[#d6ad60]">
                                    {{ promotion.amount }}
                                    <span class="text-xs font-normal text-gray-500">
                                        crédits
                                    </span>
                                </p>
                            </div>

                            <div class="space-y-3">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-400">Progression wagering</span>
                                    <span class="font-semibold text-[#d6ad60]">
                                        {{ progressPercent(promotion) }} %
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-white/10">
                                    <div
                                        class="h-full rounded-full bg-[#c9a45c] transition-all"
                                        :style="{ width: `${progressPercent(promotion)}%` }"
                                    ></div>
                                </div>

                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>{{ promotion.completed.toLocaleString('fr-FR') }} crédits joués</span>
                                    <span>{{ promotion.wagering.toLocaleString('fr-FR') }}</span>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 pt-4">
                                <p class="text-xs text-gray-500">
                                    Expire le {{ promotion.expires }}
                                </p>

                                <button
                                    @click="claimPromotion(promotion)"
                                    class="rounded-lg border border-[#c9a45c]/40 px-4 py-2 text-xs font-semibold text-[#d6ad60] transition hover:bg-[#c9a45c] hover:text-black"
                                >
                                    Voir le bonus
                                </button>
                            </div>
                        </article>
                    </div>

                    <div
                        v-else
                        class="rounded-xl border border-white/10 bg-[#111] p-8 text-center text-sm text-gray-500"
                    >
                        Aucune promotion dans cette catégorie.
                    </div>
                </section>

                <!-- Code promo -->
                <section class="rounded-2xl border border-[#c9a45c]/20 bg-gradient-to-br from-[#19150d] to-[#101010] p-6 sm:p-8">
                    <div class="grid items-center gap-7 md:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#c9a45c]">
                                Offre spéciale
                            </p>
                            <h2 class="mt-3 text-2xl font-bold">
                                Vous avez un code promo ?
                            </h2>
                            <p class="mt-3 text-sm leading-6 text-gray-400">
                                Saisissez votre code promotionnel pour vérifier
                                les avantages associés.
                            </p>
                        </div>

                        <div>
                            <form @submit.prevent="submitPromoCode" class="flex flex-col gap-3 sm:flex-row">
                                <input
                                    v-model="promoCode"
                                    type="text"
                                    placeholder="Ex : ROYAL2026"
                                    class="min-w-0 flex-1 rounded-lg border border-white/10 bg-black/50 px-4 py-3 text-sm text-white outline-none transition focus:border-[#c9a45c]"
                                />

                                <button
                                    type="submit"
                                    class="rounded-lg bg-[#c9a45c] px-6 py-3 text-sm font-bold text-black transition hover:bg-[#e0bd78]"
                                >
                                    Vérifier
                                </button>
                            </form>

                            <p v-if="message" class="mt-3 text-xs text-[#d6ad60]">
                                {{ message }}
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Missions -->
                <section class="space-y-5">
                    <div>
                        <h2 class="text-xl font-bold">Missions et récompenses</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Accomplissez des objectifs pour gagner des crédits virtuels.
                        </p>
                    </div>

                    <div class="grid gap-4 lg:grid-cols-3">
                        <article
                            v-for="mission in missions"
                            :key="mission.id"
                            class="rounded-2xl border border-white/10 bg-[#111] p-5"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold">
                                    {{ mission.title }}
                                </span>
                                <span
                                    v-if="mission.completed"
                                    class="text-xs text-green-400"
                                >
                                    Terminée ✓
                                </span>
                                <span v-else class="text-xs text-[#d6ad60]">
                                    En cours
                                </span>
                            </div>

                            <p class="mt-3 text-xs leading-5 text-gray-500">
                                {{ mission.description }}
                            </p>

                            <div class="mt-5">
                                <div class="mb-2 flex justify-between text-xs">
                                    <span class="text-gray-400">Progression</span>
                                    <span class="text-[#d6ad60]">
                                        {{ mission.progress }}/{{ mission.target }}
                                    </span>
                                </div>

                                <div class="h-1.5 overflow-hidden rounded-full bg-white/10">
                                    <div
                                        class="h-full rounded-full bg-[#c9a45c]"
                                        :style="{
                                            width: `${Math.min(100, mission.progress / mission.target * 100)}%`
                                        }"
                                    ></div>
                                </div>
                            </div>

                            <div class="mt-5 border-t border-white/10 pt-4">
                                <p class="text-xs text-gray-500">Récompense</p>
                                <p class="mt-1 text-sm font-semibold text-[#d6ad60]">
                                    {{ mission.reward }}
                                </p>
                            </div>
                        </article>
                    </div>
                </section>

                <!-- Conditions -->
                <section class="rounded-xl border border-white/10 bg-[#111] p-5">
                    <h3 class="font-bold">Conditions des promotions</h3>
                    <ul class="mt-3 space-y-2 text-xs leading-5 text-gray-500">
                        <li>• Les récompenses sont exclusivement des crédits virtuels de démonstration.</li>
                        <li>• Elles ne peuvent pas être converties en argent réel ni retirées.</li>
                        <li>• Les conditions de wagering indiquent le volume de jeu virtuel requis.</li>
                        <li>• Les promotions affichées ici utilisent actuellement des données de démonstration.</li>
                    </ul>
                </section>

            </div>
        </main>
    </div>
</template>
