
<script setup>
import Footer from '@/components/layouts/Footer.vue'
import Navbar from '@/components/layouts/Navbar.vue'
import { ref } from 'vue'
import { RouterLink } from 'vue-router'

const promoCode = ref('')
const promoMessage = ref('')
const copied = ref(false)

const promotions = [
    {
        icon: '🎁',
        category: 'BONUS DE BIENVENUE',
        title: 'Bienvenue chez Royal Casino',
        amount: '10 000',
        unit: 'crédits virtuels',
        description: 'Découvre notre univers avec un bonus de bienvenue pour commencer ton aventure.',
        tag: 'NOUVEAU JOUEUR',
        color: 'gold',
        action: 'Créer mon compte',
        link: '/inscription'
    },
    {
        icon: '🎰',
        category: 'FREE SPINS',
        title: 'Tours gratuits',
        amount: '50',
        unit: 'tours gratuits',
        description: 'Profite de tours gratuits sur une sélection de machines à sous.',
        tag: 'OFFRE SPÉCIALE',
        color: 'purple',
        action: 'Découvrir les jeux',
        link: '/casino'
    },
    {
        icon: '💰',
        category: 'CASHBACK VIRTUEL',
        title: 'Une seconde chance',
        amount: '5%',
        unit: 'de cashback virtuel',
        description: 'Récupère une partie de tes pertes fictives selon les conditions de ton niveau VIP.',
        tag: 'AVANTAGE VIP',
        color: 'green',
        action: 'Voir les niveaux VIP',
        link: '/vip'
    }
]

const missions = [
    {
        icon: '🎯',
        title: 'Premier défi',
        description: 'Découvre trois jeux différents.',
        reward: '500 crédits virtuels',
        progress: '0 / 3'
    },
    {
        icon: '🔥',
        title: 'Joueur régulier',
        description: 'Connecte-toi trois jours différents.',
        reward: '1 000 crédits virtuels',
        progress: '0 / 3'
    },
    {
        icon: '⭐',
        title: 'Explorateur',
        description: 'Découvre cinq machines à sous.',
        reward: '1 500 crédits virtuels',
        progress: '0 / 5'
    }
]

function applyPromoCode() {
    const code = promoCode.value.trim().toUpperCase()

    if (!code) {
        promoMessage.value = 'Veuillez saisir un code promotionnel.'
        return
    }

    promoMessage.value = 'Code reçu ! Son activation sera disponible prochainement.'
}

async function copyCode() {
    try {
        await navigator.clipboard.writeText('ROYAL2026')
        copied.value = true
        setTimeout(() => copied.value = false, 2000)
    } catch {
        copied.value = false
    }
}
</script>

