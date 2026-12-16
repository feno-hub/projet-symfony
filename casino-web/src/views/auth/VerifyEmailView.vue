
<script setup>
import { computed } from 'vue'
import { useRoute, RouterLink } from 'vue-router'

const route = useRoute()

const status = computed(() => route.query.status || 'error')

const isSuccess = computed(() => {
    return status.value === 'success' || status.value === 'already'
})

const title = computed(() => {
    if (status.value === 'success') {
        return 'Adresse e-mail vérifiée !'
    }

    if (status.value === 'already') {
        return 'Adresse déjà vérifiée'
    }

    if (status.value === 'expired') {
        return 'Lien expiré'
    }

    return 'Vérification impossible'
})

const message = computed(() => {
    if (status.value === 'success') {
        return 'Votre adresse e-mail a été vérifiée avec succès. Votre compte ROYAL CASINO est maintenant activé.'
    }

    if (status.value === 'already') {
        return 'Votre adresse e-mail a déjà été confirmée. Vous pouvez maintenant vous connecter.'
    }

    if (status.value === 'expired') {
        return 'Ce lien de vérification est expiré. Veuillez demander un nouveau lien.'
    }

    return 'Le lien de vérification est invalide ou une erreur est survenue. Veuillez réessayer.'
})
</script>

<template>
    <main class="min-h-screen flex items-center justify-center bg-[#080808] px-4 py-12">
        <div class="w-full max-w-lg rounded-2xl border border-[#c9a227]/30 bg-[#111111] p-8 text-center shadow-2xl">

            <div
                class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full border text-4xl"
                :class="isSuccess
                    ? 'border-[#c9a227] text-[#c9a227]'
                    : 'border-red-500 text-red-500'"
            >
                {{ isSuccess ? '✓' : '!' }}
            </div>

            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.3em] text-[#c9a227]">
                ROYAL CASINO
            </p>

            <h1 class="mb-4 text-2xl font-bold text-white">
                {{ title }}
            </h1>

            <p class="mb-8 leading-7 text-gray-400">
                {{ message }}
            </p>

            <RouterLink
                to="/connexion"
                class="inline-block rounded-lg bg-[#c9a227] px-8 py-3 font-bold text-black transition hover:bg-[#e2bd43]"
            >
                Se connecter
            </RouterLink>

            <div class="mt-6">
                <RouterLink
                    to="/"
                    class="text-sm text-gray-500 transition hover:text-[#c9a227]"
                >
                    Retour à l'accueil
                </RouterLink>
            </div>
        </div>
    </main>
</template>