<template>

    <Navbar />

    <main class="min-h-screen overflow-hidden bg-[#090909] text-[#f5f0e7] pt-20 sm:pt-24">

        <!-- HERO -->
        <section class="relative flex min-h-[520px] items-center overflow-hidden border-b border-[#c9a45d]/15 bg-[radial-gradient(ellipse_at_80%_50%,rgba(163,113,34,0.19),transparent_42%),linear-gradient(110deg,#090909_20%,#151109_100%)] px-6 py-20 md:px-12 lg:px-[8%]">

            <div class="relative z-10 max-w-2xl">
                <div class="flex items-center gap-3 text-[11px] font-extrabold tracking-[4px] text-[#d9bb7b]">
                    <span class="h-px w-7 bg-[#c9a45d]"></span>
                    ROYAL CASINO REWARDS
                    <span class="h-px w-7 bg-[#c9a45d]"></span>
                </div>

                <h1 class="mt-7 text-4xl font-black leading-tight tracking-tight sm:text-5xl lg:text-7xl">
                    DES OFFRES
                    <span class="block text-[#d7b46e]">EXCEPTIONNELLES</span>
                </h1>

                <p class="mt-6 max-w-lg text-sm leading-8 text-[#aaa39a] md:text-base">
                    Découvre nos récompenses, relève des défis et profite
                    d'une expérience casino virtuelle exclusive.
                </p>

                <div class="mt-9 flex flex-wrap gap-4">
                    <RouterLink
                        to="/inscription"
                        class="inline-flex items-center gap-5 rounded bg-gradient-to-r from-[#f0d99d] to-[#bd9146] px-6 py-4 text-xs font-black text-[#171109] transition duration-300 hover:-translate-y-1 hover:shadow-[0_8px_25px_rgba(201,164,93,0.25)]"
                    >
                        Rejoindre Royal Casino
                        <span>→</span>
                    </RouterLink>

                    <RouterLink
                        to="/casino"
                        class="inline-flex items-center rounded border border-[#c9a45d]/40 px-6 py-4 text-xs font-bold text-[#e5d4b0] transition hover:bg-[#c9a45d]/10"
                    >
                        Explorer les jeux
                    </RouterLink>
                </div>
            </div>

            <!-- Décoration -->
            <div class="absolute -right-40 top-1/2 hidden h-[400px] w-[400px] -translate-y-1/2 items-center justify-center opacity-70 lg:flex">
                <div class="absolute h-[310px] w-[310px] rounded-full border border-[#d5ae64]/20 shadow-[0_0_70px_rgba(201,164,93,0.08)]"></div>
                <div class="absolute h-[230px] w-[230px] rounded-full border border-dashed border-[#d5ae64]/30"></div>

                <div class="grid h-40 w-40 place-items-center rounded-full border-[9px] border-double border-[#d0a85f] bg-[radial-gradient(circle,#3c2b12,#100d08_70%)] text-7xl text-[#f4d995] shadow-[0_0_55px_rgba(201,164,93,0.25)]">
                    ♛
                </div>

                <div class="absolute left-5 top-12 grid h-24 w-16 rotate-[-18deg] place-items-center rounded-lg border border-[#c9a45d] bg-[#17120a] text-4xl text-[#b9914e] shadow-xl">
                    A
                </div>

                <div class="absolute bottom-10 right-10 grid h-24 w-16 rotate-[16deg] place-items-center rounded-lg border border-[#c9a45d] bg-[#17120a] text-4xl text-[#b9914e] shadow-xl">
                    ♠
                </div>

                <span class="absolute right-20 top-8 text-4xl text-[#e8c77f]">✦</span>
                <span class="absolute bottom-8 left-16 text-4xl text-[#e8c77f]">✧</span>
            </div>
        </section>

        <!-- PROMOTIONS -->
        <section class="mx-auto w-[90%] max-w-[1180px] py-20">
            <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div>
                    <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                        NOS OFFRES
                    </span>
                    <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                        Promotions exclusives
                    </h2>
                </div>

                <p class="max-w-sm text-sm leading-7 text-[#918b82]">
                    Des récompenses virtuelles pour rendre chaque session
                    encore plus intéressante.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="promotion in promotions"
                    :key="promotion.title"
                    class="group rounded-lg border border-[#c9a45d]/20 bg-gradient-to-br from-[#17140e] to-[#0e0e0d] p-7 transition duration-300 hover:-translate-y-2 hover:border-[#c9a45d]/60"
                >
                    <div class="mb-8 flex items-center justify-between">
                        <span class="text-4xl">{{ promotion.icon }}</span>
                        <span class="rounded border border-[#c9a45d]/25 px-3 py-2 text-[9px] font-extrabold tracking-wider text-[#d8b875]">
                            {{ promotion.tag }}
                        </span>
                    </div>

                    <span class="text-[10px] font-extrabold tracking-[2px] text-[#c9a45d]">
                        {{ promotion.category }}
                    </span>

                    <h3 class="mt-3 text-xl font-extrabold">
                        {{ promotion.title }}
                    </h3>

                    <div
                        class="mt-5 text-4xl font-black"
                        :class="{
                            'text-[#e2c17c]': promotion.color === 'gold',
                            'text-[#c6a2ff]': promotion.color === 'purple',
                            'text-[#8acda9]': promotion.color === 'green'
                        }"
                    >
                        {{ promotion.amount }}
                    </div>

                    <span class="text-xs text-[#9e8c6a]">
                        {{ promotion.unit }}
                    </span>

                    <p class="my-6 min-h-16 text-xs leading-7 text-[#a49d93]">
                        {{ promotion.description }}
                    </p>

                    <RouterLink
                        :to="promotion.link"
                        class="flex items-center justify-between border-t border-white/10 pt-5 text-xs font-extrabold text-[#e0c17f] transition hover:text-[#f5dda5]"
                    >
                        {{ promotion.action }}
                        <span class="text-lg">→</span>
                    </RouterLink>
                </article>
            </div>
        </section>

        <!-- CODE PROMO -->
        <section class="relative overflow-hidden border-y border-[#c9a45d]/20 bg-[radial-gradient(ellipse_at_50%_100%,rgba(177,130,55,0.2),transparent_60%)] bg-[#14110b] px-5 py-20">
            <div class="pointer-events-none absolute -left-10 top-0 text-[250px] text-[#c9a45d]/5">
                ♛
            </div>

            <div class="relative mx-auto max-w-2xl text-center">
                <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                    UNE SURPRISE POUR TOI
                </span>

                <h2 class="mt-4 text-3xl font-black md:text-4xl">
                    Tu as un code promo ?
                </h2>

                <p class="mt-4 text-sm leading-7 text-[#aaa095]">
                    Saisis ton code promotionnel pour découvrir les avantages
                    qui peuvent lui être associés.
                </p>

                <div class="mt-8 flex flex-col gap-3 rounded border border-[#c9a45d]/30 bg-[#090909] p-2 sm:flex-row">
                    <input
                        v-model="promoCode"
                        type="text"
                        maxlength="30"
                        placeholder="Entre ton code promotionnel"
                        class="min-w-0 flex-1 bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777]"
                    />

                    <button
                        @click="applyPromoCode"
                        class="rounded bg-gradient-to-r from-[#f0d99d] to-[#bd9146] px-6 py-3 text-xs font-black text-[#171109] transition hover:brightness-110"
                    >
                        Vérifier le code
                    </button>
                </div>

                <p v-if="promoMessage" class="mt-4 text-xs text-[#e4c57f]">
                    {{ promoMessage }}
                </p>

                <div class="mt-6 text-xs text-[#938b80]">
                    Code exemple :
                    <strong class="mx-2 tracking-widest text-[#e3c37e]">
                        ROYAL2026
                    </strong>
                    <button
                        @click="copyCode"
                        class="text-[#c9a45d] underline"
                    >
                        {{ copied ? 'Copié !' : 'Copier' }}
                    </button>
                </div>
            </div>
        </section>

        <!-- MISSIONS -->
        <section class="mx-auto w-[90%] max-w-[1180px] py-20">
            <div class="mb-10 flex flex-col justify-between gap-5 md:flex-row md:items-end">
                <div>
                    <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                        RELÈVE LES DÉFIS
                    </span>
                    <h2 class="mt-3 text-3xl font-extrabold md:text-4xl">
                        Missions quotidiennes
                    </h2>
                </div>

                <p class="max-w-sm text-sm leading-7 text-[#918b82]">
                    Accomplis des objectifs pour gagner des récompenses virtuelles.
                </p>
            </div>

            <div class="space-y-4">
                <article
                    v-for="mission in missions"
                    :key="mission.title"
                    class="flex flex-wrap items-center gap-5 rounded-lg border border-[#c9a45d]/15 bg-[#11110f] p-5 transition hover:border-[#c9a45d]/40 md:flex-nowrap md:p-6"
                >
                    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-lg bg-[#c9a45d]/10 text-2xl">
                        {{ mission.icon }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <h3 class="font-extrabold">{{ mission.title }}</h3>
                        <p class="mt-1 text-xs text-[#969087]">
                            {{ mission.description }}
                        </p>
                        <span class="mt-3 block text-[11px] font-bold text-[#d8b875]">
                            Récompense : {{ mission.reward }}
                        </span>
                    </div>

                    <div class="flex w-full flex-col gap-1 md:w-auto md:items-end">
                        <strong class="text-lg text-[#e2c17c]">
                            {{ mission.progress }}
                        </strong>
                        <span class="text-[10px] text-[#81796e]">
                            Progression
                        </span>
                    </div>
                </article>
            </div>
        </section>

        <!-- VIP -->
        <section class="relative mx-auto my-10 flex min-h-[300px] w-[90%] max-w-[1180px] items-center overflow-hidden rounded-lg border border-[#c9a45d]/30 bg-[radial-gradient(ellipse_at_90%_50%,rgba(191,143,62,0.23),transparent_40%),linear-gradient(110deg,#21190d,#100e0a)] px-7 py-12 md:px-16">
            <div class="relative z-10 max-w-2xl">
                <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                    ROYAL LOYALTY PROGRAM
                </span>

                <h2 class="mt-4 text-3xl font-black md:text-5xl">
                    Le privilège d'être
                    <span class="text-[#e3c17c]">VIP</span>
                </h2>

                <p class="my-5 max-w-xl text-sm leading-7 text-[#aaa095]">
                    Progresse dans les niveaux Bronze, Silver, Gold,
                    Platinum et Diamond pour débloquer des avantages
                    virtuels exclusifs.
                </p>

                <RouterLink
                    to="/vip"
                    class="inline-flex items-center gap-5 rounded bg-gradient-to-r from-[#f0d99d] to-[#bd9146] px-6 py-4 text-xs font-black text-[#171109] transition hover:-translate-y-1"
                >
                    Découvrir le programme VIP
                    <span>→</span>
                </RouterLink>
            </div>

            <div class="pointer-events-none absolute -bottom-10 -right-5 text-[180px] text-[#deb96e]/20 md:right-16 md:text-[220px]">
                ♛
            </div>
        </section>

        <!-- CONDITIONS -->
        <section class="border-t border-[#c9a45d]/10 bg-[#0e0e0d] py-20">
            <div class="mx-auto w-[90%] max-w-[1180px]">
                <span class="text-[11px] font-extrabold tracking-[3px] text-[#c9a45d]">
                    INFORMATIONS IMPORTANTES
                </span>

                <h2 class="mb-10 mt-3 text-3xl font-extrabold">
                    Conditions des promotions
                </h2>

                <div class="grid gap-5 md:grid-cols-3">
                    <div class="border-l-2 border-[#a9823d] bg-white/[0.02] p-6">
                        <span class="text-xs font-black text-[#c9a45d]">01</span>
                        <h3 class="mb-3 mt-4 font-extrabold">Crédits virtuels</h3>
                        <p class="text-xs leading-7 text-[#928b82]">
                            Toutes les récompenses sont fictives et destinées
                            uniquement à l'expérience de démonstration.
                        </p>
                    </div>

                    <div class="border-l-2 border-[#a9823d] bg-white/[0.02] p-6">
                        <span class="text-xs font-black text-[#c9a45d]">02</span>
                        <h3 class="mb-3 mt-4 font-extrabold">Conditions d'utilisation</h3>
                        <p class="text-xs leading-7 text-[#928b82]">
                            Chaque promotion peut comporter des conditions
                            d'éligibilité, de durée et de progression.
                        </p>
                    </div>

                    <div class="border-l-2 border-[#a9823d] bg-white/[0.02] p-6">
                        <span class="text-xs font-black text-[#c9a45d]">03</span>
                        <h3 class="mb-3 mt-4 font-extrabold">Aucune valeur monétaire</h3>
                        <p class="text-xs leading-7 text-[#928b82]">
                            Aucun dépôt, retrait, paiement ou conversion
                            en argent réel n'est proposé.
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <Footer /> 
</template>
